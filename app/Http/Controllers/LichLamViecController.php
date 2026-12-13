<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LichLamViec;
use App\Models\BacSi;
use App\Models\PhongKham;
use Illuminate\Support\Facades\Auth;

class LichLamViecController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user && $user->VaiTro === 'bacsi') {
            $bacSiIds = BacSi::where('MaUser', $user->MaUser)->pluck('MaBacSi');

            $lichLamViecs = $bacSiIds->isNotEmpty()
                ? LichLamViec::with(['bacsi.user', 'phongkham'])
                    ->whereIn('MaBacSi', $bacSiIds)
                    ->orderBy('MaLichLamViec', 'desc')
                    ->get()
                : collect();

            return view('admin.lichlamviec.index', compact('lichLamViecs'));
        }

        $lichLamViecs = LichLamViec::with(['bacsi.user', 'phongkham'])
            ->orderBy('MaLichLamViec', 'desc')
            ->get();

        $bacSis = BacSi::with('user')->get();
        $phongKhams = PhongKham::orderBy('MaPhong')->get();

        return view('admin.lichlamviec.index', compact('lichLamViecs', 'bacSis', 'phongKhams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'MaBacSi' => 'required|exists:bacsi,MaBacSi',
            'MaPhong' => 'nullable|exists:phongkham,MaPhong',
            'NgayLamViec' => 'required|date',
            'CaLamViec' => 'required|string|max:50',
            'GioBatDau' => 'required',
            'GioKetThuc' => 'required',
            'SoLuongToiDa' => 'required|integer|min:1',
            'TrangThai' => 'required|string|max:50',
        ]);

        LichLamViec::create([
            'MaBacSi' => $validated['MaBacSi'],
            'MaPhong' => $validated['MaPhong'] ?: null,
            'NgayLamViec' => $validated['NgayLamViec'],
            'CaLamViec' => $validated['CaLamViec'],
            'GioBatDau' => $validated['GioBatDau'],
            'GioKetThuc' => $validated['GioKetThuc'],
            'SoLuongToiDa' => $validated['SoLuongToiDa'],
            'SoLuongDaDat' => 0,
            'TrangThai' => $validated['TrangThai'],
            'NgayTao' => now(),
        ]);

        return redirect()->route('admin.lich-lam-viec.index')
            ->with('success', 'Đã thêm lịch làm việc bác sĩ thành công!');
    }

    public function update(Request $request, $id)
    {
        $lich = LichLamViec::findOrFail($id);

        $validated = $request->validate([
            'MaBacSi' => 'required|exists:bacsi,MaBacSi',
            'MaPhong' => 'nullable|exists:phongkham,MaPhong',
            'NgayLamViec' => 'required|date',
            'CaLamViec' => 'required|string|max:50',
            'GioBatDau' => 'required',
            'GioKetThuc' => 'required',
            'SoLuongToiDa' => 'required|integer|min:1',
            'TrangThai' => 'required|string|max:50',
        ]);

        $lich->update([
            'MaBacSi' => $validated['MaBacSi'],
            'MaPhong' => $validated['MaPhong'] ?: null,
            'NgayLamViec' => $validated['NgayLamViec'],
            'CaLamViec' => $validated['CaLamViec'],
            'GioBatDau' => $validated['GioBatDau'],
            'GioKetThuc' => $validated['GioKetThuc'],
            'SoLuongToiDa' => $validated['SoLuongToiDa'],
            'TrangThai' => $validated['TrangThai'],
        ]);

        return redirect()->route('admin.lich-lam-viec.index')
            ->with('success', 'Đã cập nhật lịch làm việc thành công!');
    }

    public function destroy($id)
    {
        try {
            $lich = LichLamViec::findOrFail($id);
            $lich->delete();
            return redirect()->route('admin.lich-lam-viec.index')
                ->with('success', 'Đã xóa ca làm việc thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.lich-lam-viec.index')
                ->with('error', 'Không thể xóa ca trực đã có lịch hẹn bệnh nhân.');
        }
    }
}
