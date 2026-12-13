<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kho;

class KhoController extends Controller
{
    public function index()
    {
        $thuocs = Kho::orderBy('MaThuoc', 'desc')->get();
        return view('admin.kho.index', compact('thuocs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'TenThuoc' => 'required|string|max:150',
            'HoatChat' => 'nullable|string|max:150',
            'DonViTinh' => 'required|string|max:50',
            'DonGia' => 'required|numeric|min:0',
            'SoLuongTon' => 'required|integer|min:0',
            'MoTa' => 'nullable|string|max:500',
            'TrangThai' => 'required|string|max:50',
        ]);

        Kho::create($validated);

        return redirect()->route('admin.kho.index')
            ->with('success', 'Đã thêm thuốc mới vào kho thành công!');
    }

    public function update(Request $request, $id)
    {
        $thuoc = Kho::findOrFail($id);

        $validated = $request->validate([
            'TenThuoc' => 'required|string|max:150',
            'HoatChat' => 'nullable|string|max:150',
            'DonViTinh' => 'required|string|max:50',
            'DonGia' => 'required|numeric|min:0',
            'SoLuongTon' => 'required|integer|min:0',
            'MoTa' => 'nullable|string|max:500',
            'TrangThai' => 'required|string|max:50',
        ]);

        $thuoc->update($validated);

        return redirect()->route('admin.kho.index')
            ->with('success', 'Đã cập nhật thông tin thuốc thành công!');
    }

    public function destroy($id)
    {
        try {
            $thuoc = Kho::findOrFail($id);
            $thuoc->delete();
            return redirect()->route('admin.kho.index')
                ->with('success', 'Đã xóa thuốc khỏi kho thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.kho.index')
                ->with('error', 'Không thể xóa thuốc này vì đã phát sinh trong đơn thuốc.');
        }
    }
}
