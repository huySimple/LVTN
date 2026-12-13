@extends('auth.layout')

@section('title', 'Đăng ký tài khoản')

@section('styles')
    @vite(['resources/css/auth/register.css'])
@endsection

@section('content')

<h2 class="auth-title">
    Đăng ký tài khoản bệnh nhân
</h2>

<form action="{{ route('register.post') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="HoTen">Họ và tên *</label>
        <input
            type="text"
            id="HoTen"
            name="HoTen"
            value="{{ old('HoTen') }}"
            placeholder="Nhập họ và tên đầy đủ"
            maxlength="100"
            required
        >
        @error('HoTen')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="Email">Địa chỉ Email (Gmail) *</label>
        <input
            type="email"
            id="Email"
            name="Email"
            value="{{ old('Email') }}"
            placeholder="example@gmail.com"
            maxlength="100"
            required
        >
        @error('Email')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="SoDienThoai">Số điện thoại</label>
        <input
            type="tel"
            id="SoDienThoai"
            name="SoDienThoai"
            value="{{ old('SoDienThoai') }}"
            placeholder="Nhập số điện thoại"
            maxlength="15"
        >
        @error('SoDienThoai')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="NgaySinh">Ngày sinh</label>
            <input
                type="date"
                id="NgaySinh"
                name="NgaySinh"
                value="{{ old('NgaySinh') }}"
            >
            @error('NgaySinh')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="GioiTinh">Giới tính</label>
            <select id="GioiTinh" name="GioiTinh">
                <option value="">Chọn giới tính</option>
                <option value="Nam" @selected(old('GioiTinh') == 'Nam')>Nam</option>
                <option value="Nu" @selected(old('GioiTinh') == 'Nu')>Nữ</option>
                <option value="Khac" @selected(old('GioiTinh') == 'Khac')>Khác</option>
            </select>
            @error('GioiTinh')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group">
        <label for="DiaChi">Địa chỉ</label>
        <input
            type="text"
            id="DiaChi"
            name="DiaChi"
            value="{{ old('DiaChi') }}"
            placeholder="Nhập địa chỉ cư trú"
            maxlength="255"
        >
        @error('DiaChi')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="MatKhau">Mật khẩu *</label>
        <input
            type="password"
            id="MatKhau"
            name="MatKhau"
            placeholder="Tối thiểu 8 ký tự"
            minlength="8"
            required
        >
        @error('MatKhau')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="MatKhau_confirmation">Xác nhận mật khẩu *</label>
        <input
            type="password"
            id="MatKhau_confirmation"
            name="MatKhau_confirmation"
            placeholder="Nhập lại mật khẩu"
            minlength="8"
            required
        >
    </div>

    <button type="submit" class="btn-submit">
        Đăng ký tài khoản
    </button>
</form>

<!-- ĐƯỜNG KẺ PHÂN CÁCH -->
<div class="auth-divider">
    <span>hoặc đăng ký nhanh bằng</span>
</div>

<!-- ĐĂNG KÝ BẰNG TÀI KHOẢN GOOGLE (GMAIL) DƯỚI FORM -->
<a href="{{ route('auth.google') }}" class="btn-google">
    <svg width="20" height="20" viewBox="0 0 48 48">
        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
    </svg>
    <span>Đăng ký bằng tài khoản Google</span>
</a>

<div class="auth-footer">
    Đã có tài khoản?
    <a href="{{ route('login') }}">Đăng nhập</a>
</div>

@endsection
