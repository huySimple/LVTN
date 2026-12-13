<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LichHen;
use App\Models\BacSi;
use App\Models\DichVu;
use App\Models\BenhNhan;
use App\Models\LichLamViec;
use App\Models\LichSuLichHen;
use App\Models\ThongBao;
use App\Models\ChiTietDichVu;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class LichHenController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user && $user->VaiTro === 'benhnhan') {
            $benhNhanIds = BenhNhan::where('MaUser', $user->MaUser)->pluck('MaBenhNhan');

            $lichHens = $benhNhanIds->isNotEmpty()
                ? LichHen::with(['benhnhan.user', 'bacsi.user', 'dichvu', 'phongkham'])
                    ->whereIn('MaBenhNhan', $benhNhanIds)
                    ->orderBy('MaLichHen', 'desc')
                    ->get()
                : collect();

            return view('admin.lichhen.index', compact('lichHens'));
        }

        if ($user && $user->VaiTro === 'bacsi') {
            $bacSiIds = BacSi::where('MaUser', $user->MaUser)->pluck('MaBacSi');

            $lichHens = $bacSiIds->isNotEmpty()
                ? LichHen::with(['benhnhan.user', 'bacsi.user', 'dichvu', 'phongkham'])
                    ->whereIn('MaBacSi', $bacSiIds)
                    ->whereDate('NgayHen', Carbon::today())
                    ->whereIn('TrangThai', ['ChoKham', 'DangKham', 'HoanThanh'])
                    ->whereNotNull('ThoiGianCheckIn')
                    ->orderBy('MaLichHen', 'desc')
                    ->get()
                : collect();

            return view('admin.lichhen.index', compact('lichHens'));
        }

        $lichHens = LichHen::with(['benhnhan.user', 'bacsi.user', 'dichvu', 'phongkham'])
            ->orderBy('MaLichHen', 'desc')
            ->get();

        return view('admin.lichhen.index', compact('lichHens'));
    }

    /**
     * Tất cả các lịch khám của Bác sĩ (mọi ngày)
     */
    public function allForDoctor()
    {
        $user = Auth::user();
        $bacSiIds = BacSi::where('MaUser', $user->MaUser)->pluck('MaBacSi');

        $lichHens = $bacSiIds->isNotEmpty()
            ? LichHen::with(['benhnhan.user', 'bacsi.user', 'dichvu', 'phongkham'])
                ->whereIn('MaBacSi', $bacSiIds)
                ->orderBy('MaLichHen', 'desc')
                ->get()
            : collect();

        $isAllDoctorView = true;

        return view('admin.lichhen.index', compact('lichHens', 'isAllDoctorView'));
    }

    public function create(Request $request)
    {
        $dichVus = DichVu::where('TrangThai', 'HoatDong')->get();
        $bacSis = BacSi::with('user')->where('TrangThai', 'NhanLich')->get();
        $selectedDichVuId = $request->query('dich_vu');

        return view('benhnhan.datlich', compact('dichVus', 'bacSis', 'selectedDichVuId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'MaBacSi' => 'required|exists:bacsi,MaBacSi',
            'MaDichVu' => 'required|exists:dichvu,MaDichVu',
            'NgayHen' => 'required|date|after_or_equal:today',
            'GioHen' => 'required',
            'LyDoKham' => 'nullable|string|max:500',
        ]);

        // Ràng buộc không được đặt lịch trễ hơn / trước giờ hiện tại
        $gioHenFormatted = strlen($validated['GioHen']) === 5
            ? $validated['GioHen'] . ':00'
            : $validated['GioHen'];

        if (Carbon::parse($validated['NgayHen'] . ' ' . $gioHenFormatted)->lte(Carbon::now())) {
            return back()
                ->withErrors(['GioHen' => 'Không thể đặt lịch cho khung giờ đã qua (' . substr($gioHenFormatted, 0, 5) . '). Vui lòng chọn giờ lớn hơn giờ hiện tại.'])
                ->withInput();
        }

        $user = Auth::user();
        $benhNhan = BenhNhan::where('MaUser', $user->MaUser)->first();

        if (!$benhNhan) {
            $benhNhan = BenhNhan::create([
                'MaUser' => $user->MaUser,
                'MaBenhNhanCode' => 'BN' . str_pad($user->MaUser, 4, '0', STR_PAD_LEFT),
                'NgayTao' => now(),
            ]);
        }

        $lichLamViec = LichLamViec::where('MaBacSi', $validated['MaBacSi'])
            ->whereDate('NgayLamViec', $validated['NgayHen'])
            ->first();

        if (!$lichLamViec) {
            $lichLamViec = LichLamViec::first();
        }

        $maLichLamViec = $lichLamViec ? $lichLamViec->MaLichLamViec : 1;
        $maPhong = $lichLamViec ? ($lichLamViec->MaPhong ?? 1) : 1;

        $countToday = LichHen::whereDate('NgayHen', $validated['NgayHen'])->count() + 1;
        do {
            $soThuTu = 'A' . str_pad($countToday, 3, '0', STR_PAD_LEFT);
            $countToday++;
        } while (
            LichHen::whereDate('NgayHen', $validated['NgayHen'])
                ->where('SoThuTu', $soThuTu)
                ->exists()
        );
        $phieuHen = LichHen::generateMaPhieuHen($validated['NgayHen'], $soThuTu);

        $lichHen = LichHen::create([
            'MaBenhNhan' => $benhNhan->MaBenhNhan,
            'MaBacSi' => $validated['MaBacSi'],
            'MaLichLamViec' => $maLichLamViec,
            'MaDichVu' => $validated['MaDichVu'],
            'MaPhong' => $maPhong,
            'MaNguoiTao' => $user->MaUser,
            'MaPhieuHen' => $phieuHen,
            'SoThuTu' => $soThuTu,
            'LoaiLichHen' => 'DatTruoc',
            'NgayHen' => $validated['NgayHen'],
            'GioHen' => $validated['GioHen'],
            'LyDoKham' => $validated['LyDoKham'] ?? 'Khám nội tổng quát',
            'TrangThai' => 'ChoXacNhan',
            'NgayTao' => now(),
            'NgayCapNhat' => now(),
        ]);

        $dichVu = DichVu::find($validated['MaDichVu']);
        if ($dichVu) {
            ChiTietDichVu::create([
                'MaLichHen' => $lichHen->MaLichHen,
                'MaDichVu' => $dichVu->MaDichVu,
                'SoLuong' => 1,
                'DonGia' => $dichVu->GiaTien,
                'TrangThai' => 'ChoThucHien',
                'NgayChiDinh' => now(),
            ]);
        }

        ThongBao::create([
            'MaUser' => $user->MaUser,
            'MaLichHen' => $lichHen->MaLichHen,
            'TieuDe' => 'Đặt lịch hẹn mới #' . $phieuHen,
            'NoiDung' => 'Phiếu hẹn ' . $phieuHen . ' (STT: ' . $soThuTu . ') ngày ' . \Carbon\Carbon::parse($lichHen->NgayHen)->format('d/m/Y') . ' lúc ' . substr($lichHen->GioHen, 0, 5) . ' đang chờ xác nhận.',
            'DaDoc' => false,
            'NgayTao' => now(),
        ]);

        return redirect()->route('benhnhan.lich-hen.index')
            ->with('success', "Đặt lịch hẹn thành công! Mã phiếu hẹn: {$phieuHen} (STT: {$soThuTu}).");
    }

    public function update(Request $request, $id)
    {
        $lichHen = LichHen::with('benhnhan')->findOrFail($id);
        $trangThaiCu = $lichHen->TrangThai;
        $trangThaiMoi = $request->input('TrangThai', 'DaXacNhan');

        $updateData = [
            'TrangThai' => $trangThaiMoi,
            'NgayCapNhat' => now(),
        ];

        $lichHen->update($updateData);

        LichSuLichHen::create([
            'MaLichHen' => $lichHen->MaLichHen,
            'MaUser' => Auth::id(),
            'TrangThaiCu' => $trangThaiCu,
            'TrangThaiMoi' => $trangThaiMoi,
            'LyDoThayDoi' => $trangThaiMoi === 'DaXacNhan'
                ? 'Lễ tân đã xác nhận & check-in lịch hẹn'
                : ($trangThaiMoi === 'HoanThanh' ? 'Hoàn thành ca khám' : 'Hủy lịch hẹn'),
            'ThoiGianThayDoi' => now(),
        ]);

        if ($lichHen->benhnhan && $lichHen->benhnhan->MaUser) {
            $maPhieu = $lichHen->MaPhieuHen ?? ('#' . $lichHen->MaLichHen);
            $tieuDe = $trangThaiMoi === 'DaXacNhan'
                ? "Lịch hẹn {$maPhieu} đã được xác nhận"
                : ($trangThaiMoi === 'HoanThanh' ? "Lịch hẹn {$maPhieu} đã hoàn thành" : "Lịch hẹn {$maPhieu} đã bị hủy");

            ThongBao::create([
                'MaUser' => $lichHen->benhnhan->MaUser,
                'MaLichHen' => $lichHen->MaLichHen,
                'TieuDe' => $tieuDe,
                'NoiDung' => "Phiếu hẹn {$maPhieu} ngày " . \Carbon\Carbon::parse($lichHen->NgayHen)->format('d/m/Y') . " lúc " . substr($lichHen->GioHen, 0, 5) . " đã chuyển sang trạng thái mới.",
                'DaDoc' => false,
                'NgayTao' => now(),
            ]);
        }

        return back()->with('success', 'Đã cập nhật trạng thái lịch hẹn thành công!');
    }

    public function destroy(Request $request, $id)
    {
        $lichHen = LichHen::findOrFail($id);
        $trangThaiCu = $lichHen->TrangThai;

        $lichHen->update([
            'TrangThai' => 'DaHuy',
            'LyDoHuy' => $request->input('LyDoHuy', 'Bệnh nhân yêu cầu hủy lịch'),
            'NgayCapNhat' => now(),
        ]);

        LichSuLichHen::create([
            'MaLichHen' => $lichHen->MaLichHen,
            'MaUser' => Auth::id(),
            'TrangThaiCu' => $trangThaiCu,
            'TrangThaiMoi' => 'DaHuy',
            'LyDoThayDoi' => 'Bệnh nhân hủy lịch hẹn',
            'ThoiGianThayDoi' => now(),
        ]);

        return back()->with('success', 'Đã hủy lịch hẹn thành công!');
    }
}
