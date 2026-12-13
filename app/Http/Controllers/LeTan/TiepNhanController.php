<?php

namespace App\Http\Controllers\LeTan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LichHen;
use App\Models\BenhNhan;
use App\Models\BacSi;
use App\Models\DichVu;
use App\Models\PhongKham;
use App\Models\LichLamViec;
use App\Models\KetQuaKham;
use App\Models\ChiTietDichVu;
use App\Models\LichSuLichHen;
use App\Models\ThongBao;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TiepNhanController extends Controller
{
    /**
     * Hiển thị màn hình Tiếp Nhận & Điều Phối Bệnh Nhân của Lễ tân
     */
    public function index(Request $request)
    {
        $lichHens = LichHen::with([
            'benhnhan.user',
            'bacsi.user',
            'dichvu',
            'phongkham',
            'ketquakham',
        ])
            ->orderBy('MaLichHen', 'desc')
            ->get();

        $dichVus = DichVu::where('TrangThai', 'HoatDong')
            ->orderBy('MaDichVu', 'asc')
            ->get();

        $bacSis = BacSi::with('user')
            ->where('TrangThai', 'NhanLich')
            ->orderBy('MaBacSi', 'asc')
            ->get();

        $phongKhams = PhongKham::where('TrangThai', 'HoatDong')
            ->orderBy('MaPhong', 'asc')
            ->get();

        // Thống kê KPI
        $kpi = [
            'tong' => $lichHens->count(),
            'dat_truoc' => $lichHens->where('LoaiLichHen', '!=', 'VangLai')->count(),
            'vang_lai' => $lichHens->where('LoaiLichHen', 'VangLai')->count(),
            'cho_den' => $lichHens->whereIn('TrangThai', ['ChoXacNhan', 'DaXacNhan'])->count(),
            'cho_kham' => $lichHens->where('TrangThai', 'ChoKham')->count(),
            'dang_kham' => $lichHens->where('TrangThai', 'DangKham')->count(),
            'hoan_thanh' => $lichHens->where('TrangThai', 'HoanThanh')->count(),
        ];

        // Đếm số bệnh nhân đang chờ khám theo từng phòng
        $waitingByRoom = $lichHens->where('TrangThai', 'ChoKham')
            ->groupBy('MaPhong')
            ->map(fn ($items) => $items->count())
            ->toArray();

        // Danh sách bệnh nhân đã có để gợi ý khi nhập trùng SĐT / CCCD ở Modal Vãng Lai
        $existingPatients = BenhNhan::with('user')
            ->orderBy('MaBenhNhan', 'asc')
            ->get()
            ->map(function ($bn) {
                return [
                    'ma_benh_nhan' => $bn->MaBenhNhan,
                    'ma_code' => $bn->MaBenhNhanCode ?? ('BN' . str_pad($bn->MaBenhNhan, 4, '0', STR_PAD_LEFT)),
                    'ho_ten' => $bn->user->HoTen ?? '',
                    'so_dien_thoai' => $bn->user->SoDienThoai ?? '',
                    'cccd' => $bn->CCCD ?? '',
                    'ngay_sinh' => $bn->user && $bn->user->NgaySinh ? Carbon::parse($bn->user->NgaySinh)->format('Y-m-d') : '',
                    'gioi_tinh' => $bn->user->GioiTinh ?? 'Nam',
                    'dia_chi' => $bn->user->DiaChi ?? '',
                    'di_ung' => $bn->DiUng ?? '',
                ];
            });

        return view('letan.tiep-nhan', compact(
            'lichHens',
            'dichVus',
            'bacSis',
            'phongKhams',
            'kpi',
            'waitingByRoom',
            'existingPatients'
        ));
    }

    /**
     * API JSON lọc danh sách lịch hẹn theo trạng thái, bác sĩ/phòng và từ khóa
     */
    public function getList(Request $request)
    {
        $query = LichHen::with([
            'benhnhan.user',
            'bacsi.user',
            'dichvu',
            'phongkham',
            'ketquakham',
        ])->orderBy('MaLichHen', 'desc');

        $status = $request->query('trang_thai', 'all');
        if ($status === 'cho_den') {
            $query->whereIn('TrangThai', ['ChoXacNhan', 'DaXacNhan']);
        } elseif ($status !== 'all' && !empty($status)) {
            $query->where('TrangThai', $status);
        }

        if ($request->filled('ma_phong')) {
            $query->where('MaPhong', $request->query('ma_phong'));
        }

        if ($request->filled('ma_bac_si')) {
            $query->where('MaBacSi', $request->query('ma_bac_si'));
        }

        if ($request->filled('q')) {
            $kw = trim($request->query('q'));
            $query->where(function ($sub) use ($kw) {
                $sub->where('MaPhieuHen', 'like', "%{$kw}%")
                    ->orWhere('SoThuTu', 'like', "%{$kw}%")
                    ->orWhereHas('benhnhan', function ($bnQ) use ($kw) {
                        $bnQ->where('CCCD', 'like', "%{$kw}%")
                            ->orWhere('MaBenhNhanCode', 'like', "%{$kw}%")
                            ->orWhereHas('user', function ($uQ) use ($kw) {
                                $uQ->where('HoTen', 'like', "%{$kw}%")
                                    ->orWhere('SoDienThoai', 'like', "%{$kw}%");
                            });
                    });
            });
        }

        return response()->json([
            'data' => $query->get(),
        ]);
    }

    /**
     * Nghiệp vụ Check-in, Cấp STT & Lưu Sinh hiệu ban đầu
     * POST /le-tan/tiep-nhan/{id}/checkin
     */
    public function checkin(Request $request, $id)
    {
        $validated = $request->validate([
            'MaDichVu' => 'required|exists:dichvu,MaDichVu',
            'MaBacSi' => 'required|exists:bacsi,MaBacSi',
            'MaPhong' => 'nullable|exists:phongkham,MaPhong',
            'LyDoKham' => 'nullable|string|max:1000',
            'HuyetApTamThu' => 'nullable|integer|min:40|max:300',
            'HuyetApTamTruong' => 'nullable|integer|min:20|max:200',
            'NhipTim' => 'nullable|integer|min:20|max:250',
            'NhietDo' => 'nullable|numeric|min:30|max:45',
            'CanNang' => 'nullable|numeric|min:1|max:300',
            'ChieuCao' => 'nullable|numeric|min:20|max:250',
            'SpO2' => 'nullable|integer|min:50|max:100',
        ]);

        $lichHen = DB::transaction(function () use ($validated, $id) {
            $lh = LichHen::with(['benhnhan', 'phongkham'])->lockForUpdate()->findOrFail($id);
            $trangThaiCu = $lh->TrangThai;

            $maPhong = $validated['MaPhong'] ?: ($lh->MaPhong ?: 1);

            // Sinh SoThuTu tăng dần theo MaPhong trong ngày nếu chưa có hoặc đổi phòng
            $soThuTu = $lh->SoThuTu;
            if (empty($soThuTu) || (int) $lh->MaPhong !== (int) $maPhong) {
                $soThuTu = $this->generateSoThuTu($maPhong, $lh->NgayHen);
            }

            // 1. Cập nhật lichhen
            $lh->update([
                'MaDichVu' => $validated['MaDichVu'],
                'MaBacSi' => $validated['MaBacSi'],
                'MaPhong' => $maPhong,
                'SoThuTu' => $soThuTu,
                'ThoiGianCheckIn' => $lh->ThoiGianCheckIn ?? now(),
                'TrangThai' => 'ChoKham',
                'LyDoKham' => $validated['LyDoKham'] ?? $lh->LyDoKham,
                'NgayCapNhat' => now(),
            ]);

            // 2. Đồng bộ chitiet_dichvu
            $dichVu = DichVu::find($validated['MaDichVu']);
            if ($dichVu) {
                $chiTietDv = ChiTietDichVu::where('MaLichHen', $lh->MaLichHen)
                    ->where('TrangThai', 'ChoThucHien')
                    ->first();

                if ($chiTietDv) {
                    $chiTietDv->update([
                        'MaDichVu' => $dichVu->MaDichVu,
                        'DonGia' => $dichVu->GiaTien,
                    ]);
                } else {
                    ChiTietDichVu::create([
                        'MaLichHen' => $lh->MaLichHen,
                        'MaDichVu' => $dichVu->MaDichVu,
                        'SoLuong' => 1,
                        'DonGia' => $dichVu->GiaTien,
                        'TrangThai' => 'ChoThucHien',
                        'NgayChiDinh' => now(),
                    ]);
                }
            }

            // 3. Lưu sinh hiệu vào ketquakham
            KetQuaKham::updateOrCreate(
                ['MaLichHen' => $lh->MaLichHen],
                [
                    'HuyetApTamThu' => $validated['HuyetApTamThu'] ?? null,
                    'HuyetApTamTruong' => $validated['HuyetApTamTruong'] ?? null,
                    'NhipTim' => $validated['NhipTim'] ?? null,
                    'NhietDo' => $validated['NhietDo'] ?? null,
                    'CanNang' => $validated['CanNang'] ?? null,
                    'ChieuCao' => $validated['ChieuCao'] ?? null,
                    'SpO2' => $validated['SpO2'] ?? null,
                    'TrieuChung' => $validated['LyDoKham'] ?? $lh->LyDoKham,
                    'NgayTao' => now(),
                ]
            );

            // 4. Ghi log vào lichsulichhen
            LichSuLichHen::create([
                'MaLichHen' => $lh->MaLichHen,
                'MaUser' => Auth::id(),
                'TrangThaiCu' => $trangThaiCu,
                'TrangThaiMoi' => 'ChoKham',
                'LyDoThayDoi' => "Lễ tân xác nhận Check-in, cấp STT {$soThuTu} & ghi nhận sinh hiệu",
                'ThoiGianThayDoi' => now(),
            ]);

            if ($lh->benhnhan && $lh->benhnhan->MaUser) {
                ThongBao::create([
                    'MaUser' => $lh->benhnhan->MaUser,
                    'MaLichHen' => $lh->MaLichHen,
                    'TieuDe' => "Đã Check-in phiếu hẹn {$lh->MaPhieuHen} (STT: {$soThuTu})",
                    'NoiDung' => "Bạn đã được tiếp nhận tại quầy lễ tân với số thứ tự {$soThuTu}. Vui lòng chờ gọi tên vào phòng khám.",
                    'DaDoc' => false,
                    'NgayTao' => now(),
                ]);
            }

            return $lh;
        });

        return redirect()->route('letan.tiep-nhan', ['selected' => $lichHen->MaLichHen])
            ->with('success', "Check-in thành công cho phiếu {$lichHen->MaPhieuHen}! Số thứ tự: {$lichHen->SoThuTu}");
    }

    /**
     * Điều phối bệnh nhân vào phòng khám (Chuyển sang trạng thái DangKham)
     * POST /le-tan/tiep-nhan/{id}/vao-phong
     */
    public function vaoPhong(Request $request, $id)
    {
        $lichHen = DB::transaction(function () use ($id) {
            $lh = LichHen::with('benhnhan')->lockForUpdate()->findOrFail($id);
            $trangThaiCu = $lh->TrangThai;

            $updateData = [
                'TrangThai' => 'DangKham',
                'NgayCapNhat' => now(),
            ];

            if (empty($lh->ThoiGianCheckIn)) {
                $updateData['ThoiGianCheckIn'] = now();
            }
            if (empty($lh->SoThuTu)) {
                $updateData['SoThuTu'] = $this->generateSoThuTu($lh->MaPhong ?: 1, $lh->NgayHen);
            }

            $lh->update($updateData);

            LichSuLichHen::create([
                'MaLichHen' => $lh->MaLichHen,
                'MaUser' => Auth::id(),
                'TrangThaiCu' => $trangThaiCu,
                'TrangThaiMoi' => 'DangKham',
                'LyDoThayDoi' => 'Lễ tân gọi bệnh nhân vào phòng khám',
                'ThoiGianThayDoi' => now(),
            ]);

            return $lh;
        });

        return redirect()->route('letan.tiep-nhan', ['selected' => $lichHen->MaLichHen])
            ->with('success', "Đã chuyển bệnh nhân ({$lichHen->MaPhieuHen} - STT {$lichHen->SoThuTu}) vào phòng khám!");
    }

    /**
     * Tiếp nhận khách vãng lai (Walk-in)
     * POST /le-tan/tiep-nhan/vang-lai
     */
    public function storeVangLai(Request $request)
    {
        $validated = $request->validate([
            'HoTen' => 'required|string|max:100',
            'SoDienThoai' => 'required|string|max:15',
            'NgaySinh' => 'required|date',
            'GioiTinh' => 'required|string|max:10',
            'CCCD' => 'nullable|string|max:20',
            'DiaChi' => 'nullable|string|max:255',
            'DiUng' => 'nullable|string|max:500',
            'MaDichVu' => 'required|exists:dichvu,MaDichVu',
            'MaBacSi' => 'required|exists:bacsi,MaBacSi',
            'MaPhong' => 'nullable|exists:phongkham,MaPhong',
            'LyDoKham' => 'required|string|max:500',
        ]);

        $lichHen = DB::transaction(function () use ($validated) {
            // 1. Kiểm tra tồn tại bệnh nhân theo CCCD hoặc SoDienThoai để tránh trùng lặp
            $benhNhan = null;

            if (!empty($validated['CCCD'])) {
                $benhNhan = BenhNhan::with('user')
                    ->where('CCCD', trim($validated['CCCD']))
                    ->first();
            }

            if (!$benhNhan) {
                $existingUser = User::where('SoDienThoai', trim($validated['SoDienThoai']))
                    ->where('VaiTro', 'benhnhan')
                    ->first();

                if ($existingUser) {
                    $benhNhan = BenhNhan::where('MaUser', $existingUser->MaUser)->first();
                }
            }

            if (!$benhNhan) {
                // Tạo mới users với Email = NULL, MatKhau = NULL
                $newUser = User::create([
                    'HoTen' => $validated['HoTen'],
                    'Email' => null,
                    'MatKhau' => null,
                    'SoDienThoai' => $validated['SoDienThoai'],
                    'NgaySinh' => $validated['NgaySinh'],
                    'GioiTinh' => $validated['GioiTinh'],
                    'DiaChi' => $validated['DiaChi'] ?? null,
                    'VaiTro' => 'benhnhan',
                    'TrangThai' => 'HoatDong',
                    'NgayTao' => now(),
                ]);

                $benhNhan = BenhNhan::create([
                    'MaUser' => $newUser->MaUser,
                    'MaBenhNhanCode' => 'BN' . str_pad($newUser->MaUser, 5, '0', STR_PAD_LEFT),
                    'CCCD' => !empty($validated['CCCD']) ? trim($validated['CCCD']) : null,
                    'DiUng' => $validated['DiUng'] ?: 'Không có',
                    'TienSuBenh' => 'Khách vãng lai đăng ký tại quầy',
                    'NgayTao' => now(),
                ]);
            } else {
                // Cập nhật bổ sung Dị ứng / CCCD nếu có
                $updateBn = [];
                if (!empty($validated['DiUng'])) {
                    $updateBn['DiUng'] = $validated['DiUng'];
                }
                if (!empty($validated['CCCD']) && empty($benhNhan->CCCD)) {
                    $updateBn['CCCD'] = trim($validated['CCCD']);
                }
                if (!empty($updateBn)) {
                    $benhNhan->update($updateBn);
                }
            }

            // 2. Tìm lịch làm việc đang Mo hôm nay của MaBacSi đã chọn
            $today = Carbon::today()->toDateString();
            $lichLamViec = LichLamViec::where('MaBacSi', $validated['MaBacSi'])
                ->whereDate('NgayLamViec', $today)
                ->where('TrangThai', 'Mo')
                ->lockForUpdate()
                ->first();

            if (!$lichLamViec) {
                $defaultPhong = $validated['MaPhong'] ?: (($validated['MaBacSi'] % 2 === 1) ? 1 : 2);
                $lichLamViec = LichLamViec::create([
                    'MaBacSi' => $validated['MaBacSi'],
                    'MaPhong' => $defaultPhong,
                    'NgayLamViec' => $today,
                    'CaLamViec' => Carbon::now()->hour < 12 ? 'Ca sáng' : 'Ca chiều',
                    'GioBatDau' => Carbon::now()->hour < 12 ? '07:00:00' : '13:00:00',
                    'GioKetThuc' => Carbon::now()->hour < 12 ? '11:30:00' : '17:00:00',
                    'SoLuongToiDa' => 20,
                    'SoLuongDaDat' => 0,
                    'TrangThai' => 'Mo',
                    'NgayTao' => now(),
                ]);
            }

            $lichLamViec->increment('SoLuongDaDat');

            $maPhong = $validated['MaPhong'] ?: ($lichLamViec->MaPhong ?: 1);
            $soThuTu = $this->generateSoThuTu($maPhong, $today);
            $maPhieuHen = LichHen::generateMaPhieuHen($today, $soThuTu);

            // 3. Tạo lichhen với LoaiLichHen = 'VangLai', TrangThai = 'ChoKham', ThoiGianCheckIn = now()
            $newLichHen = LichHen::create([
                'MaBenhNhan' => $benhNhan->MaBenhNhan,
                'MaBacSi' => $validated['MaBacSi'],
                'MaLichLamViec' => $lichLamViec->MaLichLamViec,
                'MaDichVu' => $validated['MaDichVu'],
                'MaPhong' => $maPhong,
                'MaNguoiTao' => Auth::id(),
                'MaPhieuHen' => $maPhieuHen,
                'SoThuTu' => $soThuTu,
                'LoaiLichHen' => 'VangLai',
                'NgayHen' => $today,
                'GioHen' => Carbon::now()->format('H:i:s'),
                'ThoiGianCheckIn' => now(),
                'LyDoKham' => $validated['LyDoKham'],
                'TrangThai' => 'ChoKham',
                'NgayTao' => now(),
                'NgayCapNhat' => now(),
            ]);

            // 4. Tạo chitiet_dichvu & ghi log lichsulichhen
            $dichVu = DichVu::find($validated['MaDichVu']);
            if ($dichVu) {
                ChiTietDichVu::create([
                    'MaLichHen' => $newLichHen->MaLichHen,
                    'MaDichVu' => $dichVu->MaDichVu,
                    'SoLuong' => 1,
                    'DonGia' => $dichVu->GiaTien,
                    'TrangThai' => 'ChoThucHien',
                    'NgayChiDinh' => now(),
                ]);
            }

            LichSuLichHen::create([
                'MaLichHen' => $newLichHen->MaLichHen,
                'MaUser' => Auth::id(),
                'TrangThaiCu' => 'MoiTao',
                'TrangThaiMoi' => 'ChoKham',
                'LyDoThayDoi' => "Tiếp nhận khách vãng lai tại quầy, cấp STT {$soThuTu}",
                'ThoiGianThayDoi' => now(),
            ]);

            return $newLichHen;
        });

        return redirect()->route('letan.tiep-nhan', ['selected' => $lichHen->MaLichHen])
            ->with('success', "Đã tiếp nhận khách vãng lai! Mã phiếu: {$lichHen->MaPhieuHen} - STT: {$lichHen->SoThuTu}");
    }

    /**
     * Tra cứu nhanh theo MaPhieuHen cho Modal Quét Mã QR Check-in
     * GET /le-tan/tiep-nhan/tra-cuu-ma?ma_phieu={code}
     */
    public function lookupByCode(Request $request)
    {
        $code = trim($request->query('ma_phieu', ''));
        if (empty($code)) {
            return response()->json(['found' => false, 'message' => 'Vui lòng nhập mã phiếu hẹn.']);
        }

        $lichHen = LichHen::with(['benhnhan.user', 'bacsi.user', 'dichvu', 'phongkham'])
            ->where('MaPhieuHen', $code)
            ->orWhere('SoThuTu', $code)
            ->first();

        if (!$lichHen) {
            return response()->json([
                'found' => false,
                'message' => "Không tìm thấy phiếu hẹn với mã '{$code}'.",
            ]);
        }

        return response()->json([
            'found' => true,
            'lich_hen' => [
                'ma_lich_hen' => $lichHen->MaLichHen,
                'ma_phieu_hen' => $lichHen->MaPhieuHen,
                'so_thu_tu' => $lichHen->SoThuTu,
                'ho_ten' => $lichHen->benhnhan->user->HoTen ?? 'Bệnh nhân',
                'so_dien_thoai' => $lichHen->benhnhan->user->SoDienThoai ?? '---',
                'dich_vu' => $lichHen->dichvu->TenDichVu ?? 'Khám nội tổng quát',
                'ma_dich_vu' => $lichHen->MaDichVu,
                'bac_si' => $lichHen->bacsi->user->HoTen ?? 'Bác sĩ',
                'ma_bac_si' => $lichHen->MaBacSi,
                'ma_phong' => $lichHen->MaPhong,
                'ten_phong' => $lichHen->phongkham->TenPhong ?? 'Phòng khám 101',
                'ngay_hen' => Carbon::parse($lichHen->NgayHen)->format('d/m/Y'),
                'gio_hen' => substr($lichHen->GioHen, 0, 5),
                'trang_thai' => $lichHen->TrangThai,
            ],
        ]);
    }

    /**
     * Sinh số thứ tự tăng dần theo MaPhong trong ngày (A001, B001, C001...)
     */
    private function generateSoThuTu($maPhong, $ngayHen): string
    {
        $letters = [1 => 'A', 2 => 'B', 3 => 'C', 4 => 'D'];
        $prefix = $letters[(int) $maPhong] ?? 'A';

        $existingCount = LichHen::where('MaPhong', $maPhong)
            ->whereDate('NgayHen', $ngayHen)
            ->whereNotNull('SoThuTu')
            ->count();

        do {
            $existingCount++;
            $candidate = $prefix . str_pad($existingCount, 3, '0', STR_PAD_LEFT);
            $exists = LichHen::where('MaPhong', $maPhong)
                ->whereDate('NgayHen', $ngayHen)
                ->where('SoThuTu', $candidate)
                ->exists();
        } while ($exists);

        return $candidate;
    }
}
