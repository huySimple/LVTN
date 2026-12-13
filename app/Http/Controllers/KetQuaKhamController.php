<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KetQuaKham;
use App\Models\LichHen;
use App\Models\BenhNhan;
use App\Models\BacSi;
use App\Models\Kho;
use App\Models\DonThuoc;
use App\Models\ChiTietDonThuoc;
use App\Models\ThanhToan;
use App\Models\ThongBao;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KetQuaKhamController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user && $user->VaiTro === 'benhnhan') {
            $benhNhanIds = BenhNhan::where('MaUser', $user->MaUser)->pluck('MaBenhNhan');

            $ketQuaKhams = $benhNhanIds->isNotEmpty()
                ? KetQuaKham::with(['lichhen.benhnhan.user', 'lichhen.bacsi.user', 'lichhen.dichvu', 'donthuoc.chitietdonthuoc.thuoc'])
                    ->whereHas('lichhen', function ($query) use ($benhNhanIds) {
                        $query->whereIn('MaBenhNhan', $benhNhanIds);
                    })
                    ->orderBy('MaKetQua', 'desc')
                    ->get()
                : collect();

            return view('admin.ketquakham.index', compact('ketQuaKhams'));
        }

        if ($user && $user->VaiTro === 'bacsi') {
            $bacSiIds = BacSi::where('MaUser', $user->MaUser)->pluck('MaBacSi');

            $ketQuaKhams = $bacSiIds->isNotEmpty()
                ? KetQuaKham::with(['lichhen.benhnhan.user', 'lichhen.bacsi.user', 'lichhen.dichvu', 'donthuoc.chitietdonthuoc.thuoc'])
                    ->whereHas('lichhen', function ($query) use ($bacSiIds) {
                        $query->whereIn('MaBacSi', $bacSiIds);
                    })
                    ->orderBy('MaKetQua', 'desc')
                    ->get()
                : collect();

            $lichHensChoKham = $bacSiIds->isNotEmpty()
                ? LichHen::with(['benhnhan.user', 'dichvu', 'ketquakham', 'phongkham'])
                    ->whereIn('MaBacSi', $bacSiIds)
                    ->whereDate('NgayHen', \Carbon\Carbon::today())
                    ->whereIn('TrangThai', ['ChoKham', 'DangKham', 'HoanThanh'])
                    ->whereNotNull('ThoiGianCheckIn')
                    ->orderBy('MaLichHen', 'desc')
                    ->get()
                : collect();

            $thuocs = Kho::where('SoLuongTon', '>', 0)->orderBy('TenThuoc')->get();
            $selectedLichHenId = $request->query('lich_hen');

            return view('admin.ketquakham.index', compact('ketQuaKhams', 'lichHensChoKham', 'thuocs', 'selectedLichHenId'));
        }

        $ketQuaKhams = KetQuaKham::with(['lichhen.benhnhan.user', 'lichhen.bacsi.user', 'lichhen.dichvu', 'donthuoc.chitietdonthuoc.thuoc'])
            ->orderBy('MaKetQua', 'desc')
            ->get();

        return view('admin.ketquakham.index', compact('ketQuaKhams'));
    }

    public function create(Request $request)
    {
        return $this->index($request);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'MaLichHen' => 'required|exists:lichhen,MaLichHen',
            'HuyetApTamThu' => 'nullable|integer|min:40|max:300',
            'HuyetApTamTruong' => 'nullable|integer|min:20|max:200',
            'NhipTim' => 'nullable|integer|min:20|max:250',
            'NhietDo' => 'nullable|numeric|min:30|max:45',
            'CanNang' => 'nullable|numeric|min:1|max:300',
            'ChieuCao' => 'nullable|numeric|min:20|max:250',
            'SpO2' => 'nullable|integer|min:50|max:100',
            'TrieuChung' => 'nullable|string|max:1000',
            'ChanDoan' => 'required|string|max:500',
            'KetQuaKham' => 'nullable|string|max:2000',
            'HuongDieuTri' => 'nullable|string|max:1000',
            'LoiDanBacSi' => 'nullable|string|max:1000',
            'NgayTaiKham' => 'nullable|date',
            'MaThuoc' => 'nullable|array',
            'SoLuong' => 'nullable|array',
            'LieuDung' => 'nullable|array',
            'TanSuatSuDung' => 'nullable|array',
            'ThoiGianSuDung' => 'nullable|array',
            'HuongDanSuDung' => 'nullable|array',
        ]);

        $user = Auth::user();
        $bacSi = BacSi::where('MaUser', $user->MaUser)->first();

        DB::transaction(function () use ($validated, $bacSi) {
            // 1. Lưu kết quả khám lâm sàng & các chỉ số sinh hiệu
            $ketQua = KetQuaKham::updateOrCreate(
                ['MaLichHen' => $validated['MaLichHen']],
                [
                    'HuyetApTamThu' => $validated['HuyetApTamThu'] ?? null,
                    'HuyetApTamTruong' => $validated['HuyetApTamTruong'] ?? null,
                    'NhipTim' => $validated['NhipTim'] ?? null,
                    'NhietDo' => $validated['NhietDo'] ?? null,
                    'CanNang' => $validated['CanNang'] ?? null,
                    'ChieuCao' => $validated['ChieuCao'] ?? null,
                    'SpO2' => $validated['SpO2'] ?? null,
                    'TrieuChung' => $validated['TrieuChung'] ?? null,
                    'ChanDoan' => $validated['ChanDoan'],
                    'KetQuaKham' => $validated['KetQuaKham'] ?? null,
                    'HuongDieuTri' => $validated['HuongDieuTri'] ?? null,
                    'LoiDanBacSi' => $validated['LoiDanBacSi'] ?? null,
                    'NgayTaiKham' => $validated['NgayTaiKham'] ?? null,
                    'NgayKham' => now(),
                    'NgayTao' => now(),
                ]
            );

            // 2. Lưu đơn thuốc nếu bác sĩ có kê thuốc
            $maThuocs = array_filter($validated['MaThuoc'] ?? [], fn($val) => !empty($val));
            $tongTienThuoc = 0;

            if (!empty($maThuocs) && $bacSi) {
                $chiTietItems = [];

                foreach ($validated['MaThuoc'] as $idx => $maThuoc) {
                    if (empty($maThuoc)) {
                        continue;
                    }
                    $thuoc = Kho::find($maThuoc);
                    if (!$thuoc) {
                        continue;
                    }

                    $soLuong = max(1, (int) ($validated['SoLuong'][$idx] ?? 1));
                    $donGia = (float) ($thuoc->DonGia ?? 0);
                    $tongTienThuoc += ($soLuong * $donGia);

                    $chiTietItems[] = [
                        'thuoc' => $thuoc,
                        'MaThuoc' => $maThuoc,
                        'SoLuong' => $soLuong,
                        'LieuDung' => $validated['LieuDung'][$idx] ?? '1 viên/lần',
                        'TanSuatSuDung' => $validated['TanSuatSuDung'][$idx] ?? '2 lần/ngày',
                        'ThoiGianSuDung' => $validated['ThoiGianSuDung'][$idx] ?? '5 ngày',
                        'HuongDanSuDung' => $validated['HuongDanSuDung'][$idx] ?? 'Uống sau ăn',
                        'DonGia' => $donGia,
                    ];
                }

                if (!empty($chiTietItems)) {
                    $donThuoc = DonThuoc::create([
                        'MaKetQua' => $ketQua->MaKetQua,
                        'MaBacSi' => $bacSi->MaBacSi,
                        'NgayKeDon' => now(),
                        'LoiDan' => $validated['LoiDanBacSi'] ?? null,
                        'TongTien' => $tongTienThuoc,
                        'TrangThaiPhatThuoc' => 'ChuaPhat',
                    ]);

                    foreach ($chiTietItems as $item) {
                        ChiTietDonThuoc::create([
                            'MaDonThuoc' => $donThuoc->MaDonThuoc,
                            'MaThuoc' => $item['MaThuoc'],
                            'SoLuong' => $item['SoLuong'],
                            'LieuDung' => $item['LieuDung'],
                            'TanSuatSuDung' => $item['TanSuatSuDung'],
                            'ThoiGianSuDung' => $item['ThoiGianSuDung'],
                            'HuongDanSuDung' => $item['HuongDanSuDung'],
                            'DonGia' => $item['DonGia'],
                        ]);

                        if ($item['thuoc']->SoLuongTon >= $item['SoLuong']) {
                            $item['thuoc']->decrement('SoLuongTon', $item['SoLuong']);
                        }
                    }
                }
            }

            // 3. Chuyển trạng thái lịch hẹn sang Hoàn thành, cập nhật hóa đơn thanh toán và gửi thông báo
            $lichHen = LichHen::with(['benhnhan', 'dichvu'])->find($validated['MaLichHen']);
            if ($lichHen) {
                $lichHen->update([
                    'TrangThai' => 'HoanThanh',
                    'NgayCapNhat' => now(),
                ]);

                $tienDichVu = (float) ($lichHen->dichvu->GiaTien ?? 200000);
                $existingThanhToan = ThanhToan::where('MaLichHen', $lichHen->MaLichHen)->first();
                ThanhToan::updateOrCreate(
                    ['MaLichHen' => $lichHen->MaLichHen],
                    [
                        'TienDichVu' => $tienDichVu,
                        'TienThuoc' => $tongTienThuoc,
                        'SoTien' => $tienDichVu + $tongTienThuoc,
                        'PhuongThuc' => $existingThanhToan ? $existingThanhToan->PhuongThuc : 'TienMat',
                        'TrangThai' => $existingThanhToan ? $existingThanhToan->TrangThai : 'ChoThanhToan',
                        'NgayTao' => $existingThanhToan ? $existingThanhToan->NgayTao : now(),
                    ]
                );

                if ($lichHen->benhnhan && $lichHen->benhnhan->MaUser) {
                    $maPhieu = $lichHen->MaPhieuHen ?? ('#' . $lichHen->MaLichHen);
                    ThongBao::create([
                        'MaUser' => $lichHen->benhnhan->MaUser,
                        'MaLichHen' => $lichHen->MaLichHen,
                        'TieuDe' => "Đã có kết quả khám & đơn thuốc ({$maPhieu})",
                        'NoiDung' => "Bác sĩ đã hoàn tất khám lâm sàng cho phiếu hẹn {$maPhieu}. Chẩn đoán: {$validated['ChanDoan']}.",
                        'DaDoc' => false,
                        'NgayTao' => now(),
                    ]);
                }
            }
        });

        return redirect()->route('bacsi.ket-qua-kham.index')
            ->with('success', 'Đã lưu kết quả khám lâm sàng và đơn thuốc thành công!');
    }
}
