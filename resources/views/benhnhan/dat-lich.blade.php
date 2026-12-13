<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Lịch Khám Trực Tuyến - Phòng Khám Nội Tổng Quát TH</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/benhnhan/dat-lich.css'])
</head>
<body>

    <!-- 3.1. TOP NAVIGATION BAR (Kế thừa từ home.blade.php) -->
    <header class="top-navbar">
        <a href="{{ route('home') }}" class="logo">
            <div class="logo-icon">➕</div>
            <span>PHÒNG KHÁM TH</span>
        </a>

        <nav class="nav-links">
            <a href="{{ route('home') }}">Trang chủ</a>
            <a href="{{ route('home') }}#services">Dịch vụ khám</a>
            <a href="{{ route('home') }}#workflow">Quy trình</a>
            <a href="{{ route('benhnhan.lich-hen.index') }}">Lịch hẹn của tôi</a>
        </nav>

        <div class="auth-actions">
            <div class="user-pill">
                <span>👤</span>
                <span>{{ $user->HoTen ?? Auth::user()->HoTen }}</span>
                <span class="user-role-badge">Bệnh nhân</span>
            </div>

            <a href="{{ route('benhnhan.dashboard') }}" class="btn-nav btn-nav-profile">
                Hồ Sơ Của Tôi
            </a>

            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-nav-logout" title="Đăng xuất">
                    Đăng xuất
                </button>
            </form>
        </div>
    </header>

    <!-- PAGE HEADER & 3-STEP PROGRESS BAR -->
    <section class="booking-page-header">
        <div class="header-inner">
            <div>
                <div class="breadcrumb">
                    <a href="{{ route('home') }}">Trang chủ</a>
                    <span>/</span>
                    <span class="current">Đặt lịch khám bệnh</span>
                </div>
                <h1 class="page-title">Đặt Lịch Khám Trực Tuyến</h1>
            </div>

            <div class="progress-stepper">
                <div class="step-item active" id="stepIndicator1">
                    <span class="step-badge">1</span>
                    <span>Dịch vụ & Bác sĩ</span>
                </div>
                <div class="step-divider"></div>
                <div class="step-item" id="stepIndicator2">
                    <span class="step-badge">2</span>
                    <span>Ngày & Khung giờ</span>
                </div>
                <div class="step-divider"></div>
                <div class="step-item" id="stepIndicator3">
                    <span class="step-badge">3</span>
                    <span>Lý do khám & Xác nhận</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 3.2. BỐ CỤC CHÍNH 2 CỘT (66% Trái / 34% Phải) -->
    <main class="booking-container">
        <form id="bookingForm" action="{{ route('benhnhan.dat-lich.store') }}" method="POST">
            @csrf

            <!-- HIDDEN INPUTS ĐỒNG BỘ VỚI CSDL -->
            <input type="hidden" name="MaDichVu" id="inputMaDichVu" value="{{ old('MaDichVu', $selectedDichVuId) }}">
            <input type="hidden" name="MaBacSi" id="inputMaBacSi" value="{{ old('MaBacSi') }}">
            <input type="hidden" name="MaLichLamViec" id="inputMaLichLamViec" value="{{ old('MaLichLamViec') }}">
            <input type="hidden" name="NgayHen" id="inputNgayHen" value="{{ old('NgayHen', $upcomingDays[0]['date'] ?? date('Y-m-d')) }}">
            <input type="hidden" name="GioHen" id="inputGioHen" value="{{ old('GioHen') }}">
            <input type="hidden" name="PhuongThuc" id="inputPhuongThuc" value="{{ old('PhuongThuc', 'TienMat') }}">

            <div class="booking-layout">

                <!-- CỘT TRÁI: 3 CARD XẾP DỌC (GAP 24PX) -->
                <div class="booking-left-col">

                    <!-- CARD 1: CHỌN DỊCH VỤ & BÁC SĨ -->
                    <div class="booking-card">
                        <div class="card-section-header">
                            <div class="card-title-group">
                                <div class="card-step-num">1</div>
                                <div class="card-title-text">
                                    <h2>Chọn Dịch Vụ & Bác Sĩ</h2>
                                    <p>Lựa chọn gói dịch vụ thăm khám và bác sĩ chuyên khoa phụ trách</p>
                                </div>
                            </div>
                        </div>

                        <!-- 1A. CHỌN DỊCH VỤ -->
                        <div class="sub-block-header">
                            <div class="sub-block-title">
                                <span>Gói dịch vụ khám bệnh</span>
                                <span class="req">*</span>
                            </div>
                            <input
                                type="text"
                                id="serviceSearchInput"
                                class="service-search-input"
                                placeholder="Tìm nhanh dịch vụ khám..."
                            >
                        </div>

                        <div class="service-grid" id="serviceGrid">
                            @foreach($dichVus as $dv)
                                @php
                                    $isSelectedDv = (string) old('MaDichVu', $selectedDichVuId) === (string) $dv->MaDichVu;
                                    $tenLower = mb_strtolower($dv->TenDichVu, 'UTF-8');
                                    $icon = '🩺';
                                    if (str_contains($tenLower, 'tim') || str_contains($tenLower, 'huyết áp')) {
                                        $icon = '❤️';
                                    } elseif (str_contains($tenLower, 'dinh dưỡng') || str_contains($tenLower, 'tiêu hóa')) {
                                        $icon = '🥗';
                                    } elseif (str_contains($tenLower, 'định kỳ') || str_contains($tenLower, 'tổng quát')) {
                                        $icon = '📋';
                                    } elseif (str_contains($tenLower, 'hô hấp') || str_contains($tenLower, 'phổi')) {
                                        $icon = '🫁';
                                    }
                                @endphp
                                <div
                                    class="service-item-card {{ $isSelectedDv ? 'selected' : '' }}"
                                    data-id="{{ $dv->MaDichVu }}"
                                    data-name="{{ $dv->TenDichVu }}"
                                    data-duration="{{ $dv->ThoiLuong ?? 30 }}"
                                    data-price="{{ (float) $dv->GiaTien }}"
                                    data-price-formatted="{{ number_format($dv->GiaTien) }} VNĐ"
                                >
                                    <div class="service-icon-box">{{ $icon }}</div>
                                    <div class="service-info">
                                        <div class="service-name">{{ $dv->TenDichVu }}</div>
                                        <div class="service-meta-row">
                                            <span class="service-duration tabular-nums">⏱ {{ $dv->ThoiLuong ?? 30 }} phút</span>
                                            <span class="service-price-tag tabular-nums">{{ number_format($dv->GiaTien) }} VNĐ</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- 1B. CHỌN BÁC SĨ -->
                        <div class="sub-block-header">
                            <div class="sub-block-title">
                                <span>Bác sĩ chuyên khoa phụ trách</span>
                                <span class="req">*</span>
                            </div>
                        </div>

                        <div class="doctor-grid" id="doctorGrid">
                            @foreach($bacSis as $bs)
                                @php
                                    $docName = $bs->user->HoTen ?? 'Bác sĩ';
                                    $parts = explode(' ', trim($docName));
                                    $initial = strtoupper(substr(end($parts), 0, 1));
                                    $isSelectedBs = (string) old('MaBacSi') === (string) $bs->MaBacSi;
                                @endphp
                                <div
                                    class="doctor-item-card {{ $isSelectedBs ? 'selected' : '' }}"
                                    data-id="{{ $bs->MaBacSi }}"
                                    data-name="BS. {{ $docName }}"
                                    data-specialty="{{ $bs->TrinhDoChuyenMon ?? 'Bác sĩ Nội tổng quát' }}"
                                >
                                    <div class="doctor-avatar-circle">{{ $initial }}</div>
                                    <div class="doctor-details">
                                        <div class="doctor-name">BS. {{ $docName }}</div>
                                        <div class="doctor-specialty">{{ $bs->TrinhDoChuyenMon ?? 'Bác sĩ Nội tổng quát' }}</div>
                                        <div class="doctor-badges">
                                            <span class="badge-exp tabular-nums">{{ $bs->SoNamKinhNghiem ?? 5 }} năm kinh nghiệm</span>
                                            <span class="badge-available">Đang nhận lịch</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- CARD 2: CHỌN NGÀY & KHUNG GIỜ KHÁM -->
                    <div class="booking-card">
                        <div class="card-section-header">
                            <div class="card-title-group">
                                <div class="card-step-num">2</div>
                                <div class="card-title-text">
                                    <h2>Chọn Ngày & Khung Giờ Khám</h2>
                                    <p>Chọn ngày hẹn trong 14 ngày tới và khung giờ còn trống theo ca trực của bác sĩ</p>
                                </div>
                            </div>
                        </div>

                        <div class="sub-block-header">
                            <div class="sub-block-title">
                                <span>Chọn ngày khám</span>
                                <span class="req">*</span>
                            </div>
                        </div>

                        <div class="date-strip" id="dateStrip">
                            @foreach($upcomingDays as $idx => $day)
                                @php
                                    $selectedDateVal = old('NgayHen', $upcomingDays[0]['date']);
                                    $isDateSelected = $selectedDateVal === $day['date'];
                                @endphp
                                <div
                                    class="date-chip {{ $isDateSelected ? 'selected' : '' }}"
                                    data-date="{{ $day['date'] }}"
                                    data-full-label="{{ $day['full_label'] }}"
                                >
                                    <span class="date-chip-day">{{ $day['day_label'] }}</span>
                                    <span class="date-chip-num">{{ $day['day_number'] }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="sub-block-header">
                            <div class="sub-block-title">
                                <span>Chọn khung giờ khám theo ca trực</span>
                                <span class="req">*</span>
                            </div>
                        </div>

                        <div id="slotsContainer">
                            <div class="slots-placeholder">
                                Vui lòng chọn <strong>Bác sĩ phụ trách</strong> ở Bước 1 để tải danh sách ca trực và khung giờ còn trống.
                            </div>
                        </div>
                    </div>

                    <!-- CARD 3: THÔNG TIN HỒ SƠ & LÝ DO KHÁM -->
                    <div class="booking-card">
                        <div class="card-section-header">
                            <div class="card-title-group">
                                <div class="card-step-num">3</div>
                                <div class="card-title-text">
                                    <h2>Thông Tin Hồ Sơ & Lý Do Khám</h2>
                                    <p>Kiểm tra thông tin hành chính và mô tả triệu chứng để bác sĩ chuẩn bị trước</p>
                                </div>
                            </div>
                        </div>

                        <!-- TÓM TẮT HỒ SƠ BỆNH NHÂN (READ-ONLY) -->
                        <div class="patient-readonly-box">
                            <div class="patient-box-top">
                                <span class="patient-box-title">Hồ sơ bệnh nhân đặt lịch</span>
                                <a href="{{ route('benhnhan.thong-tin') }}" class="link-edit-profile">Cập nhật hồ sơ →</a>
                            </div>

                            <div class="patient-info-grid">
                                <div class="p-info-cell">
                                    <span>Họ và tên</span>
                                    <strong>{{ $user->HoTen }}</strong>
                                </div>
                                <div class="p-info-cell">
                                    <span>Mã bệnh nhân</span>
                                    <strong class="tabular-nums">{{ $benhNhan->MaBenhNhanCode ?? ('BN' . str_pad($benhNhan->MaBenhNhan, 4, '0', STR_PAD_LEFT)) }}</strong>
                                </div>
                                <div class="p-info-cell">
                                    <span>Số điện thoại</span>
                                    <strong class="tabular-nums">{{ $user->SoDienThoai ?: 'Chưa cập nhật' }}</strong>
                                </div>
                                <div class="p-info-cell">
                                    <span>Ngày sinh</span>
                                    <strong class="tabular-nums">{{ $user->NgaySinh ? \Carbon\Carbon::parse($user->NgaySinh)->format('d/m/Y') : 'Chưa cập nhật' }}</strong>
                                </div>
                                <div class="p-info-cell">
                                    <span>Giới tính</span>
                                    <strong>{{ $user->GioiTinh ?: 'Chưa cập nhật' }}</strong>
                                </div>
                                <div class="p-info-cell">
                                    <span>Tiền sử dị ứng</span>
                                    <strong class="allergy-text">{{ $benhNhan->DiUng ?: 'Không ghi nhận' }}</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Ô NHẬP LÝ DO KHÁM -->
                        <div class="reason-label-row">
                            <div class="sub-block-title">
                                <label for="textareaLyDoKham">Triệu chứng / Lý do khám bệnh</label>
                                <span class="req">*</span>
                            </div>
                            <span class="char-counter" id="reasonCharCounter">0 / 500 ký tự</span>
                        </div>

                        <textarea
                            id="textareaLyDoKham"
                            name="LyDoKham"
                            class="reason-textarea"
                            maxlength="500"
                            required
                            placeholder="Mô tả triệu chứng hiện tại của bạn (ví dụ: Đau đầu, mệt mỏi kéo dài 3 ngày, cần kiểm tra huyết áp và xét nghiệm tổng quát...)"
                        >{{ old('LyDoKham') }}</textarea>

                        <!-- CHỌN PHƯƠNG THỨC THANH TOÁN (1 TRONG 2: TIỀN MẶT HOẶC CHUYỂN KHOẢN) -->
                        <div class="payment-method-block">
                            <div class="sub-block-title">
                                <span>Chọn phương thức thanh toán</span>
                                <span class="req">*</span>
                            </div>

                            @php
                                $selectedPt = old('PhuongThuc', 'TienMat');
                            @endphp
                            <div class="payment-method-grid" id="paymentMethodGrid">
                                <div
                                    class="payment-option-card {{ $selectedPt === 'TienMat' ? 'selected' : '' }}"
                                    data-method="TienMat"
                                    data-label="Tiền mặt tại quầy"
                                >
                                    <div class="payment-radio-dot"></div>
                                    <div class="payment-option-info">
                                        <h4>Thanh toán Tiền mặt</h4>
                                        <p>Thanh toán trực tiếp tại quầy lễ tân / thu ngân khi đến khám</p>
                                    </div>
                                </div>

                                <div
                                    class="payment-option-card {{ $selectedPt === 'ChuyenKhoan' ? 'selected' : '' }}"
                                    data-method="ChuyenKhoan"
                                    data-label="Chuyển khoản ngân hàng"
                                >
                                    <div class="payment-radio-dot"></div>
                                    <div class="payment-option-info">
                                        <h4>Chuyển khoản ngân hàng</h4>
                                        <p>Thanh toán qua chuyển khoản ngân hàng hoặc quét mã QR</p>
                                    </div>
                                </div>
                            </div>

                            <div class="bank-transfer-info-box" id="bankTransferInfoBox" style="{{ $selectedPt === 'ChuyenKhoan' ? 'display:block;' : '' }}">
                                <!-- MÃ QR GIẢ LẬP TRÊN THÔNG TIN TÀI KHOẢN -->
                                <div class="qr-mock-wrapper">
                                    <div class="qr-mock-card">
                                        <div class="qr-mock-brand">VietQR • Quét Mã Thanh Toán</div>
                                        <svg class="qr-mock-svg" viewBox="0 0 21 21" xmlns="http://www.w3.org/2000/svg" shape-rendering="crispEdges" aria-label="Mã QR chuyển khoản giả lập">
                                            <rect width="21" height="21" fill="#ffffff"/>
                                            <!-- Finder top-left -->
                                            <path fill="#0f172a" d="M0,0 h7 v7 h-7 z M1,1 v5 h5 v-5 z M2,2 h3 v3 h-3 z"/>
                                            <!-- Finder top-right -->
                                            <path fill="#0f172a" d="M14,0 h7 v7 h-7 z M15,1 v5 h5 v-5 z M16,2 h3 v3 h-3 z"/>
                                            <!-- Finder bottom-left -->
                                            <path fill="#0f172a" d="M0,14 h7 v7 h-7 z M1,15 v5 h5 v-5 z M2,16 h3 v3 h-3 z"/>
                                            <!-- Timing & simulated QR data modules -->
                                            <path fill="#0f172a" d="
                                                M8,0 h1 v1 h-1 z M10,0 h2 v1 h-2 z M9,1 h1 v2 h-1 z M12,1 h1 v1 h-1 z
                                                M8,2 h1 v2 h-1 z M11,2 h2 v1 h-2 z M10,3 h1 v2 h-1 z M12,4 h1 v2 h-1 z
                                                M8,5 h2 v1 h-2 z M11,5 h1 v2 h-1 z M6,6 h1 v1 h-1 z M8,6 h1 v1 h-1 z M10,6 h1 v1 h-1 z M12,6 h1 v1 h-1 z
                                                M0,8 h2 v1 h-2 z M3,8 h2 v1 h-2 z M6,8 h1 v2 h-1 z M8,8 h2 v1 h-2 z M11,8 h3 v1 h-3 z M15,8 h2 v1 h-2 z M19,8 h2 v1 h-2 z
                                                M1,9 h1 v2 h-1 z M4,9 h2 v1 h-2 z M9,9 h2 v2 h-2 z M13,9 h2 v1 h-2 z M17,9 h2 v2 h-2 z
                                                M0,10 h1 v2 h-1 z M2,10 h2 v1 h-2 z M6,10 h2 v1 h-2 z M12,10 h1 v2 h-1 z M15,10 h2 v1 h-2 z M20,10 h1 v2 h-1 z
                                                M1,11 h2 v1 h-2 z M5,11 h1 v2 h-1 z M8,11 h1 v2 h-1 z M10,11 h2 v1 h-2 z M14,11 h2 v2 h-2 z M18,11 h2 v1 h-2 z
                                                M0,12 h2 v1 h-2 z M3,12 h2 v1 h-2 z M6,12 h1 v1 h-1 z M9,12 h2 v1 h-2 z M12,12 h2 v1 h-2 z M16,12 h1 v2 h-1 z M19,12 h2 v1 h-2 z
                                                M8,13 h1 v2 h-1 z M11,13 h2 v1 h-2 z M15,13 h1 v1 h-1 z M17,13 h2 v1 h-2 z
                                                M9,14 h2 v1 h-2 z M12,14 h3 v1 h-3 z M16,14 h2 v2 h-2 z M19,14 h2 v1 h-2 z
                                                M8,15 h1 v2 h-1 z M10,15 h2 v2 h-2 z M13,15 h2 v1 h-2 z M18,15 h1 v2 h-1 z
                                                M9,16 h1 v2 h-1 z M12,16 h1 v2 h-1 z M14,16 h2 v2 h-2 z M20,16 h1 v2 h-1 z
                                                M8,17 h1 v1 h-1 z M11,17 h1 v2 h-1 z M17,17 h2 v1 h-2 z
                                                M8,18 h2 v2 h-2 z M12,18 h2 v1 h-2 z M15,18 h2 v2 h-2 z M18,18 h3 v1 h-3 z
                                                M10,19 h2 v2 h-2 z M13,19 h2 v2 h-2 z M17,19 h1 v2 h-1 z M19,19 h2 v2 h-2 z
                                                M8,20 h1 v1 h-1 z M16,20 h1 v1 h-1 z
                                            "/>
                                        </svg>
                                        <div class="qr-mock-caption">Mã QR  — Vietcombank</div>
                                    </div>
                                </div>

                                <!-- THÔNG TIN TÀI KHOẢN NGÂN HÀNG -->
                                <div class="bank-details-list">
                                    <div class="bank-detail-item">
                                        <span>Ngân hàng thụ hưởng</span>
                                        <strong>Vietcombank (VCB)</strong>
                                    </div>
                                    <div class="bank-detail-item">
                                        <span>Số tài khoản</span>
                                        <strong class="tabular-nums">0123456789</strong>
                                    </div>
                                    <div class="bank-detail-item">
                                        <span>Chủ tài khoản</span>
                                        <strong>PHONG KHAM NOI TONG QUAT TH</strong>
                                    </div>
                                    <div class="bank-detail-item">
                                        <span>Số tiền dự kiến</span>
                                        <strong class="tabular-nums bank-detail-amount" id="qrTransferAmount">0 VNĐ</strong>
                                    </div>
                                    <div class="bank-detail-item full-row">
                                        <span>Nội dung chuyển khoản</span>
                                        <strong>{{ $user->HoTen }} - {{ $user->SoDienThoai ?: 'SDT' }} Dat lich kham</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- CỘT PHẢI: THẺ TÓM TẮT PHIẾU HẸN (STICKY) -->
                <aside class="booking-right-col">
                    <div class="summary-ticket-card">
                        <div class="summary-header">
                            <h3>Tóm Tắt Phiếu Hẹn</h3>
                            <span class="badge-booking-type">Đặt trước</span>
                        </div>

                        <ul class="summary-list">
                            <li class="summary-row">
                                <span class="summary-label">Bệnh nhân</span>
                                <span class="summary-val">
                                    {{ $user->HoTen }}
                                    ({{ $benhNhan->MaBenhNhanCode ?? ('BN' . str_pad($benhNhan->MaBenhNhan, 4, '0', STR_PAD_LEFT)) }})
                                </span>
                            </li>
                            <li class="summary-row">
                                <span class="summary-label">Dịch vụ khám</span>
                                <span class="summary-val muted" id="sumService">Chưa chọn dịch vụ</span>
                            </li>
                            <li class="summary-row">
                                <span class="summary-label">Bác sĩ phụ trách</span>
                                <span class="summary-val muted" id="sumDoctor">Chưa chọn bác sĩ</span>
                            </li>
                            <li class="summary-row">
                                <span class="summary-label">Phòng khám</span>
                                <span class="summary-val muted" id="sumRoom">Theo ca trực bác sĩ</span>
                            </li>
                            <li class="summary-row">
                                <span class="summary-label">Thời gian hẹn</span>
                                <span class="summary-val tabular-nums muted" id="sumDateTime">Chưa chọn giờ hẹn</span>
                            </li>
                            <li class="summary-row">
                                <span class="summary-label">Thời lượng dự kiến</span>
                                <span class="summary-val tabular-nums muted" id="sumDuration">---</span>
                            </li>
                            <li class="summary-row">
                                <span class="summary-label">Thanh toán</span>
                                <span class="summary-val" id="sumPaymentMethod">Tiền mặt tại quầy</span>
                            </li>
                        </ul>

                        <div class="summary-total-box">
                            <span class="summary-total-label">Chi phí dự kiến</span>
                            <span class="summary-total-price tabular-nums" id="sumPrice">0 VNĐ</span>
                        </div>

                        <div class="summary-note-box">
                            Chi phí chưa bao gồm thuốc hoặc cận lâm sàng phát sinh (nếu bác sĩ chỉ định).
                        </div>

                        <button type="submit" id="btnSubmitBooking" class="btn-confirm-booking" disabled>
                            Xác Nhận Đặt Lịch Khám
                        </button>
                    </div>
                </aside>

            </div>
        </form>
    </main>

    @include('partials.toast')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const slotsApiUrl = @json(route('benhnhan.dat-lich.slots'));
            const openSchedulesByDoctor = @json($openSchedules);

            // Hidden inputs
            const inputMaDichVu = document.getElementById('inputMaDichVu');
            const inputMaBacSi = document.getElementById('inputMaBacSi');
            const inputMaLichLamViec = document.getElementById('inputMaLichLamViec');
            const inputNgayHen = document.getElementById('inputNgayHen');
            const inputGioHen = document.getElementById('inputGioHen');
            const inputPhuongThuc = document.getElementById('inputPhuongThuc');
            const textareaLyDoKham = document.getElementById('textareaLyDoKham');
            const reasonCharCounter = document.getElementById('reasonCharCounter');
            const btnSubmitBooking = document.getElementById('btnSubmitBooking');

            // Summary elements
            const sumService = document.getElementById('sumService');
            const sumDoctor = document.getElementById('sumDoctor');
            const sumRoom = document.getElementById('sumRoom');
            const sumDateTime = document.getElementById('sumDateTime');
            const sumDuration = document.getElementById('sumDuration');
            const sumPaymentMethod = document.getElementById('sumPaymentMethod');
            const sumPrice = document.getElementById('sumPrice');

            // Stepper indicators
            const step1 = document.getElementById('stepIndicator1');
            const step2 = document.getElementById('stepIndicator2');
            const step3 = document.getElementById('stepIndicator3');

            // State
            const state = {
                serviceId: inputMaDichVu.value || '',
                serviceName: '',
                serviceDuration: 30,
                servicePriceFormatted: '0 VNĐ',
                doctorId: inputMaBacSi.value || '',
                doctorName: '',
                dateValue: inputNgayHen.value || '',
                dateFullLabel: '',
                shiftId: inputMaLichLamViec.value || '',
                roomLabel: '',
                timeValue: inputGioHen.value || '',
                timeLabel: '',
                paymentMethod: inputPhuongThuc.value || 'TienMat',
                paymentLabel: inputPhuongThuc.value === 'ChuyenKhoan' ? 'Chuyển khoản ngân hàng' : 'Tiền mặt tại quầy',
                reasonText: textareaLyDoKham.value.trim()
            };

            // Chọn Phương thức thanh toán (Tiền mặt / Chuyển khoản)
            const paymentCards = document.querySelectorAll('.payment-option-card');
            const bankTransferInfoBox = document.getElementById('bankTransferInfoBox');
            paymentCards.forEach(function (card) {
                card.addEventListener('click', function () {
                    paymentCards.forEach(c => c.classList.remove('selected'));
                    card.classList.add('selected');

                    state.paymentMethod = card.getAttribute('data-method');
                    state.paymentLabel = card.getAttribute('data-label');
                    inputPhuongThuc.value = state.paymentMethod;

                    if (bankTransferInfoBox) {
                        bankTransferInfoBox.style.display = state.paymentMethod === 'ChuyenKhoan' ? 'block' : 'none';
                    }
                    updateSummaryAndValidation();
                });
            });

            // 1. Khởi tạo trạng thái Dịch vụ (hỗ trợ ?dich_vu={id})
            const serviceCards = document.querySelectorAll('.service-item-card');
            serviceCards.forEach(function (card) {
                if (card.classList.contains('selected')) {
                    state.serviceId = card.getAttribute('data-id');
                    state.serviceName = card.getAttribute('data-name');
                    state.serviceDuration = parseInt(card.getAttribute('data-duration') || '30', 10);
                    state.servicePriceFormatted = card.getAttribute('data-price-formatted');
                }

                card.addEventListener('click', function () {
                    serviceCards.forEach(c => c.classList.remove('selected'));
                    card.classList.add('selected');

                    state.serviceId = card.getAttribute('data-id');
                    state.serviceName = card.getAttribute('data-name');
                    state.serviceDuration = parseInt(card.getAttribute('data-duration') || '30', 10);
                    state.servicePriceFormatted = card.getAttribute('data-price-formatted');
                    inputMaDichVu.value = state.serviceId;

                    updateSummaryAndValidation();
                });
            });

            // Tìm nhanh dịch vụ
            const searchInput = document.getElementById('serviceSearchInput');
            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    const q = searchInput.value.trim().toLowerCase();
                    serviceCards.forEach(function (card) {
                        const name = (card.getAttribute('data-name') || '').toLowerCase();
                        card.style.display = name.includes(q) ? 'flex' : 'none';
                    });
                });
            }

            // 2. Chọn Bác sĩ
            const doctorCards = document.querySelectorAll('.doctor-item-card');
            doctorCards.forEach(function (card) {
                if (card.classList.contains('selected')) {
                    state.doctorId = card.getAttribute('data-id');
                    state.doctorName = card.getAttribute('data-name');
                }

                card.addEventListener('click', function () {
                    doctorCards.forEach(c => c.classList.remove('selected'));
                    card.classList.add('selected');

                    state.doctorId = card.getAttribute('data-id');
                    state.doctorName = card.getAttribute('data-name');
                    inputMaBacSi.value = state.doctorId;

                    highlightDoctorOpenDates();
                    loadAvailableSlots();
                    updateSummaryAndValidation();
                });
            });

            // 3. Chọn Ngày khám
            const dateChips = document.querySelectorAll('.date-chip');
            dateChips.forEach(function (chip) {
                if (chip.classList.contains('selected')) {
                    state.dateValue = chip.getAttribute('data-date');
                    state.dateFullLabel = chip.getAttribute('data-full-label');
                }

                chip.addEventListener('click', function () {
                    dateChips.forEach(c => c.classList.remove('selected'));
                    chip.classList.add('selected');

                    state.dateValue = chip.getAttribute('data-date');
                    state.dateFullLabel = chip.getAttribute('data-full-label');
                    inputNgayHen.value = state.dateValue;

                    loadAvailableSlots();
                    updateSummaryAndValidation();
                });
            });

            function highlightDoctorOpenDates() {
                const openDates = openSchedulesByDoctor[state.doctorId] || [];
                dateChips.forEach(function (chip) {
                    const d = chip.getAttribute('data-date');
                    if (openDates.includes(d)) {
                        chip.classList.add('has-schedule');
                    } else {
                        chip.classList.remove('has-schedule');
                    }
                });
            }

            // 4. AJAX tải khung giờ theo Bác sĩ + Ngày hẹn
            const slotsContainer = document.getElementById('slotsContainer');

            async function loadAvailableSlots() {
                state.shiftId = '';
                state.timeValue = '';
                state.timeLabel = '';
                state.roomLabel = '';
                inputMaLichLamViec.value = '';
                inputGioHen.value = '';
                updateSummaryAndValidation();

                if (!state.doctorId || !state.dateValue) {
                    slotsContainer.innerHTML = '<div class="slots-placeholder">Vui lòng chọn <strong>Bác sĩ phụ trách</strong> để xem khung giờ trống.</div>';
                    return;
                }

                slotsContainer.innerHTML = '<div class="slots-placeholder">Đang tải lịch trực và khung giờ trống của bác sĩ...</div>';

                try {
                    const url = `${slotsApiUrl}?ma_bac_si=${encodeURIComponent(state.doctorId)}&ngay_hen=${encodeURIComponent(state.dateValue)}&thoi_luong=${encodeURIComponent(state.serviceDuration)}`;
                    const res = await fetch(url, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();

                    if (!data.shifts || data.shifts.length === 0) {
                        slotsContainer.innerHTML = '<div class="slots-placeholder">Bác sĩ không có ca trực mở hoặc đã kín lịch trong ngày này. Vui lòng chọn ngày khác.</div>';
                        return;
                    }

                    let html = '<div class="shifts-wrapper">';

                    data.shifts.forEach(function (shift) {
                        const groupTitle = shift.nhom_ca === 'sang'
                            ? `Ca Sáng (${shift.khung_gio_ca})`
                            : `Ca Chiều (${shift.khung_gio_ca})`;

                        html += `
                            <div class="shift-box">
                                <div class="shift-box-header">
                                    <div class="shift-title">
                                        <span>🕒 ${groupTitle}</span>
                                        <span class="shift-room-badge">${shift.phong_full}</span>
                                    </div>
                                    <span class="shift-capacity-badge">Còn trống ${shift.so_luong_con_trong}/${shift.so_luong_toi_da} lượt</span>
                                </div>
                                <div class="slots-grid">
                        `;

                        const nowObj = new Date();
                        const pad2 = n => String(n).padStart(2, '0');
                        const localTodayStr = `${nowObj.getFullYear()}-${pad2(nowObj.getMonth() + 1)}-${pad2(nowObj.getDate())}`;
                        const localNowHi = `${pad2(nowObj.getHours())}:${pad2(nowObj.getMinutes())}`;

                        shift.slots.forEach(function (slot) {
                            const isPastLocal = (state.dateValue < localTodayStr) || (state.dateValue === localTodayStr && slot.time_label <= localNowHi);
                            const isSlotAvailable = slot.is_available && !isPastLocal;
                            const disabledAttr = isSlotAvailable ? '' : 'disabled';
                            const titleAttr = isSlotAvailable ? 'Còn trống' : (isPastLocal ? 'Quá giờ hiện tại' : slot.reason);
                            html += `
                                <button
                                    type="button"
                                    class="slot-btn"
                                    ${disabledAttr}
                                    title="${titleAttr}"
                                    data-shift-id="${shift.ma_lich_lam_viec}"
                                    data-room="${shift.phong_full}"
                                    data-time-value="${slot.time_value}"
                                    data-time-label="${slot.time_label}"
                                >
                                    ${slot.time_label}
                                </button>
                            `;
                        });

                        html += `
                                </div>
                            </div>
                        `;
                    });

                    html += '</div>';
                    slotsContainer.innerHTML = html;

                    // Bind click events cho từng nút khung giờ
                    const slotBtns = slotsContainer.querySelectorAll('.slot-btn:not(:disabled)');
                    slotBtns.forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            slotBtns.forEach(b => b.classList.remove('selected'));
                            btn.classList.add('selected');

                            state.shiftId = btn.getAttribute('data-shift-id');
                            state.roomLabel = btn.getAttribute('data-room');
                            state.timeValue = btn.getAttribute('data-time-value');
                            state.timeLabel = btn.getAttribute('data-time-label');

                            inputMaLichLamViec.value = state.shiftId;
                            inputGioHen.value = state.timeValue;

                            updateSummaryAndValidation();
                        });
                    });
                } catch (err) {
                    slotsContainer.innerHTML = '<div class="slots-placeholder">Không thể tải khung giờ khám. Vui lòng thử lại.</div>';
                }
            }

            // 5. Lý do khám & bộ đếm ký tự
            function handleReasonInput() {
                const val = textareaLyDoKham.value;
                state.reasonText = val.trim();
                reasonCharCounter.textContent = `${val.length} / 500 ký tự`;
                updateSummaryAndValidation();
            }

            textareaLyDoKham.addEventListener('input', handleReasonInput);

            // 6. Cập nhật Thẻ Tóm Tắt Phiếu Hẹn & Thanh Tiến Trình 3 Bước real-time
            function updateSummaryAndValidation() {
                // Dịch vụ
                const qrTransferAmount = document.getElementById('qrTransferAmount');
                if (state.serviceId && state.serviceName) {
                    sumService.textContent = state.serviceName;
                    sumService.classList.remove('muted');
                    sumDuration.textContent = `${state.serviceDuration} phút`;
                    sumDuration.classList.remove('muted');
                    sumPrice.textContent = state.servicePriceFormatted;
                    if (qrTransferAmount) qrTransferAmount.textContent = state.servicePriceFormatted;
                } else {
                    sumService.textContent = 'Chưa chọn dịch vụ';
                    sumService.classList.add('muted');
                    sumDuration.textContent = '---';
                    sumDuration.classList.add('muted');
                    sumPrice.textContent = '0 VNĐ';
                    if (qrTransferAmount) qrTransferAmount.textContent = '0 VNĐ';
                }

                // Bác sĩ
                if (state.doctorId && state.doctorName) {
                    sumDoctor.textContent = state.doctorName;
                    sumDoctor.classList.remove('muted');
                } else {
                    sumDoctor.textContent = 'Chưa chọn bác sĩ';
                    sumDoctor.classList.add('muted');
                }

                // Phòng khám
                if (state.roomLabel) {
                    sumRoom.textContent = state.roomLabel;
                    sumRoom.classList.remove('muted');
                } else {
                    sumRoom.textContent = 'Theo ca trực bác sĩ';
                    sumRoom.classList.add('muted');
                }

                // Thời gian hẹn
                if (state.timeLabel && state.dateFullLabel) {
                    sumDateTime.textContent = `${state.timeLabel} • ${state.dateFullLabel}`;
                    sumDateTime.classList.remove('muted');
                } else if (state.dateFullLabel) {
                    sumDateTime.textContent = `Chưa chọn giờ • ${state.dateFullLabel}`;
                    sumDateTime.classList.add('muted');
                } else {
                    sumDateTime.textContent = 'Chưa chọn giờ hẹn';
                    sumDateTime.classList.add('muted');
                }

                if (sumPaymentMethod) {
                    sumPaymentMethod.textContent = state.paymentLabel;
                }

                // Cập nhật trạng thái 3 bước trên thanh tiến trình
                const step1Done = Boolean(state.serviceId && state.doctorId);
                const step2Done = Boolean(step1Done && state.dateValue && state.timeValue && state.shiftId);
                const step3Done = Boolean(step2Done && state.reasonText.length > 0 && state.paymentMethod);

                step1.className = 'step-item ' + (step1Done ? 'completed' : 'active');
                step2.className = 'step-item ' + (step2Done ? 'completed' : (step1Done ? 'active' : ''));
                step3.className = 'step-item ' + (step3Done ? 'completed' : (step2Done ? 'active' : ''));

                // Chỉ bật nút Submit khi đã chọn đủ Dịch vụ, Bác sĩ, Ngày, Giờ và nhập Lý do khám
                btnSubmitBooking.disabled = !step3Done;
            }

            // Khởi chạy lần đầu
            handleReasonInput();
            if (state.doctorId) {
                highlightDoctorOpenDates();
                loadAvailableSlots();
            }
            updateSummaryAndValidation();
        });
    </script>

</body>
</html>
