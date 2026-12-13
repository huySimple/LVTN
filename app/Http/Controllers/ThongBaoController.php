<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ThongBao;
use App\Models\BenhNhan;
use App\Models\BacSi;
use Illuminate\Support\Facades\Auth;

class ThongBaoController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Nếu là Bệnh nhân: xem thông báo của tài khoản mình hoặc thuộc lịch hẹn của mình
        if ($user && $user->VaiTro === 'benhnhan') {
            $benhNhanIds = BenhNhan::where('MaUser', $user->MaUser)->pluck('MaBenhNhan');

            $thongBaos = ThongBao::with(['user', 'lichhen'])
                ->where(function ($query) use ($user, $benhNhanIds) {
                    $query->where('MaUser', $user->MaUser);
                    if ($benhNhanIds->isNotEmpty()) {
                        $query->orWhereHas('lichhen', function ($q) use ($benhNhanIds) {
                            $q->whereIn('MaBenhNhan', $benhNhanIds);
                        });
                    }
                })
                ->orderBy('MaThongBao', 'desc')
                ->get();

            return view('admin.thongbao.index', compact('thongBaos'));
        }

        // Nếu là Bác sĩ: xem thông báo của mình hoặc thuộc lịch khám mình phụ trách
        if ($user && $user->VaiTro === 'bacsi') {
            $bacSiIds = BacSi::where('MaUser', $user->MaUser)->pluck('MaBacSi');

            $thongBaos = ThongBao::with(['user', 'lichhen'])
                ->where(function ($query) use ($user, $bacSiIds) {
                    $query->where('MaUser', $user->MaUser);
                    if ($bacSiIds->isNotEmpty()) {
                        $query->orWhereHas('lichhen', function ($q) use ($bacSiIds) {
                            $q->whereIn('MaBacSi', $bacSiIds);
                        });
                    }
                })
                ->orderBy('MaThongBao', 'desc')
                ->get();

            return view('admin.thongbao.index', compact('thongBaos'));
        }

        // Nếu là Admin hoặc Lễ tân: xem toàn bộ danh sách thông báo hệ thống & lịch hẹn
        $thongBaos = ThongBao::with(['user', 'lichhen'])
            ->orderBy('MaThongBao', 'desc')
            ->get();

        return view('admin.thongbao.index', compact('thongBaos'));
    }

    /**
     * Chỉ Bệnh nhân mới được xác nhận đã đọc thông báo của chính mình
     */
    public function markAsRead(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user || $user->VaiTro !== 'benhnhan') {
            abort(403, 'Chỉ bệnh nhân mới được quyền xác nhận đã đọc thông báo của mình.');
        }

        $benhNhanIds = BenhNhan::where('MaUser', $user->MaUser)->pluck('MaBenhNhan');

        $thongBao = ThongBao::where('MaThongBao', $id)
            ->where(function ($query) use ($user, $benhNhanIds) {
                $query->where('MaUser', $user->MaUser);
                if ($benhNhanIds->isNotEmpty()) {
                    $query->orWhereHas('lichhen', function ($q) use ($benhNhanIds) {
                        $q->whereIn('MaBenhNhan', $benhNhanIds);
                    });
                }
            })
            ->firstOrFail();

        $thongBao->update([
            'DaDoc' => true,
        ]);

        return back()->with('success', 'Đã xác nhận đã đọc thông báo!');
    }

    /**
     * Chỉ Bệnh nhân mới được đánh dấu tất cả thông báo của mình là đã đọc
     */
    public function markAllAsRead(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->VaiTro !== 'benhnhan') {
            abort(403, 'Chỉ bệnh nhân mới được quyền xác nhận đã đọc thông báo của mình.');
        }

        $benhNhanIds = BenhNhan::where('MaUser', $user->MaUser)->pluck('MaBenhNhan');

        ThongBao::where(function ($query) use ($user, $benhNhanIds) {
            $query->where('MaUser', $user->MaUser);
            if ($benhNhanIds->isNotEmpty()) {
                $query->orWhereHas('lichhen', function ($q) use ($benhNhanIds) {
                    $q->whereIn('MaBenhNhan', $benhNhanIds);
                });
            }
        })->update(['DaDoc' => true]);

        return back()->with('success', 'Đã xác nhận đọc tất cả thông báo!');
    }
}
