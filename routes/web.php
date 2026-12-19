<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UserController;
use App\Http\Controllers\LeTanController;
use App\Http\Controllers\BenhNhanController;
use App\Http\Controllers\BacSiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LichLamViecController;
use App\Http\Controllers\DichVuController;
use App\Http\Controllers\LichHenController;
use App\Http\Controllers\KetQuaKhamController;
use App\Http\Controllers\KhoController;
use App\Http\Controllers\DonThuocController;
use App\Http\Controllers\ChiTietDonThuocController;
use App\Http\Controllers\ThanhToanController;
use App\Http\Controllers\ThongBaoController;
use App\Http\Controllers\LichSuLichHenController;
use App\Http\Controllers\LuongController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BenhNhan\DatLichController;
use App\Http\Controllers\LeTan\TiepNhanController;
use App\Http\Controllers\PaymentQrController;
// ======================================
// PHỤC VỤ FILE CSS TỪ RESOURCES/CSS
// ======================================

Route::get('/resources/css/{path}', function (string $path) {
    $fullPath = realpath(resource_path('css/' . $path));
    $cssRoot = realpath(resource_path('css'));

    if (!$fullPath || !$cssRoot || !str_starts_with($fullPath, $cssRoot) || !str_ends_with($fullPath, '.css') || !is_file($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath, [
        'Content-Type' => 'text/css; charset=UTF-8',
    ]);
})->where('path', '.*')->name('resources.css');

// ======================================
// TRANG CHỦ
// ======================================

Route::get('/', function () {
    try {
        $dichVus = \App\Models\DichVu::where('TrangThai', 'HoatDong')->get();
        $bacSis = \App\Models\BacSi::with('user')->take(4)->get();
    } catch (\Exception $e) {
        $dichVus = collect();
        $bacSis = collect();
    }

    return view('home', compact('dichVus', 'bacSis'));
})->name('home');


// ======================================
// PAYOS WEBHOOK (TỰ ĐỘNG CẬP NHẬT TRẠNG THÁI THANH TOÁN)
// ======================================
Route::post('/api/payment/payos-webhook', [PaymentQrController::class, 'handleWebhook'])
    ->name('api.payment.payos.webhook');

// ======================================
// AUTHENTICATION
// ======================================

// Người chưa đăng nhập
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.post');

    // Đăng nhập / Đăng ký bằng tài khoản Google (Gmail)
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])
        ->name('auth.google');

    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])
        ->name('auth.google.callback');

});

// Người đã đăng nhập
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});


// ======================================
// ADMIN
// ======================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });

        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        // Quản lý tài khoản
        Route::resource('users', UserController::class);

        // Quản lý bác sĩ
        Route::resource('bac-si', BacSiController::class);

        // Quản lý lễ tân
        Route::resource('le-tan', LeTanController::class);

        // Quản lý bệnh nhân
        Route::resource('benh-nhan', BenhNhanController::class);

        // Quản lý dịch vụ
        Route::resource('dich-vu', DichVuController::class);

        // Quản lý kho / thuốc
        Route::resource('kho', KhoController::class);

        // Quản lý lương
        Route::resource('luong', LuongController::class);

        // Quản lý lịch làm việc
        Route::resource('lich-lam-viec', LichLamViecController::class);

        // Quản lý lịch hẹn
        Route::resource('lich-hen', LichHenController::class);

        // Quản lý thanh toán
        Route::resource('thanh-toan', ThanhToanController::class);
        Route::post('/thanh-toan/{id}/payos/sync', [PaymentQrController::class, 'syncStatus'])
            ->name('thanh-toan.payos.sync');

        // Quản lý thông báo
        Route::resource('thong-bao', ThongBaoController::class);

    });
    // ======================================
// BAC SI
// ======================================

Route::middleware(['auth', 'role:bacsi'])
    ->prefix('bac-si')
    ->name('bacsi.')
    ->group(function () {

        Route::get('/', function () {
            return redirect()->route('bacsi.dashboard');
        });

        Route::get('/dashboard', [BacSiController::class, 'index'])
            ->name('dashboard');

        // Hồ sơ cá nhân bác sĩ
        Route::get('/thong-tin', [BacSiController::class, 'show'])
            ->name('thong-tin');

        Route::put('/thong-tin', [BacSiController::class, 'update'])
            ->name('thong-tin.update');

        // Lịch làm việc
        Route::get('/lich-lam-viec', [LichLamViecController::class, 'index'])
            ->name('lich-lam-viec.index');

        // Lịch hẹn
        Route::get('/lich-hen', [LichHenController::class, 'index'])
            ->name('lich-hen.index');

        Route::get('/lich-hen/tat-ca', [LichHenController::class, 'allForDoctor'])
            ->name('lich-hen.all');

        Route::get('/lich-hen/{id}', [LichHenController::class, 'show'])
            ->name('lich-hen.show');

        // Kết quả khám
        Route::resource('ket-qua-kham', KetQuaKhamController::class);

        // Đơn thuốc
        Route::resource('don-thuoc', DonThuocController::class);

        // Chi tiết đơn thuốc
        Route::resource('chi-tiet-don-thuoc', ChiTietDonThuocController::class);

        // Thông báo
        Route::get('/thong-bao', [ThongBaoController::class, 'index'])
            ->name('thong-bao.index');

    });
    // ======================================
// LE TAN
// ======================================

