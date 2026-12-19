<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ThanhToan;
use App\Models\BenhNhan;
use App\Models\ThongBao;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ThanhToanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user && $user->VaiTro === 'benhnhan') {
            $benhNhanIds = BenhNhan::where('MaUser', $user->MaUser)->pluck('MaBenhNhan');

            $thanhToans = $benhNhanIds->isNotEmpty()
                ? ThanhToan::with(['lichhen.benhnhan.user', 'lichhen.dichvu', 'nguoiThu'])
                    ->whereHas('lichhen', function ($query) use ($benhNhanIds) {
                        $query->whereIn('MaBenhNhan', $benhNhanIds);
                    })
                    ->orderBy('MaThanhToan', 'desc')
                    ->get()
                : collect();

            return view('admin.thanhtoan.index', compact('thanhToans'));
        }

        $thanhToans = ThanhToan::with(['lichhen.benhnhan.user', 'lichhen.dichvu', 'nguoiThu'])
            ->orderBy('MaThanhToan', 'desc')
            ->get();

        return view('admin.thanhtoan.index', compact('thanhToans'));
    }

    public function uploadReceipt(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user || $user->VaiTro !== 'benhnhan') {
            abort(403, 'Chỉ bệnh nhân mới được tải lên biên lai thanh toán.');
        }

        $benhNhanIds = BenhNhan::where('MaUser', $user->MaUser)->pluck('MaBenhNhan');

        $thanhToan = ThanhToan::with('lichhen')
            ->where('MaThanhToan', $id)
            ->whereHas('lichhen', function ($query) use ($benhNhanIds) {
                $query->whereIn('MaBenhNhan', $benhNhanIds);
            })
            ->firstOrFail();

        if ($thanhToan->TrangThai === 'DaThanhToan') {
            return back()->with('error', 'Hóa đơn này đã được xác nhận thanh toán trước đó.');
        }

        $validated = $request->validate([
            'AnhBienLai' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'MaGiaoDich' => 'nullable|string|max:100',
        ], [
            'AnhBienLai.required' => 'Vui lòng chọn ảnh chụp biên lai chuyển khoản.',
            'AnhBienLai.image' => 'Tệp tải lên phải là hình ảnh hợp lệ.',
            'AnhBienLai.mimes' => 'Chỉ hỗ trợ ảnh định dạng JPG, JPEG, PNG hoặc WEBP.',
            'AnhBienLai.max' => 'Dung lượng ảnh biên lai tối đa 5MB.',
            'MaGiaoDich.max' => 'Mã giao dịch không vượt quá 100 ký tự.',
        ]);

        $thanhToan->saveReceiptFile($request->file('AnhBienLai'));

        $updateData = [
            'PhuongThuc' => 'ChuyenKhoan',
        ];
        if (!empty(trim((string) ($validated['MaGiaoDich'] ?? '')))) {
            $updateData['MaGiaoDich'] = trim($validated['MaGiaoDich']);
        }
        $thanhToan->update($updateData);

        // Gửi thông báo đến lễ tân kiểm tra biên lai và xác nhận thu
        $maPhieu = $thanhToan->lichhen->MaPhieuHen ?? ('#' . $thanhToan->MaLichHen);
        $leTanUsers = User::where('VaiTro', 'letan')->get();
        foreach ($leTanUsers as $leTan) {
            ThongBao::create([
                'MaUser' => $leTan->MaUser,
                'MaLichHen' => $thanhToan->MaLichHen,
                'TieuDe' => 'Biên lai chuyển khoản mới #' . $maPhieu,
                'NoiDung' => 'Bệnh nhân ' . $user->HoTen . ' đã tải lên ảnh biên lai chuyển khoản (' . number_format((float) $thanhToan->SoTien) . ' đ) cho phiếu hẹn ' . $maPhieu . '. Vui lòng đối soát và xác nhận thu.',
                'DaDoc' => false,
                'NgayTao' => now(),
            ]);
        }

        return back()->with('success', 'Đã tải lên ảnh biên lai chuyển khoản! Lễ tân sẽ kiểm tra và xác nhận trong thời gian sớm nhất.');
    }

    public function update(Request $request, $id)
    {
        $thanhToan = ThanhToan::with(['lichhen.benhnhan'])->findOrFail($id);

        $thanhToan->update([
            'MaNguoiThu' => Auth::id(),
            'PhuongThuc' => $request->input('PhuongThuc', $thanhToan->PhuongThuc ?: 'TienMat'),
            'TrangThai' => 'DaThanhToan',
            'NgayThanhToan' => now(),
        ]);

        // Gửi thông báo xác nhận thanh toán cho bệnh nhân
        $patientUserId = $thanhToan->lichhen->benhnhan->MaUser ?? null;
        if ($patientUserId) {
            $maPhieu = $thanhToan->lichhen->MaPhieuHen ?? ('#' . $thanhToan->MaLichHen);
            ThongBao::create([
                'MaUser' => $patientUserId,
                'MaLichHen' => $thanhToan->MaLichHen,
                'TieuDe' => 'Xác nhận thanh toán thành công #' . $maPhieu,
                'NoiDung' => 'Phòng khám đã xác nhận thanh toán ' . number_format((float) $thanhToan->SoTien) . ' đ cho phiếu hẹn ' . $maPhieu . '.',
                'DaDoc' => false,
                'NgayTao' => now(),
            ]);
        }

        return back()->with('success', 'Đã xác nhận thu viện phí thành công!');
    }
}
