@extends('auth.layout')

@section('title', 'Đăng nhập')

@section('styles')
    @vite(['resources/css/auth/login.css'])
@endsection

@section('content')

<h2 class="auth-title">
    Đăng nhập tài khoản
</h2>

<form action="{{ route('login.post') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="Email">Địa chỉ Email</label>
        <input
            type="email"
            id="Email"
            name="Email"
            value="{{ old('Email') }}"
            placeholder="Nhập email của bạn"
            required
            autofocus
        >
        @error('Email')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="MatKhau">Mật khẩu</label>
        <input
            type="password"
            id="MatKhau"
            name="MatKhau"
            placeholder="Nhập mật khẩu"
            required
        >
        @error('MatKhau')
            <div class="field-error">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn-submit">
        Đăng nhập
    </button>
</form>

<!-- ĐƯỜNG KẺ PHÂN CÁCH -->
<div class="auth-divider">
    <span>hoặc đăng nhập bằng</span>
</div>

<!-- ĐĂNG NHẬP BẰNG TÀI KHOẢN GOOGLE (GMAIL) DƯỚI FORM -->
<a href="{{ route('auth.google') }}" class="btn-google">
    <svg width="20" height="20" viewBox="0 0 48 48">
        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
    </svg>
    <span>Đăng nhập bằng tài khoản Google</span>
</a>

<div class="auth-footer">
    Chưa có tài khoản?
    <a href="{{ route('register') }}">Đăng ký ngay</a>
</div>

@endsection
