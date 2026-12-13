<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DichVu;

class DichVuController extends Controller
{
    public function index()
    {
        $dichVus = DichVu::orderBy('MaDichVu', 'desc')->get();
        return view('admin.dichvu.index', compact('dichVus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'TenDichVu' => 'required|string|max:150',
            'MoTa' => 'nullable|string|max:500',
            'GiaTien' => 'required|numeric|min:0',
            'ThoiLuong' => 'required|integer|min:5',
            'TrangThai' => 'required|string|max:50',
        ]);

        DichVu::create($validated);

        return redirect()->route('admin.dich-vu.index')
            ->with('success', 'Đã thêm dịch vụ khám mới thành công!');
    }

    public function update(Request $request, $id)
    {
        $dichVu = DichVu::findOrFail($id);

        $validated = $request->validate([
            'TenDichVu' => 'required|string|max:150',
            'MoTa' => 'nullable|string|max:500',
            'GiaTien' => 'required|numeric|min:0',
            'ThoiLuong' => 'required|integer|min:5',
            'TrangThai' => 'required|string|max:50',
        ]);

        $dichVu->update($validated);

        return redirect()->route('admin.dich-vu.index')
            ->with('success', 'Đã cập nhật dịch vụ khám thành công!');
    }

    public function destroy($id)
    {
        try {
            $dichVu = DichVu::findOrFail($id);
            $dichVu->delete();
            return redirect()->route('admin.dich-vu.index')
                ->with('success', 'Đã xóa dịch vụ khám thành công!');
        } catch (\Exception $e) {
            return redirect()->route('admin.dich-vu.index')
                ->with('error', 'Không thể xóa dịch vụ này vì đã có lịch hẹn đăng ký.');
        }
    }
}
