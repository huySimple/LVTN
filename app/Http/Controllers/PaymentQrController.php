<?php

namespace App\Http\Controllers;

use App\Models\BenhNhan;
use App\Models\ThanhToan;
use App\Models\ThongBao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentQrController extends Controller
{
    public static function isPayOsConfigured(): bool
    {
        return !empty(config('services.payos.client_id'))
            && !empty(config('services.payos.api_key'))
            && !empty(config('services.payos.checksum_key'));
    }

    /**
     * Tạo link thanh toán PayOS cho hóa đơn của bệnh nhân và chuyển hướng sang trang QR PayOS.
     */
    public function createPayOsLink(Request $request, $id)
    {
        $thanhToan = $this->findPatientInvoiceOrFail($id);

        if ($thanhToan->TrangThai === 'DaThanhToan') {
            return redirect()->route('benhnhan.thanh-toan.index')
                ->with('success', 'Hóa đơn này đã được thanh toán thành công.');
        }

        if (!self::isPayOsConfigured()) {
            return redirect()->route('benhnhan.thanh-toan.index')
                ->with('error', 'Chưa cấu hình khóa PayOS (PAYOS_CLIENT_ID, PAYOS_API_KEY, PAYOS_CHECKSUM_KEY) trong file .env.');
        }

        // Nếu hóa đơn đã có orderCode PayOS trước đó -> kiểm tra xem bệnh nhân đã thanh toán chưa để tránh thu trùng
        if ($this->isNumericOrderCode($thanhToan->MaGiaoDich)) {
            $existing = $this->fetchPayOsOrder((int) $thanhToan->MaGiaoDich);
            if ($existing && strtoupper((string) ($existing['status'] ?? '')) === 'PAID') {
                $this->markAsPaid($thanhToan, (string) $thanhToan->MaGiaoDich);
                return redirect()->route('benhnhan.thanh-toan.index')
                    ->with('success', 'Thanh toán PayOS đã được xác nhận tự động!');
            }
        }

        $amount = (int) round((float) ($thanhToan->SoTien ?? 0));
        if ($amount < 2000) {
            return redirect()->route('benhnhan.thanh-toan.index')
                ->with('error', 'PayOS yêu cầu số tiền chuyển khoản tối thiểu 2.000 đ.');
        }

        // Sinh orderCode số nguyên duy nhất (13 chữ số, an toàn với JSON & PayOS)
        $orderCode = (int) (time() . str_pad((string) ($thanhToan->MaThanhToan % 1000), 3, '0', STR_PAD_LEFT));
        $maPhieu = $thanhToan->lichhen->MaPhieuHen ?? ('TT' . $thanhToan->MaThanhToan);
        // PayOS giới hạn mô tả tối đa 25 ký tự không dấu cho ngân hàng
        $description = substr('PKTH ' . preg_replace('/[^A-Za-z0-9]/', '', (string) $maPhieu), 0, 25);

        $returnUrl = route('benhnhan.thanh-toan.payos.return', $thanhToan->MaThanhToan);
        $cancelUrl = route('benhnhan.thanh-toan.payos.cancel', $thanhToan->MaThanhToan);

        $signatureData = "amount={$amount}&cancelUrl={$cancelUrl}&description={$description}&orderCode={$orderCode}&returnUrl={$returnUrl}";
        $signature = hash_hmac('sha256', $signatureData, (string) config('services.payos.checksum_key'));

        $payload = [
            'orderCode' => $orderCode,
            'amount' => $amount,
            'description' => $description,
            'returnUrl' => $returnUrl,
            'cancelUrl' => $cancelUrl,
            'signature' => $signature,
            'items' => [
                [
                    'name' => $thanhToan->lichhen->dichvu->TenDichVu ?? ('Kham benh ' . $maPhieu),
                    'quantity' => 1,
                    'price' => $amount,
                ],
            ],
        ];

        try {
            $response = $this->payOsHttp()
                ->post($this->payOsBaseUrl() . '/v2/payment-requests', $payload);

            $body = $response->json();

            if ($response->successful() && ($body['code'] ?? '') === '00' && !empty($body['data']['checkoutUrl'])) {
                $thanhToan->update([
                    'PhuongThuc' => 'ChuyenKhoan',
                    'MaGiaoDich' => (string) $orderCode,
                ]);

                return redirect()->away($body['data']['checkoutUrl']);
            }

            $errMsg = $body['desc'] ?? $body['message'] ?? ('HTTP ' . $response->status());
            Log::warning('PayOS createPaymentLink failed', ['response' => $body, 'status' => $response->status()]);

            return redirect()->route('benhnhan.thanh-toan.index')
                ->with('error', 'Không tạo được mã thanh toán PayOS: ' . $errMsg);
        } catch (\Throwable $e) {
            Log::error('PayOS createPaymentLink exception', ['error' => $e->getMessage()]);

            return redirect()->route('benhnhan.thanh-toan.index')
                ->with('error', 'Lỗi kết nối đến cổng PayOS: ' . $e->getMessage());
        }
    }

    /**
     * PayOS chuyển hướng bệnh nhân về đây sau khi thanh toán xong.
     * Hệ thống gọi ngược API PayOS xác thực trạng thái PAID rồi tự động cập nhật DB (chạy được cả trên localhost).
     */
    public function handleReturn(Request $request, $id)
    {
        $thanhToan = $this->findPatientInvoiceOrFail($id);

        if ($thanhToan->TrangThai === 'DaThanhToan') {
            return redirect()->route('benhnhan.thanh-toan.index')
                ->with('success', 'Thanh toán thành công! Hóa đơn đã được cập nhật.');
        }

        $orderCode = $request->query('orderCode') ?: $thanhToan->MaGiaoDich;

        if ($this->isNumericOrderCode($orderCode)) {
            $orderInfo = $this->fetchPayOsOrder((int) $orderCode);
            if ($orderInfo && strtoupper((string) ($orderInfo['status'] ?? '')) === 'PAID') {
                $this->markAsPaid($thanhToan, (string) $orderCode);

                return redirect()->route('benhnhan.thanh-toan.index')
                    ->with('success', 'Thanh toán PayOS thành công! Trạng thái hóa đơn đã tự động chuyển sang Đã thanh toán.');
            }
        }

        return redirect()->route('benhnhan.thanh-toan.index')
            ->with('error', 'Giao dịch chưa được PayOS xác nhận thanh toán. Nếu bạn vừa chuyển khoản, hãy bấm "Kiểm tra PayOS" sau vài giây.');
    }

    /**
     * Bệnh nhân bấm hủy trên trang thanh toán PayOS.
     */
    public function handleCancel(Request $request, $id)
    {
        $this->findPatientInvoiceOrFail($id);

        return redirect()->route('benhnhan.thanh-toan.index')
            ->with('error', 'Bạn đã hủy phiên thanh toán PayOS. Bạn có thể bấm "Thanh toán PayOS" để thanh toán lại.');
    }

    /**
     * Đồng bộ / kiểm tra trạng thái đơn PayOS theo yêu cầu (dùng cho Bệnh nhân, Lễ tân, Admin - chạy tốt trên localhost).
     */
    public function syncStatus(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }

        $thanhToan = $user->VaiTro === 'benhnhan'
            ? $this->findPatientInvoiceOrFail($id)
            : ThanhToan::with(['lichhen.benhnhan'])->findOrFail($id);

        if ($thanhToan->TrangThai === 'DaThanhToan') {
            return back()->with('success', 'Hóa đơn này đã ở trạng thái Đã thanh toán.');
        }

        if (!self::isPayOsConfigured()) {
            return back()->with('error', 'Chưa cấu hình khóa PayOS trong file .env.');
        }

        if (!$this->isNumericOrderCode($thanhToan->MaGiaoDich)) {
            return back()->with('error', 'Hóa đơn này chưa tạo mã giao dịch PayOS.');
        }

        $orderInfo = $this->fetchPayOsOrder((int) $thanhToan->MaGiaoDich);
        if (!$orderInfo) {
            return back()->with('error', 'Không thể tra cứu trạng thái giao dịch từ PayOS.');
        }

        $status = strtoupper((string) ($orderInfo['status'] ?? 'PENDING'));
        if ($status === 'PAID') {
            $this->markAsPaid($thanhToan, (string) $thanhToan->MaGiaoDich);
            return back()->with('success', 'Đã đồng bộ từ PayOS: Hóa đơn đã thanh toán thành công!');
        }

        return back()->with('error', 'PayOS báo trạng thái hiện tại: ' . $status . ' (chưa nhận được tiền).');
    }

    /**
     * Webhook nhận thông báo real-time từ PayOS (POST /api/payment/payos-webhook).
     */
    public function handleWebhook(Request $request)
    {
        $payload = $request->all();
        $checksumKey = (string) config('services.payos.checksum_key');

        if (empty($checksumKey)) {
            return response()->json(['error' => -1, 'message' => 'PayOS checksum key is not configured'], 500);
        }

        // Xác thực chữ ký HMAC-SHA256 từ PayOS
        if (!$this->verifyWebhookSignature($payload, $checksumKey)) {
            Log::warning('PayOS webhook invalid signature', ['payload' => $payload]);
            return response()->json(['error' => -1, 'message' => 'Invalid signature'], 400);
        }

        $code = (string) ($payload['code'] ?? '');
        $success = (bool) ($payload['success'] ?? false);
        $data = $payload['data'] ?? [];
        $orderCode = $data['orderCode'] ?? null;
        $amount = (float) ($data['amount'] ?? 0);

        // Chấp nhận gói tin test xác thực URL Webhook của PayOS (thường có orderCode = 123)
        if ((string) $orderCode === '123') {
            return response()->json(['error' => 0, 'message' => 'Webhook verified', 'data' => null], 200);
        }

        if ($success && $code === '00' && !empty($orderCode)) {
            $thanhToan = ThanhToan::with(['lichhen.benhnhan'])
                ->where('MaGiaoDich', (string) $orderCode)
                ->first();

            if ($thanhToan && $thanhToan->TrangThai !== 'DaThanhToan' && $amount >= (float) $thanhToan->SoTien) {
                $this->markAsPaid($thanhToan, (string) $orderCode);
            }
        }

        return response()->json(['error' => 0, 'message' => 'ok', 'data' => null], 200);
    }

    private function findPatientInvoiceOrFail($id): ThanhToan
    {
        $user = Auth::user();
        $benhNhanIds = BenhNhan::where('MaUser', $user->MaUser)->pluck('MaBenhNhan');

        return ThanhToan::with(['lichhen.benhnhan', 'lichhen.dichvu'])
            ->where('MaThanhToan', $id)
            ->whereHas('lichhen', function ($query) use ($benhNhanIds) {
                $query->whereIn('MaBenhNhan', $benhNhanIds);
            })
            ->firstOrFail();
    }

    private function fetchPayOsOrder(int $orderCode): ?array
    {
        try {
            $response = $this->payOsHttp()
                ->get($this->payOsBaseUrl() . '/v2/payment-requests/' . $orderCode);

            $body = $response->json();
            if ($response->successful() && ($body['code'] ?? '') === '00' && !empty($body['data'])) {
                return $body['data'];
            }
        } catch (\Throwable $e) {
            Log::error('PayOS fetchPayOsOrder exception', ['orderCode' => $orderCode, 'error' => $e->getMessage()]);
        }

        return null;
    }

    private function markAsPaid(ThanhToan $thanhToan, string $orderCode): void
    {
        $thanhToan->update([
            'PhuongThuc' => 'ChuyenKhoan',
            'MaGiaoDich' => $orderCode,
            'TrangThai' => 'DaThanhToan',
            'NgayThanhToan' => now(),
        ]);

        $patientUserId = $thanhToan->lichhen->benhnhan->MaUser ?? null;
        if ($patientUserId) {
            $maPhieu = $thanhToan->lichhen->MaPhieuHen ?? ('#' . $thanhToan->MaLichHen);
            ThongBao::create([
                'MaUser' => $patientUserId,
                'MaLichHen' => $thanhToan->MaLichHen,
                'TieuDe' => 'Thanh toán PayOS thành công #' . $maPhieu,
                'NoiDung' => 'Hệ thống đã tự động xác nhận thanh toán ' . number_format((float) $thanhToan->SoTien) . ' đ qua PayOS (Mã GD: ' . $orderCode . ') cho phiếu hẹn ' . $maPhieu . '.',
                'DaDoc' => false,
                'NgayTao' => now(),
            ]);
        }
    }

    private function verifyWebhookSignature(array $payload, string $checksumKey): bool
    {
        if (empty($payload['signature']) || empty($payload['data']) || !is_array($payload['data'])) {
            return false;
        }

        $data = $payload['data'];
        ksort($data);

        $parts = [];
        foreach ($data as $key => $value) {
            if (is_null($value) || $value === 'null' || $value === 'undefined') {
                $valStr = '';
            } elseif (is_bool($value)) {
                $valStr = $value ? 'true' : 'false';
            } elseif (is_array($value)) {
                $valStr = json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            } else {
                $valStr = (string) $value;
            }
            $parts[] = $key . '=' . $valStr;
        }

        $calculated = hash_hmac('sha256', implode('&', $parts), $checksumKey);
        return hash_equals($calculated, (string) $payload['signature']);
    }

    private function payOsHttp()
    {
        $client = Http::timeout(15)->withHeaders($this->payOsHeaders());

        // Trên môi trường local Windows (WAMP/XAMPP) thường chưa cấu hình cacert.pem gây lỗi cURL error 60
        if (app()->isLocal()) {
            $client = $client->withoutVerifying();
        }

        return $client;
    }

    private function payOsHeaders(): array
    {
        return [
            'x-client-id' => (string) config('services.payos.client_id'),
            'x-api-key' => (string) config('services.payos.api_key'),
            'Content-Type' => 'application/json',
        ];
    }

    private function payOsBaseUrl(): string
    {
        return rtrim((string) config('services.payos.base_url', 'https://api-merchant.payos.vn'), '/');
    }

    private function isNumericOrderCode($code): bool
    {
        return is_scalar($code) && preg_match('/^\d{6,16}$/', (string) $code) === 1;
    }
}
