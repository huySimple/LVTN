<?php

namespace App\Http\Controllers\BenhNhan;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PaymentQrController;
use Illuminate\Http\Request;
use App\Models\DichVu;
use App\Models\BacSi;
use App\Models\BenhNhan;
use App\Models\LichLamViec;
use App\Models\LichHen;
use App\Models\ChiTietDichVu;
use App\Models\ThanhToan;
use App\Models\ThongBao;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DatLichController extends Controller
{
    /**
     * Hiển thị màn hình Đặt lịch khám trực tuyến cho Bệnh nhân
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $benhNhan = BenhNhan::firstOrCreate(
            ['MaUser' => $user->MaUser],
            [
                'MaBenhNhanCode' => 'BN' . str_pad($user->MaUser, 4, '0', STR_PAD_LEFT),
                'NgayTao' => now(),
            ]
        );

        $dichVus = DichVu::where('TrangThai', 'HoatDong')
            ->orderBy('MaDichVu', 'asc')
            ->get();

        $bacSis = BacSi::with('user')
            ->where('TrangThai', 'NhanLich')
            ->orderBy('MaBacSi', 'asc')
            ->get();

        $selectedDichVuId = $request->query('dich_vu');

        // Tạo danh sách 14 ngày tới để hiển thị trên thanh chọn ngày
        $upcomingDays = [];
        $dayNames = [
            0 => 'CN',
            1 => 'Thứ 2',
            2 => 'Thứ 3',
            3 => 'Thứ 4',
            4 => 'Thứ 5',
            5 => 'Thứ 6',
            6 => 'Thứ 7',
        ];

        for ($i = 0; $i < 14; $i++) {
            $date = Carbon::today()->addDays($i);
            $upcomingDays[] = [
                'date' => $date->format('Y-m-d'),
                'day_label' => $i === 0 ? 'Hôm nay' : ($i === 1 ? 'Ngày mai' : $dayNames[$date->dayOfWeek]),
                'day_number' => $date->format('d/m'),
                'full_label' => $dayNames[$date->dayOfWeek] . ', ' . $date->format('d/m/Y'),
            ];
        }

        // Lấy danh sách ngày bác sĩ có ca trực đang mở
        $openSchedules = LichLamViec::where('TrangThai', 'Mo')
            ->whereColumn('SoLuongDaDat', '<', 'SoLuongToiDa')
            ->whereDate('NgayLamViec', '>=', Carbon::today()->toDateString())
            ->get(['MaBacSi', 'NgayLamViec'])
            ->groupBy('MaBacSi')
            ->map(fn ($items) => $items->pluck('NgayLamViec')->map(fn ($d) => Carbon::parse($d)->format('Y-m-d'))->unique()->values())
            ->toArray();

        return view('benhnhan.dat-lich', compact(
            'user',
            'benhNhan',
            'dichVus',
            'bacSis',
            'selectedDichVuId',
            'upcomingDays',
            'openSchedules'
        ));
    }

    /**
     * API lấy danh sách ca trực và khung giờ khám trống (AJAX JSON)
     * GET /benh-nhan/dat-lich/khung-gio?ma_bac_si={id}&ngay_hen={Y-m-d}
     */
    public function getAvailableSlots(Request $request)
    {
        $maBacSi = (int) $request->query('ma_bac_si');
        $ngayHen = $request->query('ngay_hen', Carbon::today()->format('Y-m-d'));
        $thoiLuong = max(15, (int) $request->query('thoi_luong', 30));

        if (!$maBacSi || !$ngayHen) {
            return response()->json([
                'shifts' => [],
                'message' => 'Vui lòng chọn bác sĩ và ngày khám.',
            ]);
        }

        // Kiểm tra bác sĩ có lịch làm việc trong ngày đó chưa; nếu chưa có bản ghi nào thì khởi tạo ca mặc định
        $existingAny = LichLamViec::where('MaBacSi', $maBacSi)
            ->whereDate('NgayLamViec', $ngayHen)
            ->exists();

        if (!$existingAny) {
            $defaultPhong = ($maBacSi % 2 === 1) ? 1 : 2;
            LichLamViec::insert([
                [
                    'MaBacSi' => $maBacSi,
                    'MaPhong' => $defaultPhong,
                    'NgayLamViec' => $ngayHen,
                    'CaLamViec' => 'Ca sáng',
                    'GioBatDau' => '07:00:00',
                    'GioKetThuc' => '11:00:00',
                    'SoLuongToiDa' => 10,
                    'SoLuongDaDat' => 0,
                    'TrangThai' => 'Mo',
                    'NgayTao' => now(),
                ],
                [
                    'MaBacSi' => $maBacSi,
                    'MaPhong' => $defaultPhong,
                    'NgayLamViec' => $ngayHen,
                    'CaLamViec' => 'Ca chiều',
                    'GioBatDau' => '13:00:00',
                    'GioKetThuc' => '17:00:00',
                    'SoLuongToiDa' => 10,
                    'SoLuongDaDat' => 0,
                    'TrangThai' => 'Mo',
                    'NgayTao' => now(),
                ],
            ]);
        }

        // 1. Truy vấn lichlamviec join phongkham với TrangThai = 'Mo' và SoLuongDaDat < SoLuongToiDa
        $lichLamViecs = LichLamViec::with('phongkham')
            ->where('MaBacSi', $maBacSi)
            ->whereDate('NgayLamViec', $ngayHen)
            ->where('TrangThai', 'Mo')
            ->whereColumn('SoLuongDaDat', '<', 'SoLuongToiDa')
            ->orderBy('GioBatDau', 'asc')
            ->get();

        // 2. Truy vấn các GioHen đã được đặt trong lichhen (TrangThai != 'DaHuy')
        $bookedTimes = LichHen::where('MaBacSi', $maBacSi)
            ->whereDate('NgayHen', $ngayHen)
            ->where('TrangThai', '!=', 'DaHuy')
            ->pluck('GioHen')
            ->map(fn ($time) => substr($time, 0, 5))
            ->toArray();

        $now = Carbon::now();

        $shifts = [];

        foreach ($lichLamViecs as $llv) {
            $start = Carbon::parse($ngayHen . ' ' . $llv->GioBatDau);
            $end = Carbon::parse($ngayHen . ' ' . $llv->GioKetThuc);
            $stepMinutes = 30;

            $slots = [];
            $cursor = $start->copy();

            while ($cursor->copy()->addMinutes($stepMinutes)->lte($end)) {
                $timeHi = $cursor->format('H:i');
                $timeHis = $cursor->format('H:i:s');

                $isBooked = in_array($timeHi, $bookedTimes, true);
                $isPast = $cursor->lte($now);
                $isAvailable = !$isBooked && !$isPast && ($llv->SoLuongDaDat < $llv->SoLuongToiDa);

                $slots[] = [
                    'time_label' => $timeHi,
                    'time_value' => $timeHis,
                    'is_available' => $isAvailable,
                    'reason' => $isBooked ? 'Đã đặt' : ($isPast ? 'Quá giờ hiện tại' : 'Còn trống'),
                ];

                $cursor->addMinutes($stepMinutes);
            }

            $isMorning = (int) substr($llv->GioBatDau, 0, 2) < 12;
            $tenPhong = $llv->phongkham->TenPhong ?? 'Phòng khám Nội';
            $tang = $llv->phongkham->Tang ?? 'Tầng 1';

            $shifts[] = [
                'ma_lich_lam_viec' => $llv->MaLichLamViec,
                'ca_lam_viec' => $llv->CaLamViec ?: ($isMorning ? 'Ca Sáng' : 'Ca Chiều'),
                'nhom_ca' => $isMorning ? 'sang' : 'chieu',
                'khung_gio_ca' => substr($llv->GioBatDau, 0, 5) . ' - ' . substr($llv->GioKetThuc, 0, 5),
                'ten_phong' => $tenPhong,
                'tang' => $tang,
                'phong_full' => $tenPhong . ($tang ? ' - ' . $tang : ''),
                'so_luong_toi_da' => (int) $llv->SoLuongToiDa,
                'so_luong_da_dat' => (int) $llv->SoLuongDaDat,
                'so_luong_con_trong' => max(0, (int) $llv->SoLuongToiDa - (int) $llv->SoLuongDaDat),
                'slots' => $slots,
            ];
        }

        return response()->json([
            'shifts' => $shifts,
            'ngay_hen' => $ngayHen,
        ]);
    }

    /**
     * Xử lý Lưu Lịch Hẹn trong DB::transaction() + lockForUpdate()
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'MaDichVu' => 'required|exists:dichvu,MaDichVu',
            'MaBacSi' => 'required|exists:bacsi,MaBacSi',
            'MaLichLamViec' => 'required|exists:lichlamviec,MaLichLamViec',
            'NgayHen' => 'required|date|after_or_equal:today',
            'GioHen' => 'required|string',
            'LyDoKham' => 'required|string|max:500',
            'PhuongThuc' => 'required|in:TienMat,ChuyenKhoan',
            'AnhBienLai' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'MaDichVu.required' => 'Vui lòng chọn gói dịch vụ khám bệnh.',
            'MaBacSi.required' => 'Vui lòng chọn bác sĩ phụ trách.',
            'MaLichLamViec.required' => 'Vui lòng chọn ca làm việc hợp lệ.',
            'NgayHen.required' => 'Vui lòng chọn ngày hẹn khám.',
            'NgayHen.after_or_equal' => 'Ngày hẹn khám không được nhỏ hơn ngày hiện tại.',
            'GioHen.required' => 'Vui lòng chọn khung giờ khám.',
            'LyDoKham.required' => 'Vui lòng nhập triệu chứng hoặc lý do khám bệnh.',
            'LyDoKham.max' => 'Lý do khám không vượt quá 500 ký tự.',
            'PhuongThuc.required' => 'Vui lòng chọn phương thức thanh toán.',
            'PhuongThuc.in' => 'Phương thức thanh toán không hợp lệ.',
            'AnhBienLai.image' => 'Ảnh biên lai phải là tệp hình ảnh hợp lệ.',
            'AnhBienLai.mimes' => 'Ảnh biên lai chỉ hỗ trợ JPG, JPEG, PNG hoặc WEBP.',
            'AnhBienLai.max' => 'Dung lượng ảnh biên lai tối đa 5MB.',
        ]);

        $user = Auth::user();
        $benhNhan = BenhNhan::firstOrCreate(
            ['MaUser' => $user->MaUser],
            [
                'MaBenhNhanCode' => 'BN' . str_pad($user->MaUser, 4, '0', STR_PAD_LEFT),
                'NgayTao' => now(),
            ]
        );

        $dichVu = DichVu::findOrFail($validated['MaDichVu']);

        $result = DB::transaction(function () use ($validated, $user, $benhNhan, $dichVu) {
            // Khóa bản ghi lịch làm việc để chống Race Condition
            $lichLamViec = LichLamViec::where('MaLichLamViec', $validated['MaLichLamViec'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($lichLamViec->TrangThai !== 'Mo' || $lichLamViec->SoLuongDaDat >= $lichLamViec->SoLuongToiDa) {
                throw ValidationException::withMessages([
                    'GioHen' => 'Ca khám này đã đủ số lượng bệnh nhân hoặc đã đóng. Vui lòng chọn ca khám khác.',
                ]);
            }

            // Ràng buộc không được đặt lịch trễ hơn / trước giờ hiện tại
            $gioHenFormatted = strlen($validated['GioHen']) === 5
                ? $validated['GioHen'] . ':00'
                : $validated['GioHen'];

            $appointmentDateTime = Carbon::parse($validated['NgayHen'] . ' ' . $gioHenFormatted);
            if ($appointmentDateTime->lte(Carbon::now())) {
                throw ValidationException::withMessages([
                    'GioHen' => 'Không thể đặt lịch cho khung giờ đã qua (' . substr($gioHenFormatted, 0, 5) . '). Vui lòng chọn giờ lớn hơn giờ hiện tại.',
                ]);
            }

            // Kiểm tra trùng khung giờ của bác sĩ

            $isDuplicate = LichHen::where('MaBacSi', $validated['MaBacSi'])
                ->whereDate('NgayHen', $validated['NgayHen'])
                ->where('GioHen', $gioHenFormatted)
                ->where('TrangThai', '!=', 'DaHuy')
                ->lockForUpdate()
                ->exists();

            if ($isDuplicate) {
                throw ValidationException::withMessages([
                    'GioHen' => 'Khung giờ ' . substr($gioHenFormatted, 0, 5) . ' vừa có bệnh nhân khác đặt. Vui lòng chọn khung giờ khác.',
                ]);
            }

            // Sinh STT không trùng trong ngày theo ca (Sáng: A001..., Chiều: B001...)
            $prefix = ((int) substr($lichLamViec->GioBatDau, 0, 2) < 12) ? 'A' : 'B';
            $sttNumber = max(
                $lichLamViec->SoLuongDaDat + 1,
                LichHen::whereDate('NgayHen', $validated['NgayHen'])
                    ->where('SoThuTu', 'like', $prefix . '%')
                    ->count() + 1
            );
            do {
                $soThuTu = $prefix . str_pad($sttNumber, 3, '0', STR_PAD_LEFT);
                $sttNumber++;
            } while (
                LichHen::whereDate('NgayHen', $validated['NgayHen'])
                    ->where('SoThuTu', $soThuTu)
                    ->exists()
            );

            // Sinh mã phiếu hẹn theo ymd + STT (VD: 261205A001)
            $maPhieuHen = LichHen::generateMaPhieuHen($validated['NgayHen'], $soThuTu);

            // 1. Tạo bản ghi lichhen
            $newLichHen = LichHen::create([
                'MaBenhNhan' => $benhNhan->MaBenhNhan,
                'MaBacSi' => $validated['MaBacSi'],
                'MaLichLamViec' => $lichLamViec->MaLichLamViec,
                'MaDichVu' => $dichVu->MaDichVu,
                'MaPhong' => $lichLamViec->MaPhong,
                'MaNguoiTao' => $user->MaUser,
                'MaPhieuHen' => $maPhieuHen,
                'SoThuTu' => $soThuTu,
                'LoaiLichHen' => 'DatTruoc',
                'NgayHen' => $validated['NgayHen'],
                'GioHen' => $gioHenFormatted,
                'LyDoKham' => $validated['LyDoKham'],
                'TrangThai' => 'ChoXacNhan',
                'NgayTao' => now(),
                'NgayCapNhat' => now(),
            ]);

            // 2. Tạo bản ghi chitiet_dichvu
            ChiTietDichVu::create([
                'MaLichHen' => $newLichHen->MaLichHen,
                'MaDichVu' => $dichVu->MaDichVu,
                'SoLuong' => 1,
                'DonGia' => $dichVu->GiaTien,
                'TrangThai' => 'ChoThucHien',
                'NgayChiDinh' => now(),
            ]);

            // 3. Tạo bản ghi thanhtoan theo phương thức bệnh nhân đã chọn (TienMat hoặc ChuyenKhoan)
            $thanhToan = ThanhToan::create([
                'MaLichHen' => $newLichHen->MaLichHen,
                'TienDichVu' => $dichVu->GiaTien,
                'TienThuoc' => 0,
                'SoTien' => $dichVu->GiaTien,
                'PhuongThuc' => $validated['PhuongThuc'],
                'MaGiaoDich' => $validated['PhuongThuc'] === 'ChuyenKhoan' ? ('CK' . date('ymd') . rand(100, 999)) : null,
                'TrangThai' => 'ChoThanhToan',
                'NgayTao' => now(),
            ]);

            // 4. Tăng SoLuongDaDat trong lichlamviec lên +1
            $lichLamViec->increment('SoLuongDaDat');

            // 5. Tạo thông báo xác nhận trong thongbao
            $tenPt = $validated['PhuongThuc'] === 'ChuyenKhoan' ? 'Chuyển khoản' : 'Tiền mặt';
            ThongBao::create([
                'MaUser' => $user->MaUser,
                'MaLichHen' => $newLichHen->MaLichHen,
                'TieuDe' => 'Đặt lịch khám thành công #' . $maPhieuHen,
                'NoiDung' => 'Phiếu hẹn ' . $maPhieuHen . ' (STT: ' . $soThuTu . ') ngày ' . Carbon::parse($validated['NgayHen'])->format('d/m/Y') . ' lúc ' . substr($gioHenFormatted, 0, 5) . ' (' . $tenPt . ') đã được tiếp nhận.',
                'DaDoc' => false,
                'NgayTao' => now(),
            ]);

            return ['lichHen' => $newLichHen, 'thanhToan' => $thanhToan];
        });

        $lichHen = $result['lichHen'];
        $thanhToan = $result['thanhToan'];

        // Nếu chọn Chuyển khoản -> chuyển thẳng sang cổng PayOS để tạo QR và tự động cập nhật trạng thái
        if ($validated['PhuongThuc'] === 'ChuyenKhoan') {
            if (PaymentQrController::isPayOsConfigured()) {
                return redirect()->route('benhnhan.thanh-toan.payos.checkout', $thanhToan->MaThanhToan);
            }

            return redirect()->route('benhnhan.thanh-toan.index')
                ->with('success', "Đặt lịch thành công! Mã phiếu hẹn: {$lichHen->MaPhieuHen}. Vui lòng cấu hình khóa PayOS trong .env để thanh toán tự động.");
        }

        return redirect()->route('benhnhan.lich-hen.index')
            ->with('success', "Đặt lịch khám thành công! Mã phiếu hẹn: {$lichHen->MaPhieuHen} (STT: {$lichHen->SoThuTu}).");
    }
}
