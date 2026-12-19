<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bác Sĩ') - Phòng khám TH</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/bacsi/layout.css'])
    @yield('styles')
</head>
<body>

    <aside class="sidebar">
        <a href="{{ route('bacsi.dashboard') }}" class="sidebar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Phòng khám TH" style="width: 36px; height: 36px; object-fit: contain; flex-shrink: 0;">
            <div class="brand-text">
                <h1>BÁC SĨ NỘI KHOA</h1>
                <span>Phòng khám TH</span>
            </div>
        </a>

        <ul class="sidebar-menu">
            <li class="menu-heading">CÔNG TÁC KHÁM CHỮA BỆNH</li>
            <li class="menu-item">
                <a href="{{ route('bacsi.lich-hen.index') }}" class="menu-link {{ request()->routeIs('bacsi.lich-hen.index', 'bacsi.lich-hen.show') ? 'active' : '' }}">
                    <span>Lịch Khám Bệnh Nhân</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('bacsi.lich-hen.all') }}" class="menu-link {{ request()->routeIs('bacsi.lich-hen.all') ? 'active' : '' }}">
                    <span>Tất Cả Lịch Khám</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('bacsi.ket-qua-kham.index') }}" class="menu-link {{ request()->routeIs('bacsi.ket-qua-kham*') ? 'active' : '' }}">
                    <span>Khám Lâm Sàng & Kê Đơn</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('bacsi.don-thuoc.index') }}" class="menu-link {{ request()->routeIs('bacsi.don-thuoc*') ? 'active' : '' }}">
                    <span>Đơn Thuốc Đã Kê</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('bacsi.lich-lam-viec.index') }}" class="menu-link {{ request()->routeIs('bacsi.lich-lam-viec*') ? 'active' : '' }}">
                    <span>Lịch Trực Tuần Này</span>
                </a>
            </li>
            <!-- <li class="menu-item">
                <a href="{{ route('bacsi.thong-bao.index') }}" class="menu-link {{ request()->routeIs('bacsi.thong-bao*') ? 'active' : '' }}">
                    <span>Thông Báo</span>
                </a>
            </li> -->
            <li class="menu-item">
                <a href="{{ route('bacsi.thong-tin') }}" class="menu-link {{ request()->routeIs('bacsi.thong-tin*') ? 'active' : '' }}">
                    <span>Hồ Sơ Của Tôi</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <div class="doctor-card-info">
                <div class="doctor-avatar">
                    {{ strtoupper(substr(Auth::user()->HoTen ?? 'BS', 0, 1)) }}
                </div>
                <div class="doctor-names">
                    <h4>{{ Auth::user()->HoTen ?? 'Bác sĩ' }}</h4>
                    <p>Bác sĩ Nội tổng quát</p>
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
            <h2 class="topbar-title">@yield('title', 'Khu Vực Bác Sĩ')</h2>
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
