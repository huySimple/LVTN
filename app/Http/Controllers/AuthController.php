<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Models\BenhNhan;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    // HIỂN THỊ TRANG ĐĂNG NHẬP
    public function showLogin()
    {
        return view('auth.login');
    }

    // XỬ LÝ ĐĂNG NHẬP
    public function login(Request $request)
    {
        $request->validate([
            'Email' => 'required|email',
            'MatKhau' => 'required|string',
        ]);

        $credentials = [
            'Email' => $request->Email,
            'password' => $request->MatKhau,
        ];

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'Email' => 'Email hoặc mật khẩu không chính xác.',
                ])
                ->onlyInput('Email');
        }

        $user = Auth::user();

        // Kiểm tra trạng thái tài khoản
        if ($user->TrangThai !== 'HoatDong') {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'Email' => 'Tài khoản hiện đã bị khóa.',
                ])
                ->onlyInput('Email');
        }

        // Tạo lại session
        $request->session()->regenerate();

        return $this->redirectByRole($user);
    }

    // HIỂN THỊ TRANG ĐĂNG KÝ
    public function showRegister()
    {
        return view('auth.register');
    }

    // XỬ LÝ ĐĂNG KÝ BỆNH NHÂN
    
public function register(Request $request)
{
    $validated = $request->validate([
        'HoTen' => 'required|string|max:100',
        'Email' => 'required|email|max:100|unique:users,Email',
        'SoDienThoai' => 'nullable|string|max:15',
        'NgaySinh' => 'nullable|date',
        'GioiTinh' => 'nullable|string|max:10',
        'DiaChi' => 'nullable|string|max:255',
        'MatKhau' => 'required|string|min:8|confirmed',
    ]);

    // Tạo tài khoản và hồ sơ bệnh nhân trong cùng transaction
    $user = DB::transaction(function () use ($validated) {

        $user = User::create([
            'HoTen' => $validated['HoTen'],
            'Email' => $validated['Email'],
            'SoDienThoai' => $validated['SoDienThoai'] ?? null,
            'NgaySinh' => $validated['NgaySinh'] ?? null,
            'GioiTinh' => $validated['GioiTinh'] ?? null,
            'DiaChi' => $validated['DiaChi'] ?? null,
            'MatKhau' => Hash::make($validated['MatKhau']),
            'VaiTro' => 'benhnhan',
            'TrangThai' => 'HoatDong',
        ]);

        BenhNhan::create([
            'MaUser' => $user->MaUser,
        ]);

        return $user;
    });

    Auth::login($user);

    $request->session()->regenerate();

    return redirect()->route('home')
        ->with('success', 'Đăng ký tài khoản thành công!');


    }

    // ĐĂNG XUẤT
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Đăng xuất thành công!');
    }

    // CHUYỂN HƯỚNG ĐẾN GOOGLE XÁC THỰC
    public function redirectToGoogle()
    {
        // Kiểm tra xem cấu hình Google Client ID đã được thiết lập chưa
        if (empty(config('services.google.client_id')) || empty(config('services.google.client_secret'))) {
            return redirect()->route('login')->withErrors([
                'Email' => 'Tính năng đăng nhập Google chưa được cấu hình GOOGLE_CLIENT_ID và GOOGLE_CLIENT_SECRET trong tệp .env.'
            ]);
        }

        try {
            return Socialite::driver('google')->redirect();
        } catch (\Exception $e) {
            Log::error('Lỗi chuyển hướng Google: ' . $e->getMessage());
            return redirect()->route('login')->withErrors([
                'Email' => 'Không thể kết nối đến máy chủ xác thực Google. Vui lòng thử lại sau.'
            ]);
        }
    }

    // TIẾP NHẬN PHẢN HỒI TỪ GOOGLE
    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            Log::error('Lỗi xác thực Google callback: ' . $e->getMessage());
            return redirect()->route('login')->withErrors([
                'Email' => 'Xác thực tài khoản Google không thành công hoặc bị hủy bỏ.'
            ]);
        }

        $email = $googleUser->getEmail();

        if (empty($email)) {
            return redirect()->route('login')->withErrors([
                'Email' => 'Không tìm thấy địa chỉ email từ tài khoản Google của bạn.'
            ]);
        }

        // Tìm người dùng theo Email
        $user = User::where('Email', $email)->first();

        if ($user) {
            // Kiểm tra trạng thái tài khoản
            if ($user->TrangThai !== 'HoatDong') {
                return redirect()->route('login')->withErrors([
                    'Email' => 'Tài khoản của bạn hiện đã bị khóa.'
                ]);
            }
        } else {
            // Đăng ký mới tài khoản Bệnh nhân từ tài khoản Google
            $user = DB::transaction(function () use ($googleUser, $email) {
                $newUser = User::create([
                    'HoTen' => $googleUser->getName() ?: 'Bệnh nhân',
                    'Email' => $email,
                    'MatKhau' => \Illuminate\Support\Facades\Hash::make(Str::random(32)),
                    'VaiTro' => 'benhnhan',
                    'TrangThai' => 'HoatDong',
                    'NgayTao' => now(),
                ]);

                BenhNhan::create([
                    'MaUser' => $newUser->MaUser,
                    'MaBenhNhanCode' => 'BN' . str_pad($newUser->MaUser, 4, '0', STR_PAD_LEFT),
                    'NgayTao' => now(),
                ]);

                return $newUser;
            });
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($user)
            ->with('success', 'Đăng nhập thành công bằng tài khoản Google!');
    }

    // CHUYỂN HƯỚNG THEO VAI TRÒ
    private function redirectByRole($user)
    {
        $role = is_object($user) ? $user->VaiTro : $user;

        switch ($role) {
            case 'admin':
                return redirect()->route('admin.dashboard');

            case 'bacsi':
                return redirect()->route('bacsi.dashboard');

            case 'letan':
                return redirect()->route('letan.dashboard');

            case 'benhnhan':
                return redirect()->route('home');

            default:
                Auth::logout();

                return redirect()->route('login')
                    ->withErrors([
                        'Email' => 'Tài khoản chưa được phân quyền hợp lệ.'
                    ]);
        }
    }
}