Route::middleware(['auth', 'role:letan'])
    ->prefix('le-tan')
    ->name('letan.')
    ->group(function () {

        Route::get('/', function () {
            return redirect()->route('letan.dashboard');
        });

        Route::get('/dashboard', [LeTanController::class, 'index'])
            ->name('dashboard');

        // Tiếp nhận & Điều phối bệnh nhân
        Route::get('/tiep-nhan', [TiepNhanController::class, 'index'])
            ->name('tiep-nhan');

        Route::get('/tiep-nhan/danh-sach', [TiepNhanController::class, 'getList'])
            ->name('tiep-nhan.list');

        Route::post('/tiep-nhan/{id}/checkin', [TiepNhanController::class, 'checkin'])
            ->name('tiep-nhan.checkin');

        Route::post('/tiep-nhan/{id}/vao-phong', [TiepNhanController::class, 'vaoPhong'])
            ->name('tiep-nhan.vao-phong');

        Route::post('/tiep-nhan/vang-lai', [TiepNhanController::class, 'storeVangLai'])
            ->name('tiep-nhan.vang-lai');

        Route::get('/tiep-nhan/tra-cuu-ma', [TiepNhanController::class, 'lookupByCode'])
            ->name('tiep-nhan.lookup');

        // Hồ sơ cá nhân lễ tân
        Route::get('/thong-tin', [LeTanController::class, 'show'])
            ->name('thong-tin');

        Route::put('/thong-tin', [LeTanController::class, 'update'])
            ->name('thong-tin.update');

        // Quản lý bệnh nhân
        Route::resource('benh-nhan', BenhNhanController::class);

        // Quản lý lịch hẹn
        Route::resource('lich-hen', LichHenController::class);

        // Thanh toán
        Route::resource('thanh-toan', ThanhToanController::class);
        Route::post('/thanh-toan/{id}/payos/sync', [PaymentQrController::class, 'syncStatus'])
            ->name('thanh-toan.payos.sync');

        // Lịch sử lịch hẹn
        Route::resource('lich-su-lich-hen', LichSuLichHenController::class);

        // Thông báo
        Route::get('/thong-bao', [ThongBaoController::class, 'index'])
            ->name('thong-bao.index');

    });
    // ======================================
// BENH NHAN
// ======================================

Route::middleware(['auth', 'role:benhnhan'])
    ->prefix('benh-nhan')
    ->name('benhnhan.')
    ->group(function () {

        Route::get('/', function () {
            return redirect()->route('benhnhan.dashboard');
        });

        Route::get('/dashboard', [BenhNhanController::class, 'index'])
            ->name('dashboard');

        // Thông tin cá nhân
        Route::get('/thong-tin', [BenhNhanController::class, 'show'])
            ->name('thong-tin');

        Route::put('/thong-tin', [BenhNhanController::class, 'update'])
            ->name('thong-tin.update');

        // Đặt lịch khám trực tuyến
        Route::get('/dat-lich', [DatLichController::class, 'index'])
            ->name('dat-lich');

        Route::get('/dat-lich/khung-gio', [DatLichController::class, 'getAvailableSlots'])
            ->name('dat-lich.slots');

        Route::post('/dat-lich', [DatLichController::class, 'store'])
            ->name('dat-lich.store');

        // Lịch hẹn của bệnh nhân
        Route::get('/lich-hen', [LichHenController::class, 'index'])
            ->name('lich-hen.index');

        Route::get('/lich-hen/{id}', [LichHenController::class, 'show'])
            ->name('lich-hen.show');

        Route::put('/lich-hen/{id}/huy', [LichHenController::class, 'destroy'])
            ->name('lich-hen.huy');

        // Kết quả khám
        Route::get('/ket-qua-kham', [KetQuaKhamController::class, 'index'])
            ->name('ket-qua-kham.index');

        // Đơn thuốc
        Route::get('/don-thuoc', [DonThuocController::class, 'index'])
            ->name('don-thuoc.index');

        // Thanh toán
        Route::get('/thanh-toan', [ThanhToanController::class, 'index'])
            ->name('thanh-toan.index');

        Route::post('/thanh-toan/{id}/bien-lai', [ThanhToanController::class, 'uploadReceipt'])
            ->name('thanh-toan.upload-receipt');

        // Thanh toán tự động PayOS
        Route::get('/thanh-toan/{id}/payos', [PaymentQrController::class, 'createPayOsLink'])
            ->name('thanh-toan.payos.checkout');

        Route::get('/thanh-toan/{id}/payos/return', [PaymentQrController::class, 'handleReturn'])
            ->name('thanh-toan.payos.return');

        Route::get('/thanh-toan/{id}/payos/cancel', [PaymentQrController::class, 'handleCancel'])
            ->name('thanh-toan.payos.cancel');

        Route::post('/thanh-toan/{id}/payos/sync', [PaymentQrController::class, 'syncStatus'])
            ->name('thanh-toan.payos.sync');

        // Lịch sử khám
        Route::get('/lich-su', [LichSuLichHenController::class, 'index'])
            ->name('lich-su.index');

        // Thông báo
        Route::get('/thong-bao', [ThongBaoController::class, 'index'])
            ->name('thong-bao.index');

        Route::put('/thong-bao/doc-tat-ca', [ThongBaoController::class, 'markAllAsRead'])
            ->name('thong-bao.read-all');

        Route::put('/thong-bao/{id}/da-doc', [ThongBaoController::class, 'markAsRead'])
            ->name('thong-bao.read');

    });