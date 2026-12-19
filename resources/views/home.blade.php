<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phòng Khám Nội Tổng Quát TH - Chăm Sóc Sức Khỏe Toàn Diện</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/home.css'])
</head>
<body>

    <!-- HEADER / NAVIGATION -->
    <header>
        <a href="{{ route('home') }}" class="logo">
            <div class="logo-icon">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Phòng khám TH" style="width: 26px; height: 26px; object-fit: contain; display: block;">
            </div>
            <span>PHÒNG KHÁM TH</span>
        </a>

        <nav>
            <a href="{{ route('home') }}">Trang chủ</a>
            <a href="#services">Dịch vụ khám</a>
            <a href="#workflow">Quy trình</a>
            <a href="#about">Về chúng tôi</a>
            <a href="#contact">Liên hệ</a>
        </nav>

        <div class="auth-actions">
            @auth
                <!-- HIỂN THỊ KHI ĐÃ ĐĂNG NHẬP -->
                <div class="user-pill">
                    <span>👤</span>
                    <span>{{ Auth::user()->HoTen }}</span>
                    <span class="user-role-badge">
                        @switch(Auth::user()->VaiTro)
                            @case('admin') Quản trị @break
                            @case('bacsi') Bác sĩ @break
                            @case('letan') Lễ tân @break
                            @case('benhnhan') Bệnh nhân @break
                            @default {{ Auth::user()->VaiTro }}
                        @endswitch
                    </span>
                </div>

                @switch(Auth::user()->VaiTro)
                    @case('admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn-auth btn-auth-dashboard">
                             Trang Quản Trị
                        </a>
                        @break

                    @case('bacsi')
                        <a href="{{ route('bacsi.dashboard') }}" class="btn-auth btn-auth-dashboard">
                             Trang Bác Sĩ
                        </a>
                        @break

                    @case('letan')
                        <a href="{{ route('letan.dashboard') }}" class="btn-auth btn-auth-dashboard">
                             Trang Lễ Tân
                        </a>
                        @break

                    @case('benhnhan')
                        <a href="{{ route('benhnhan.dashboard') }}" class="btn-auth btn-auth-dashboard">
                             Hồ Sơ Của Tôi
                        </a>
                        <a href="{{ route('benhnhan.dat-lich') }}" class="btn-auth btn-auth-register">
                             Đặt Lịch Khám
                        </a>
                        @break
                @endswitch

                <!-- NÚT ĐĂNG XUẤT -->
                <form action="{{ route('logout') }}" method="POST" class="form-logout">
                    @csrf
                    <button type="submit" class="btn-auth-logout" title="Đăng xuất khỏi hệ thống">
                        <span></span> Đăng xuất
                    </button>
                </form>

            @else
                <!-- HIỂN THỊ KHI CHƯA ĐĂNG NHẬP -->
                <a href="{{ route('login') }}" class="btn-auth btn-auth-login">
                    Đăng nhập
                </a>
                <a href="{{ route('register') }}" class="btn-auth btn-auth-register">
                    Đăng ký
                </a>
            @endauth
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-badge">
                <span>🛡️</span> Phòng Khám Nội Tổng Quát Đạt Chuẩn Y Tế
            </div>

            <h1>
                Chăm sóc sức khỏe toàn diện cùng <span>Phòng khám TH</span>
            </h1>

            <p>
                Cung cấp dịch vụ thăm khám, chẩn đoán nội tổng quát và tư vấn sức khỏe định kỳ. Đặt lịch hẹn trực tuyến nhanh chóng, chủ động thời gian, giảm thiểu thời gian chờ đợi.
            </p>

            <div class="hero-actions">
                @auth
                    @switch(Auth::user()->VaiTro)
                        @case('benhnhan')
                            <a href="{{ route('benhnhan.dat-lich') }}" class="btn-cta-primary">
                                <span>🗓️</span> Đặt Lịch Khám Ngay
                            </a>
                            @break
                        @case('bacsi')
                            <a href="{{ route('bacsi.dashboard') }}" class="btn-cta-primary">
                                <span>👨‍⚕️</span> Vào Trang Bác Sĩ
                            </a>
                            @break
                        @case('letan')
                            <a href="{{ route('letan.dashboard') }}" class="btn-cta-primary">
                                <span>👩‍💼</span> Vào Trang Lễ Tân
                            </a>
                            @break
                        @default
                            <a href="{{ route('admin.dashboard') }}" class="btn-cta-primary">
                                <span>📊</span> Vào Trang Quản Trị
                            </a>
                    @endswitch
                @else
                    <a href="{{ route('login') }}" class="btn-cta-primary">
                        <span>🗓️</span> Đặt Lịch Khám Ngay
                    </a>
                @endauth

                <a href="#services" class="btn-cta-secondary">
                    <span>🩺</span> Xem Các Gói Dịch Vụ
                </a>
            </div>
        </div>

        <div style="flex: 1; min-width: 300px; max-width: 450px;">
            <div style="background: white; padding: 30px; border-radius: var(--radius-lg); box-shadow: var(--shadow-card); border: 1px solid var(--border-color);">
                <div style="font-size: 40px; margin-bottom: 12px;">🏥</div>
                <h3 style="font-size: 20px; font-weight: 700; color: var(--text-main); margin-bottom: 10px;">Đặt Hẹn Trực Tuyến 24/7</h3>
                <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 20px;">
                    Chủ động lựa chọn bác sĩ, ngày hẹn và khung giờ thăm khám chỉ với vài thao tác đơn giản.
                </p>
                <div style="border-top: 1px solid #f1f5f9; padding-top: 16px;">
                    <div style="font-size: 13px; color: var(--text-muted); margin-bottom: 6px;">
                        ⏰ <strong>Giờ khám:</strong> 07:00 - 17:00 (Thứ 2 - CN)
                    </div>
                    <div style="font-size: 13px; color: var(--text-muted);">
                        📞 <strong>Hotline hỗ trợ:</strong> 0901.111.111
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HIGHLIGHT STRIP -->
    <div class="features-strip">
        <div class="feature-box">
            <div class="feature-icon">👨‍⚕️</div>
            <div class="feature-text">
                <h4>Bác Sĩ Giàu Kinh Nghiệm</h4>
                <p>Đội ngũ chuyên khoa nội tận tâm</p>
            </div>
        </div>

        <div class="feature-box">
            <div class="feature-icon">⏱️</div>
            <div class="feature-text">
                <h4>Không Chờ Đợi Lâu</h4>
                <p>Khám đúng giờ theo phiếu hẹn</p>
            </div>
        </div>

        <div class="feature-box">
            <div class="feature-icon">💊</div>
            <div class="feature-text">
                <h4>Kho Thuốc Chuẩn GPP</h4>
                <p>Dược phẩm chính hãng, rõ nguồn gốc</p>
            </div>
        </div>

        <div class="feature-box">
            <div class="feature-icon">💳</div>
            <div class="feature-text">
                <h4>Chi Phí Minh Bạch</h4>
                <p>Niêm yết công khai, không phụ phí</p>
            </div>
        </div>
    </div>

    <!-- SERVICES SECTION (DỊCH VỤ VÀ NÚT ĐẶT LỊCH) -->
    <section id="services">
        <div class="section-header">
            <span class="section-tag">DANH MỤC KHÁM CHỮA BỆNH</span>
            <h2 class="section-title">Dịch Vụ Khám Bệnh Đang Cung Cấp</h2>
            <p class="section-desc">
                Chúng tôi cung cấp các gói dịch vụ thăm khám nội tổng quát toàn diện, phù hợp với nhu cầu chăm sóc sức khỏe của từng đối tượng.
            </p>
        </div>

        <div class="services-carousel-wrapper">
            <!-- MŨI TÊN TRÁI -->
            <button type="button" id="servicesPrevBtn" class="carousel-arrow arrow-prev" aria-label="Xem dịch vụ trước">
                &#10094;
            </button>

            <!-- TRACK DỊCH VỤ (TỐI ĐA 4 DỊCH VỤ TRÊN MÀN HÌNH) -->
            <div id="servicesTrack" class="services-carousel-track">
                @forelse($dichVus as $dv)
                    <div class="service-card">
                        <div class="service-card-top">
                            <div class="service-badge-icon">
                                @if(str_contains(strtolower($dv->TenDichVu), 'dinh duong'))
                                    🥗
                                @elseif(str_contains(strtolower($dv->TenDichVu), 'huyet ap'))
                                    ❤️
                                @elseif(str_contains(strtolower($dv->TenDichVu), 'dinh ky'))
                                    📋
                                @else
                                    🩺
                                @endif
                            </div>
                            <h3>{{ $dv->TenDichVu }}</h3>
                            <div class="service-meta">
                                <span>⏱️ Thời lượng: <strong>{{ $dv->ThoiLuong ?? 30 }} phút</strong></span>
                            </div>
                            <p class="service-desc">
                                {{ $dv->MoTa ?? 'Thăm khám, tư vấn và chẩn đoán tình trạng sức khỏe bởi bác sĩ nội khoa giàu kinh nghiệm.' }}
                            </p>
                        </div>

                        <div class="service-card-bottom">
                            <div class="service-price">
                                {{ number_format($dv->GiaTien) }} <small>VNĐ</small>
                            </div>

                            @auth
                                @switch(Auth::user()->VaiTro)
                                    @case('benhnhan')
                                        <a href="{{ route('benhnhan.dat-lich', ['dich_vu' => $dv->MaDichVu]) }}" class="btn-book-service">
                                            <span>🗓️</span> Đặt Lịch
                                        </a>
                                        @break
                                    @case('bacsi')
                                        <a href="{{ route('bacsi.dashboard') }}" class="btn-book-service">
                                            Chi tiết
                                        </a>
                                        @break
                                    @case('letan')
                                        <a href="{{ route('letan.dashboard') }}" class="btn-book-service">
                                            Chi tiết
                                        </a>
                                        @break
                                    @default
                                        <a href="{{ route('admin.dashboard') }}" class="btn-book-service">
                                            Chi tiết
                                        </a>
                                @endswitch
                            @else
                                <a href="{{ route('login') }}" class="btn-book-service">
                                    <span>🗓️</span> Đặt Lịch
                                </a>
                            @endauth
                        </div>
                    </div>
                @empty
                    <!-- DỊCH VỤ MẪU NẾU DB TRỐNG -->
                    <div class="service-card">
                        <div class="service-card-top">
                            <div class="service-badge-icon">🩺</div>
                            <h3>Khám Nội Tổng Quát</h3>
                            <div class="service-meta">
                                <span>⏱️ Thời lượng: <strong>30 phút</strong></span>
                            </div>
                            <p class="service-desc">Thăm khám tổng thể, kiểm tra các chỉ số sức khỏe cơ bản và tư vấn hướng chăm sóc sức khỏe tối ưu.</p>
                        </div>
                        <div class="service-card-bottom">
                            <div class="service-price">200,000 <small>VNĐ</small></div>
                            <a href="{{ route('login') }}" class="btn-book-service"><span>🗓️</span> Đặt Lịch</a>
                        </div>
                    </div>

                    <div class="service-card">
                        <div class="service-card-top">
                            <div class="service-badge-icon">📋</div>
                            <h3>Khám Sức Khỏe Định Kỳ</h3>
                            <div class="service-meta">
                                <span>⏱️ Thời lượng: <strong>45 phút</strong></span>
                            </div>
                            <p class="service-desc">Theo dõi diễn tiến sức khỏe định kỳ, tầm soát sớm các bệnh lý tiềm ẩn phổ biến.</p>
                        </div>
                        <div class="service-card-bottom">
                            <div class="service-price">300,000 <small>VNĐ</small></div>
                            <a href="{{ route('login') }}" class="btn-book-service"><span>🗓️</span> Đặt Lịch</a>
                        </div>
                    </div>

                    <div class="service-card">
                        <div class="service-card-top">
                            <div class="service-badge-icon">❤️</div>
                            <h3>Khám & Đo Huyết Áp</h3>
                            <div class="service-meta">
                                <span>⏱️ Thời lượng: <strong>20 phút</strong></span>
                            </div>
                            <p class="service-desc">Kiểm tra huyết áp, tư vấn phòng ngừa và kiểm soát các bệnh lý tim mạch, huyết áp.</p>
                        </div>
                        <div class="service-card-bottom">
                            <div class="service-price">100,000 <small>VNĐ</small></div>
                            <a href="{{ route('login') }}" class="btn-book-service"><span>🗓️</span> Đặt Lịch</a>
                        </div>
                    </div>

                    <div class="service-card">
                        <div class="service-card-top">
                            <div class="service-badge-icon">🥗</div>
                            <h3>Tư Vấn Dinh Dưỡng</h3>
                            <div class="service-meta">
                                <span>⏱️ Thời lượng: <strong>30 phút</strong></span>
                            </div>
                            <p class="service-desc">Tư vấn chế độ dinh dưỡng hợp lý theo tình trạng thể chất và chỉ số cơ thể.</p>
                        </div>
                        <div class="service-card-bottom">
                            <div class="service-price">150,000 <small>VNĐ</small></div>
                            <a href="{{ route('login') }}" class="btn-book-service"><span>🗓️</span> Đặt Lịch</a>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- MŨI TÊN PHẢI -->
            <button type="button" id="servicesNextBtn" class="carousel-arrow arrow-next" aria-label="Xem dịch vụ tiếp theo">
                &#10095;
            </button>
        </div>
    </section>

    <!-- WORKFLOW SECTION -->
    <section id="workflow" class="workflow-section">
        <div class="section-header">
            <span class="section-tag">QUY TRÌNH THĂM KHÁM</span>
            <h2 class="section-title">4 Bước Đặt Lịch Nhanh Chóng</h2>
            <p class="section-desc">Chỉ với vài thao tác đơn giản trên điện thoại hoặc máy tính, bạn đã có ngay lịch khám mong muốn.</p>
        </div>

        <div class="workflow-grid">
            <div class="workflow-step">
                <div class="step-number">1</div>
                <h4>Chọn Dịch Vụ & Bác Sĩ</h4>
                <p>Lựa chọn gói khám nội tổng quát và bác sĩ chuyên môn bạn mong muốn được khám.</p>
            </div>

            <div class="workflow-step">
                <div class="step-number">2</div>
                <h4>Chọn Thời Gian Khám</h4>
                <p>Chủ động chọn ngày khám và khung giờ còn trống phù hợp với lịch trình của bạn.</p>
            </div>

            <div class="workflow-step">
                <div class="step-number">3</div>
                <h4>Nhận Mã Phiếu Hẹn</h4>
                <p>Hệ thống tự động cấp mã phiếu hẹn và lưu hồ sơ y tế bảo mật cho bạn.</p>
            </div>

            <div class="workflow-step">
                <div class="step-number">4</div>
                <h4>Thăm Khám Đúng Giờ</h4>
                <p>Đến phòng khám đúng giờ hẹn, xuất trình mã phiếu hẹn để được vào phòng khám ưu tiên.</p>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about">
        <div class="about-section">
            <div class="about-content">
                <span class="section-tag">GIỚI THIỆU PHÒNG KHÁM</span>
                <h2>Phòng Khám Nội Tổng Quát TH</h2>
                <p>
                    Được thành lập với sứ mệnh mang đến dịch vụ chăm sóc sức khỏe ban đầu tin cậy, Phòng khám TH luôn đặt sự an tâm và sức khỏe của bệnh nhân lên hàng đầu.
                </p>
                <p>
                    Chúng tôi áp dụng quy trình số hóa toàn diện: từ đặt lịch trực tuyến, theo dõi lịch sử khám, quản lý đơn thuốc điện tử đến thanh toán tiện lợi.
                </p>

                <ul class="about-highlights">
                    <li><span>✔</span> Đội ngũ bác sĩ chuyên khoa cấp I giàu kinh nghiệm</li>
                    <li><span>✔</span> Tư vấn phác đồ điều trị an toàn, tận tâm</li>
                    <li><span>✔</span> Bảng giá dịch vụ khám công khai, minh bạch</li>
                    <li><span>✔</span> Hệ thống quản lý lịch hẹn thông minh, không lo xếp hàng</li>
                </ul>
            </div>

            <div class="about-card-box">
                <h3>Bạn cần tư vấn sức khỏe?</h3>
                <p>
                    Đội ngũ nhân viên lễ tân và bác sĩ của chúng tôi luôn sẵn sàng hỗ trợ giải đáp mọi thắc mắc của bạn về lịch khám và dịch vụ.
                </p>
                @auth
                    @if(Auth::user()->VaiTro === 'benhnhan')
                        <a href="{{ route('benhnhan.dat-lich') }}" class="btn-cta-primary" style="background: white; color: var(--primary);">
                            <span>🗓️</span> Đặt Lịch Khám Ngay
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-cta-primary" style="background: white; color: var(--primary);">
                        <span>🗓️</span> Đăng Nhập & Đặt Lịch
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer id="contact">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>PHÒNG KHÁM NỘI TỔNG QUÁT TH</h3>
                <p>Địa chỉ: TP. Hồ Chí Minh</p>
                <p>Điện thoại: 0901.111.111 - 0902.222.222</p>
                <p>Email: hotro@phongkhamth.vn</p>
                <p>Thời gian làm việc: Thứ 2 đến Chủ Nhật (07:00 - 17:00)</p>
            </div>

            <div class="footer-col">
                <h3>Liên Kết Nhanh</h3>
                <p><a href="{{ route('home') }}" style="color:#94a3b8; text-decoration:none;">Trang chủ</a></p>
                <p><a href="#services" style="color:#94a3b8; text-decoration:none;">Dịch vụ khám</a></p>
                <p><a href="#workflow" style="color:#94a3b8; text-decoration:none;">Quy trình khám</a></p>
                <p><a href="#about" style="color:#94a3b8; text-decoration:none;">Giới thiệu phòng khám</a></p>
            </div>

            <div class="footer-col">
                <h3>Hỗ Trợ Bệnh Nhân</h3>
                <p><a href="{{ route('login') }}" style="color:#94a3b8; text-decoration:none;">Đăng nhập tài khoản</a></p>
                <p><a href="{{ route('register') }}" style="color:#94a3b8; text-decoration:none;">Đăng ký hồ sơ mới</a></p>
                @auth
                    @if(Auth::user()->VaiTro === 'benhnhan')
                        <p><a href="{{ route('benhnhan.dat-lich') }}" style="color:#0284c7; text-decoration:none; font-weight:600;">Đặt lịch khám ngay</a></p>
                    @endif
                @endauth
            </div>
        </div>

        <div class="footer-bottom">
            © 2026 Phòng khám Nội Tổng Quát TH. Tất cả quyền được bảo lưu.
        </div>
    </footer>

    <!-- SCRIPT ĐIỀU HƯỚNG CAROUSEL DỊCH VỤ -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const track = document.getElementById('servicesTrack');
            const prevBtn = document.getElementById('servicesPrevBtn');
            const nextBtn = document.getElementById('servicesNextBtn');

            if (track && prevBtn && nextBtn) {
                function getScrollAmount() {
                    const card = track.querySelector('.service-card');
                    return card ? (card.offsetWidth + 24) : 320;
                }

                prevBtn.addEventListener('click', function () {
                    if (track.scrollLeft <= 5) {
                        track.scrollTo({
                            left: track.scrollWidth,
                            behavior: 'smooth'
                        });
                    } else {
                        track.scrollBy({
                            left: -getScrollAmount(),
                            behavior: 'smooth'
                        });
                    }
                });

                nextBtn.addEventListener('click', function () {
                    const maxScrollLeft = track.scrollWidth - track.clientWidth;
                    if (Math.ceil(track.scrollLeft) >= maxScrollLeft - 5) {
                        track.scrollTo({
                            left: 0,
                            behavior: 'smooth'
                        });
                    } else {
                        track.scrollBy({
                            left: getScrollAmount(),
                            behavior: 'smooth'
                        });
                    }
                });
            }
        });
    </script>

    @include('partials.toast')

</body>
</html>
