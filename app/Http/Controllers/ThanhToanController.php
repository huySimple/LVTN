<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ThanhToan;
use App\Models\BenhNhan;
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

    public function update(Request $request, $id)
    {
        $thanhToan = ThanhToan::findOrFail($id);

        $thanhToan->update([
            'MaNguoiThu' => Auth::id(),
            'PhuongThuc' => $request->input('PhuongThuc', $thanhToan->PhuongThuc ?: 'TienMat'),
            'TrangThai' => 'DaThanhToan',
            'NgayThanhToan' => now(),
        ]);

        return back()->with('success', 'Đã xác nhận thu viện phí thành công!');
    }
}
