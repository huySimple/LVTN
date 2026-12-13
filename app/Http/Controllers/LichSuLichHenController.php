<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LichSuLichHen;
use App\Models\BenhNhan;
use Illuminate\Support\Facades\Auth;

class LichSuLichHenController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Nếu là bệnh nhân: chỉ xem lịch sử lịch hẹn của riêng mình
        if ($user && $user->VaiTro === 'benhnhan') {
            $benhNhanIds = BenhNhan::where('MaUser', $user->MaUser)->pluck('MaBenhNhan');

            $lichSuLichHens = $benhNhanIds->isNotEmpty()
                ? LichSuLichHen::with(['lichhen.benhnhan.user', 'user'])
                    ->whereHas('lichhen', function ($query) use ($benhNhanIds) {
                        $query->whereIn('MaBenhNhan', $benhNhanIds);
                    })
                    ->orderBy('MaLichSu', 'desc')
                    ->get()
                : collect();

            return view('admin.lichsulichhen.index', compact('lichSuLichHens'));
        }

        $lichSuLichHens = LichSuLichHen::with(['lichhen.benhnhan.user', 'user'])
            ->orderBy('MaLichSu', 'desc')
            ->get();

        return view('admin.lichsulichhen.index', compact('lichSuLichHens'));
    }
}
