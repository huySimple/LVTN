<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Luong;
use App\Models\User;

class LuongController extends Controller
{
    public function index()
    {
        $luongs = Luong::with('user')
            ->orderBy('MaLuong', 'desc')
            ->get();

        $nhanSus = User::whereIn('VaiTro', ['bacsi', 'letan', 'admin'])
            ->orderBy('HoTen')
            ->get();

        return view('admin.luong.index', compact('luongs', 'nhanSus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'MaUser' => 'required|exists:users,MaUser',
            'Thang' => 'required|integer|min:1|max:12',
            'Nam' => 'required|integer|min:2020|max:2100',
            'LuongCoBan' => 'required|numeric|min:0',
            'PhuCap' => 'nullable|numeric|min:0',
            'Thuong' => 'nullable|numeric|min:0',
            'KhauTru' => 'nullable|numeric|min:0',
            'TrangThai' => 'required|string|max:50',
            'GhiChu' => 'nullable|string|max:500',
        ]);

        $phuCap = (float) ($validated['PhuCap'] ?? 0);
        $thuong = (float) ($validated['Thuong'] ?? 0);
        $khauTru = (float) ($validated['KhauTru'] ?? 0);
        $tongLuong = (float) $validated['LuongCoBan'] + $phuCap + $thuong - $khauTru;

        Luong::create([
            'MaUser' => $validated['MaUser'],
            'Thang' => $validated['Thang'],
            'Nam' => $validated['Nam'],
            'LuongCoBan' => $validated['LuongCoBan'],
            'PhuCap' => $phuCap,
            'Thuong' => $thuong,
            'KhauTru' => $khauTru,
            'TongLuong' => max(0, $tongLuong),
            'NgayThanhToan' => $validated['TrangThai'] === 'DaThanhToan' ? now() : null,
            'TrangThai' => $validated['TrangThai'],
            'GhiChu' => $validated['GhiChu'] ?? null,
        ]);

        return redirect()->route('admin.luong.index')
            ->with('success', 'Đã thêm bảng lương nhân sự thành công!');
    }

    public function update(Request $request, $id)
    {
        $luong = Luong::findOrFail($id);

        $validated = $request->validate([
            'MaUser' => 'required|exists:users,MaUser',
            'Thang' => 'required|integer|min:1|max:12',
            'Nam' => 'required|integer|min:2020|max:2100',
            'LuongCoBan' => 'required|numeric|min:0',
            'PhuCap' => 'nullable|numeric|min:0',
            'Thuong' => 'nullable|numeric|min:0',
            'KhauTru' => 'nullable|numeric|min:0',
            'TrangThai' => 'required|string|max:50',
            'GhiChu' => 'nullable|string|max:500',
        ]);

        $phuCap = (float) ($validated['PhuCap'] ?? 0);
        $thuong = (float) ($validated['Thuong'] ?? 0);
        $khauTru = (float) ($validated['KhauTru'] ?? 0);
        $tongLuong = (float) $validated['LuongCoBan'] + $phuCap + $thuong - $khauTru;

        $luong->update([
            'MaUser' => $validated['MaUser'],
            'Thang' => $validated['Thang'],
            'Nam' => $validated['Nam'],
            'LuongCoBan' => $validated['LuongCoBan'],
            'PhuCap' => $phuCap,
            'Thuong' => $thuong,
            'KhauTru' => $khauTru,
            'TongLuong' => max(0, $tongLuong),
            'NgayThanhToan' => $validated['TrangThai'] === 'DaThanhToan' ? ($luong->NgayThanhToan ?? now()) : null,
            'TrangThai' => $validated['TrangThai'],
            'GhiChu' => $validated['GhiChu'] ?? null,
        ]);

        return redirect()->route('admin.luong.index')
            ->with('success', 'Đã cập nhật bảng lương nhân sự thành công!');
    }

    public function destroy($id)
    {
        $luong = Luong::findOrFail($id);
        $luong->delete();

        return redirect()->route('admin.luong.index')
            ->with('success', 'Đã xóa bảng lương thành công!');
    }
}
