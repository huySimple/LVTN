<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Cổng Bệnh Nhân') - Phòng khám TH</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/benhnhan/layout.css'])
    @yield('styles')
</head>
<body>

    <aside class="sidebar">
        <a href="{{ route('benhnhan.dashboard') }}" class="sidebar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Phòng khám TH" style="width: 36px; height: 36px; object-fit: contain; flex-shrink: 0;">
            <div class="brand-text">
                <h1>CỔNG BỆNH NHÂN</h1>
                <span>Phòng khám TH</span>
            </div>
        </a>

        <ul class="sidebar-menu">
            <li class="menu-heading">DỊCH VỤ & HỒ SƠ KHÁM BỆNH</li>
            <li class="menu-item">
                <a href="{{ route('benhnhan.thong-tin') }}" class="menu-link {{ request()->routeIs('benhnhan.dashboard', 'benhnhan.thong-tin*') ? 'active' : '' }}">
                    <span>Hồ Sơ Của Tôi</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('benhnhan.lich-hen.index') }}" class="menu-link {{ request()->routeIs('benhnhan.lich-hen*') ? 'active' : '' }}">
                    <span>Lịch Hẹn Khám</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('benhnhan.ket-qua-kham.index') }}" class="menu-link {{ request()->routeIs('benhnhan.ket-qua-kham*') ? 'active' : '' }}">
                    <span>Kết Quả Khám Bệnh</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('benhnhan.don-thuoc.index') }}" class="menu-link {{ request()->routeIs('benhnhan.don-thuoc*') ? 'active' : '' }}">
                    <span>Đơn Thuốc Của Tôi</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('benhnhan.thanh-toan.index') }}" class="menu-link {{ request()->routeIs('benhnhan.thanh-toan*') ? 'active' : '' }}">
                    <span>Lịch Sử Thanh Toán</span>
                </a>
            </li>
             <li class="menu-item">
                <a href="{{ route('benhnhan.thong-bao.index') }}" class="menu-link {{ request()->routeIs('benhnhan.thong-bao*') ? 'active' : '' }}">
                    <span>Thông Báo</span>
                </a>
            </li> 
        </ul>

        <div class="sidebar-footer">
            <div class="patient-card-info">
                <div class="patient-avatar">
                    {{ strtoupper(substr(Auth::user()->HoTen ?? 'BN', 0, 1)) }}
                </div>
                <div class="patient-names">
                    <h4>{{ Auth::user()->HoTen ?? 'Bệnh nhân' }}</h4>
                    <p>Bệnh nhân</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-sidebar-logout">
                    Đăng xuất
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <h2 class="topbar-title">@yield('title', 'Khu Vực Bệnh Nhân')</h2>
            <div class="topbar-right">
                <a href="{{ route('home') }}" class="btn-home">Xem Trang Chủ</a>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn-sidebar-logout" style="padding: 6px 14px;">Đăng xuất</button>
                </form>
            </div>
        </header>

        <main class="content-body">
            @yield('content')
        </main>
    </div>

    @include('partials.toast')

</body>
</html>
