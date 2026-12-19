<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bảng điều khiển') - Admin Phòng khám TH</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/admin/layout.css', 'resources/css/admin/crud.css'])
    @yield('styles')
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Phòng khám TH" style="width: 36px; height: 36px; object-fit: contain; flex-shrink: 0;">
            <div class="brand-text">
                <h1>PHÒNG KHÁM TH</h1>
                <span>Trang Quản Trị</span>
            </div>
        </a>

        <ul class="sidebar-menu">
            <li class="menu-heading">TỔNG QUAN</li>
            <li class="menu-item">
                <a href="{{ route('admin.dashboard') }}" class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="menu-heading">QUẢN LÝ KHÁM CHỮA BỆNH</li>
            <li class="menu-item">
                <a href="{{ route('admin.lich-hen.index') }}" class="menu-link {{ request()->is('admin/lich-hen*') ? 'active' : '' }}">
                    
                    <span>Lịch hẹn khám</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.lich-lam-viec.index') }}" class="menu-link {{ request()->is('admin/lich-lam-viec*') ? 'active' : '' }}">
                    
                    <span>Lịch làm việc bác sĩ</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.dich-vu.index') }}" class="menu-link {{ request()->is('admin/dich-vu*') ? 'active' : '' }}">
                    <span>Dịch vụ khám bệnh</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.kho.index') }}" class="menu-link {{ request()->is('admin/kho*') ? 'active' : '' }}">
                    
                    <span>Kho thuốc</span>
                </a>
            </li>

            <li class="menu-heading">QUẢN LÝ NHÂN SỰ & NGƯỜI DÙNG</li>
            <li class="menu-item">
                <a href="{{ route('admin.bac-si.index') }}" class="menu-link {{ request()->is('admin/bac-si*') ? 'active' : '' }}">
                    
                    <span>Đội ngũ Bác sĩ</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.le-tan.index') }}" class="menu-link {{ request()->is('admin/le-tan*') ? 'active' : '' }}">
                    
                    <span>Nhân viên Lễ tân</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.benh-nhan.index') }}" class="menu-link {{ request()->is('admin/benh-nhan*') ? 'active' : '' }}">
                  
                    <span>Hồ sơ Bệnh nhân</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.users.index') }}" class="menu-link {{ request()->is('admin/users*') ? 'active' : '' }}">
                    
                    <span>Tài khoản người dùng</span>
                </a>
            </li>

            <li class="menu-heading">TÀI CHÍNH & HỆ THỐNG</li>
            <li class="menu-item">
                <a href="{{ route('admin.thanh-toan.index') }}" class="menu-link {{ request()->is('admin/thanh-toan*') ? 'active' : '' }}">
                   
                    <span>Thanh toán & Hóa đơn</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.luong.index') }}" class="menu-link {{ request()->is('admin/luong*') ? 'active' : '' }}">
                    
                    <span>Bảng lương nhân sự</span>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('admin.thong-bao.index') }}" class="menu-link {{ request()->is('admin/thong-bao*') ? 'active' : '' }}">
                    
                    {{-- <span>Thông báo hệ thống</span> --}}
                </a>
            </li>
        </ul>
        <script>
            (function () {
                const menu = document.querySelector('.sidebar-menu');
                if (!menu) return;
                const key = 'admin_sidebar_scroll_top';
                const saved = sessionStorage.getItem(key);
                if (saved !== null) {
                    menu.scrollTop = parseInt(saved, 10) || 0;
                }
                menu.addEventListener('scroll', function () {
                    sessionStorage.setItem(key, menu.scrollTop);
                }, { passive: true });
            })();
        </script>

        <div class="sidebar-footer">
            <div class="user-preview">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->HoTen ?? 'A', 0, 1)) }}
                </div>
                <div class="user-info">
                    <div class="user-name">{{ Auth::user()->HoTen ?? 'Quản trị viên' }}</div>
                    <span class="user-role-badge">Quản trị viên</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-sidebar-action">
                    <span></span> Đăng xuất
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT WRAPPER -->
    <div class="main-wrapper">
        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-toggle" id="menuToggle" aria-label="Toggle Menu">☰</button>
                <h2 class="topbar-title">@yield('title', 'Bảng Điều Khiển')</h2>
            </div>

            <div class="topbar-right">
                <a href="{{ route('home') }}" class="btn-home-link">
                    <span></span> Xem trang chủ
                </a>

                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout-top">
                        <span></span> Đăng xuất
                    </button>
                </form>
            </div>
        </header>

        <!-- CONTENT BODY -->
        <main class="content-body">
            @yield('content')
        </main>
    </div>

    @include('partials.toast')

    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');

        if (menuToggle && sidebar) {
            menuToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });
        }
    </script>
    @yield('scripts')
</body>
</html>

