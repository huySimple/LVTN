<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DonThuoc;
use App\Models\ChiTietDonThuoc;
use App\Models\KetQuaKham;
use App\Models\Kho;
use App\Models\BenhNhan;
use App\Models\BacSi;
use App\Models\ThongBao;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DonThuocController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Nếu là bệnh nhân: chỉ xem đơn thuốc của riêng mình
        if ($user && $user->VaiTro === 'benhnhan') {
            $benhNhanIds = BenhNhan::where('MaUser', $user->MaUser)->pluck('MaBenhNhan');

            $donThuocs = $benhNhanIds->isNotEmpty()
                ? DonThuoc::with(['ketquakham.lichhen.benhnhan.user', 'bacsi.user', 'chitietdonthuoc.thuoc'])
                    ->whereHas('ketquakham.lichhen', function ($query) use ($benhNhanIds) {
                        $query->whereIn('MaBenhNhan', $benhNhanIds);
                    })
                    ->orderBy('MaDonThuoc', 'desc')
                    ->get()
                : collect();

            return view('admin.donthuoc.index', compact('donThuocs'));
        }

        // Nếu là bác sĩ: hiển thị khu vực kê đơn thuốc + danh sách đơn thuốc đã kê
        if ($user && $user->VaiTro === 'bacsi') {
            $bacSiIds = BacSi::where('MaUser', $user->MaUser)->pluck('MaBacSi');

            $donThuocs = $bacSiIds->isNotEmpty()
                ? DonThuoc::with(['ketquakham.lichhen.benhnhan.user', 'bacsi.user', 'chitietdonthuoc.thuoc'])
                    ->whereIn('MaBacSi', $bacSiIds)
                    ->orderBy('MaDonThuoc', 'desc')
                    ->get()
                : collect();

            $ketQuaKhams = $bacSiIds->isNotEmpty()
                ? KetQuaKham::with(['lichhen.benhnhan.user'])
                    ->whereHas('lichhen', function ($query) use ($bacSiIds) {
                        $query->whereIn('MaBacSi', $bacSiIds);
                    })
                    ->orderBy('MaKetQua', 'desc')
                    ->get()
                : collect();

            $thuocs = Kho::where('SoLuongTon', '>', 0)->orderBy('TenThuoc')->get();
            $selectedKetQuaId = $request->query('ket_qua');

            return view('admin.donthuoc.index', compact('donThuocs', 'ketQuaKhams', 'thuocs', 'selectedKetQuaId'));
        }

        $donThuocs = DonThuoc::with(['ketquakham.lichhen.benhnhan.user', 'bacsi.user', 'chitietdonthuoc.thuoc'])
            ->orderBy('MaDonThuoc', 'desc')
            ->get();

        return view('admin.donthuoc.index', compact('donThuocs'));
    }

    public function create(Request $request)
    {
        return $this->index($request);
    }

    /**
     * Bác sĩ lưu đơn thuốc & chi tiết đơn thuốc
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'MaKetQua' => 'required|exists:ketquakham,MaKetQua',
            'LoiDan' => 'nullable|string|max:1000',
            'MaThuoc' => 'required|array|min:1',
            'MaThuoc.*' => 'required|exists:thuoc,MaThuoc',
            'SoLuong' => 'required|array|min:1',
            'SoLuong.*' => 'required|integer|min:1',
            'LieuDung' => 'nullable|array',
            'TanSuatSuDung' => 'nullable|array',
            'ThoiGianSuDung' => 'nullable|array',
            'HuongDanSuDung' => 'nullable|array',
        ]);

        $user = Auth::user();
        $bacSi = BacSi::where('MaUser', $user->MaUser)->first();

        if (!$bacSi) {
            return back()->with('error', 'Không tìm thấy hồ sơ bác sĩ hợp lệ.');
        }

        DB::transaction(function () use ($validated, $bacSi) {
            $tongTien = 0;
            $chiTietItems = [];

            foreach ($validated['MaThuoc'] as $idx => $maThuoc) {
                $thuoc = Kho::find($maThuoc);
                if (!$thuoc) {
                    continue;
                }

                $soLuong = (int) ($validated['SoLuong'][$idx] ?? 1);
                $donGia = (float) ($thuoc->DonGia ?? 0);
                $tongTien += ($soLuong * $donGia);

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

            $donThuoc = DonThuoc::create([
                'MaKetQua' => $validated['MaKetQua'],
                'MaBacSi' => $bacSi->MaBacSi,
                'NgayKeDon' => now(),
                'LoiDan' => $validated['LoiDan'] ?? null,
                'TongTien' => $tongTien,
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

            $ketQua = KetQuaKham::with('lichhen.benhnhan')->find($validated['MaKetQua']);
            if ($ketQua && $ketQua->lichhen && $ketQua->lichhen->benhnhan) {
                ThongBao::create([
                    'MaUser' => $ketQua->lichhen->benhnhan->MaUser,
                    'MaLichHen' => $ketQua->lichhen->MaLichHen,
                    'TieuDe' => 'Đơn thuốc mới #DT' . str_pad($donThuoc->MaDonThuoc, 3, '0', STR_PAD_LEFT),
                    'NoiDung' => 'Bác sĩ đã kê đơn thuốc cho ca khám của bạn. Vui lòng xem chi tiết liều dùng trong mục Đơn Thuốc Của Tôi.',
                    'DaDoc' => false,
                    'NgayTao' => now(),
                ]);
            }
        });

        return redirect()->route('bacsi.don-thuoc.index')
            ->with('success', 'Đã kê đơn thuốc cho bệnh nhân thành công!');
    }
}
