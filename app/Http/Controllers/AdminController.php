<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\BenhNhan;
use App\Models\BacSi;
use App\Models\LeTan;
use App\Models\LichHen;
use App\Models\DichVu;
use App\Models\Kho;
use App\Models\ThanhToan;
use App\Models\Luong;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    /**
     * Hiển thị trang Dashboard dành cho Quản trị viên (Admin)
     */
    public function index()
    {
        try {
            // Thống kê nhân sự và bệnh nhân
            $tongBenhNhan = BenhNhan::count();
            $tongBacSi = BacSi::count();
            $tongLeTan = LeTan::count();
            $tongUser = User::count();

            // Thống kê lịch hẹn
            $tongLichHen = LichHen::count();
            $lichHenChoXacNhan = LichHen::where('TrangThai', 'ChoXacNhan')->count();
            $lichHenDaXacNhan = LichHen::where('TrangThai', 'DaXacNhan')->count();
            $lichHenHoanThanh = LichHen::where('TrangThai', 'HoanThanh')->count();
            $lichHenDaHuy = LichHen::where('TrangThai', 'DaHuy')->count();

            // Thống kê tài chính
            $tongDoanhThu = ThanhToan::where('TrangThai', 'DaThanhToan')->sum('SoTien') ?? 0;
            $doanhThuThangNay = ThanhToan::where('TrangThai', 'DaThanhToan')
                ->whereMonth('NgayThanhToan', Carbon::now()->month)
                ->whereYear('NgayThanhToan', Carbon::now()->year)
                ->sum('SoTien') ?? 0;

            // Thống kê dịch vụ & thuốc
            $tongDichVu = DichVu::count();
            $tongThuoc = Kho::count();
            $thuocSapHet = Kho::where('SoLuongTon', '<=', 100)->count();

            // Danh sách lịch hẹn
            $lichHenMoiNhat = LichHen::with(['benhnhan.user', 'bacsi.user', 'dichvu'])
                ->orderBy('MaLichHen', 'desc')
                ->take(6)
                ->get();

            // Danh sách bác sĩ hoạt động
            $danhSachBacSi = BacSi::with('user')
                ->orderBy('MaBacSi', 'desc')
                ->take(5)
                ->get();

            // Giao dịch thanh toán
            $thanhToanMoiNhat = ThanhToan::with(['lichhen.benhnhan.user'])
                ->orderBy('MaThanhToan', 'desc')
                ->take(5)
                ->get();

            // Dịch vụ khám
            $danhSachDichVu = DichVu::orderBy('MaDichVu', 'desc')
                ->take(5)
                ->get();

        } catch (\Exception $e) {
            Log::error('Lỗi khi tải dữ liệu Admin Dashboard: ' . $e->getMessage());

            // Dữ liệu mặc định khi cơ sở dữ liệu chưa sẵn sàng
            $tongBenhNhan = 0;
            $tongBacSi = 0;
            $tongLeTan = 0;
            $tongUser = 0;
            $tongLichHen = 0;
            $lichHenChoXacNhan = 0;
            $lichHenDaXacNhan = 0;
            $lichHenHoanThanh = 0;
            $lichHenDaHuy = 0;
            $tongDoanhThu = 0;
            $doanhThuThangNay = 0;
            $tongDichVu = 0;
            $tongThuoc = 0;
            $thuocSapHet = 0;
            $lichHenMoiNhat = collect();
            $danhSachBacSi = collect();
            $thanhToanMoiNhat = collect();
            $danhSachDichVu = collect();
        }

        return view('admin.dashboard', compact(
            'tongBenhNhan',
            'tongBacSi',
            'tongLeTan',
            'tongUser',
            'tongLichHen',
            'lichHenChoXacNhan',
            'lichHenDaXacNhan',
            'lichHenHoanThanh',
            'lichHenDaHuy',
            'tongDoanhThu',
            'doanhThuThangNay',
            'tongDichVu',
            'tongThuoc',
            'thuocSapHet',
            'lichHenMoiNhat',
            'danhSachBacSi',
            'thanhToanMoiNhat',
            'danhSachDichVu'
        ));
    }
}
