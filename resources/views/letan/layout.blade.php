<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lễ Tân') - Phòng khám TH</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/letan/layout.css'])
    @yield('styles')
</head>
<body>

    <aside class="sidebar">
        <a href="{{ route('letan.dashboard') }}" class="sidebar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Phòng khám TH" style="width: 36px; height: 36px; object-fit: contain; flex-shrink: 0;">
            <div class="brand-text">
                <h1>QUẦY LỄ TÂN</h1>
                <span>Tiếp Đón & Thu Ngân</span>
            </div>
        </a>

        <ul class="sidebar-menu">
            <li class="menu-heading">TIẾP ĐÓN BỆNH NHÂN</li>
            <li class="menu-item">
                <a href="{{ route('letan.tiep-nhan') }}" class="menu-link {{ request()->routeIs('letan.tiep-nhan*') ? 'active' : '' }}">
                    <span>Tiếp Nhận & Check-in</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('letan.lich-hen.index') }}" class="menu-link {{ request()->routeIs('letan.lich-hen*') ? 'active' : '' }}">
                    <span>Quản Lý Lịch Hẹn</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('letan.benh-nhan.index') }}" class="menu-link {{ request()->routeIs('letan.benh-nhan*') ? 'active' : '' }}">
                    <span>Hồ Sơ Bệnh Nhân</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('letan.thanh-toan.index') }}" class="menu-link {{ request()->routeIs('letan.thanh-toan*') ? 'active' : '' }}">
                    <span>Quầy Thu Ngân / Viện Phí</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('letan.lich-su-lich-hen.index') }}" class="menu-link {{ request()->routeIs('letan.lich-su-lich-hen*') ? 'active' : '' }}">
                    <span>Lịch Sử Lịch Hẹn</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('letan.thong-bao.index') }}" class="menu-link {{ request()->routeIs('letan.thong-bao*') ? 'active' : '' }}">
                    <span>Thông Báo</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('letan.thong-tin') }}" class="menu-link {{ request()->routeIs('letan.thong-tin*') ? 'active' : '' }}">
                    <span>Hồ Sơ Của Tôi</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <div class="letan-card-info">
                <div class="letan-avatar">
                    {{ strtoupper(substr(Auth::user()->HoTen ?? 'LT', 0, 1)) }}
                </div>
                <div class="letan-names">
                    <h4>{{ Auth::user()->HoTen ?? 'Nhân viên lễ tân' }}</h4>
                    <p>Nhân viên Lễ tân</p>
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
            <h2 class="topbar-title">@yield('title', 'Khu Vực Lễ Tân')</h2>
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
