<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiếp Nhận & Điều Phối Bệnh Nhân - Quầy Lễ Tân Phòng Khám TH</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/letan/tiep-nhan.css'])
</head>
<body>

    <!-- 3.1. SIDEBAR TRÁI (260px cố định, nền trắng đồng bộ) -->
    <aside class="lt-sidebar" id="ltSidebar">
        <a href="{{ route('letan.tiep-nhan') }}" class="lt-sidebar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo Phòng khám TH" style="width: 36px; height: 36px; object-fit: contain; flex-shrink: 0;">
            <div class="lt-brand-text">
                <h1>QUẦY LỄ TÂN</h1>
                <span>Tiếp Đón & Thu Ngân</span>
            </div>
        </a>

        <ul class="lt-sidebar-menu sidebar-menu">
            <li class="lt-menu-label">TIẾP ĐÓN BỆNH NHÂN</li>
            <li class="lt-menu-item">
                <a href="{{ route('letan.tiep-nhan') }}" class="lt-menu-link active">
                    <span>Tiếp Nhận & Check-in</span>
                    <span class="lt-menu-badge">{{ $kpi['cho_den'] }}</span>
                </a>
            </li>
            <li class="lt-menu-item">
                <a href="{{ route('letan.lich-hen.index') }}" class="lt-menu-link">
                    <span>Quản Lý Lịch Hẹn</span>
                </a>
            </li>
            <li class="lt-menu-item">
                <a href="{{ route('letan.benh-nhan.index') }}" class="lt-menu-link">
                    <span>Hồ Sơ Bệnh Nhân</span>
                </a>
            </li>
            <li class="lt-menu-item">
                <a href="{{ route('letan.thanh-toan.index') }}" class="lt-menu-link">
                    <span>Quầy Thu Ngân / Viện Phí</span>
                </a>
            </li>
            <li class="lt-menu-item">
                <a href="{{ route('letan.lich-su-lich-hen.index') }}" class="lt-menu-link">
                    <span>Lịch Sử Lịch Hẹn</span>
                </a>
            </li>
            <li class="lt-menu-item">
                <a href="{{ route('letan.thong-bao.index') }}" class="lt-menu-link">
                    <span>Thông Báo</span>
                </a>
            </li>
            <li class="lt-menu-item">
                <a href="{{ route('letan.thong-tin') }}" class="lt-menu-link">
                    <span>Hồ Sơ Của Tôi</span>
                </a>
            </li>
        </ul>

        <div class="lt-sidebar-footer">
            <div class="lt-user-box">
                <div class="lt-user-avatar">
                    {{ strtoupper(substr(Auth::user()->HoTen ?? 'LT', 0, 1)) }}
                </div>
                <div class="lt-user-meta">
                    <h4>{{ Auth::user()->HoTen ?? 'Nhân viên lễ tân' }}</h4>
                    <p>Ca trực: {{ now()->hour < 12 ? 'Ca Sáng (07:00 - 11:30)' : 'Ca Chiều (13:00 - 17:00)' }}</p>
                </div>
            </div>

            <div class="lt-footer-actions">
                <a href="{{ route('home') }}" class="btn-lt-home">Trang chủ</a>
                <form action="{{ route('logout') }}" method="POST" style="flex:1; margin:0;">
                    @csrf
                    <button type="submit" class="btn-lt-logout">Đăng xuất</button>
                </form>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="lt-main">

        <!-- TOP HEADER (Sticky) -->
        <header class="lt-topbar">
            <div class="lt-topbar-left">
                <button type="button" class="btn-mobile-menu" id="btnToggleSidebar">☰</button>
                <div class="lt-page-title">
                    <h2>Tiếp Nhận & Điều Phối Bệnh Nhân</h2>
                    <div class="lt-live-clock" id="liveClockDisplay">
                        {{ now()->format('d/m/Y - H:i:s') }}
                    </div>
                </div>
            </div>

            <div class="lt-topbar-right">
                <div class="lt-search-box">
                    <input
                        type="text"
                        id="quickSearchInput"
                        class="lt-search-input tabular-nums"
                        placeholder="Tìm Mã phiếu, Họ tên, SĐT, CCCD..."
                    >
                </div>

                <button type="button" class="btn-top-outline" id="btnOpenQrModal">
                    Quét Mã QR Check-in
                </button>

                <button type="button" class="btn-top-primary" id="btnOpenWalkinModal">
                    + Tiếp Nhận Khách Vãng Lai
                </button>
            </div>
        </header>

        <main class="lt-content">

            <!-- 3.2. HÀNG THẺ THỐNG KÊ NHANH (4 KPI CARDS) -->
            <section class="kpi-grid">
                <div class="kpi-card active-filter" data-kpi-filter="all">
                    <div class="kpi-label">Tổng lịch hẹn hôm nay</div>
                    <div class="kpi-value">{{ $kpi['tong'] }}</div>
                    <div class="kpi-sub tabular-nums">
                        <span>Đặt trước: <strong>{{ $kpi['dat_truoc'] }}</strong></span>
                        <span>•</span>
                        <span>Vãng lai: <strong>{{ $kpi['vang_lai'] }}</strong></span>
                    </div>
                </div>

                <div class="kpi-card kpi-waiting" data-kpi-filter="ChoKham">
                    <div class="kpi-label">Đã Check-in / Chờ khám</div>
                    <div class="kpi-value">{{ $kpi['cho_kham'] }}</div>
                    <div class="kpi-sub">Đang chờ bác sĩ gọi vào phòng</div>
                </div>

                <div class="kpi-card kpi-inroom" data-kpi-filter="DangKham">
                    <div class="kpi-label">Đang trong phòng khám</div>
                    <div class="kpi-value">{{ $kpi['dang_kham'] }}</div>
                    <div class="kpi-sub">Đang thăm khám lâm sàng</div>
                </div>

                <div class="kpi-card kpi-done" data-kpi-filter="HoanThanh">
                    <div class="kpi-label">Hoàn thành khám</div>
                    <div class="kpi-value">{{ $kpi['hoan_thanh'] }}</div>
                    <div class="kpi-sub">Đã có kết quả khám & đơn thuốc</div>
                </div>
            </section>

            <!-- 3.3. KHU VỰC LÀM VIỆC CHÍNH (2 CỘT: 65% TRÁI / 35% PHẢI) -->
            <section class="workspace-grid">

                <!-- CỘT TRÁI: BẢNG HÀNG ĐỢI TIẾP NHẬN & LỊCH HẸN -->
                <div class="queue-panel-card">
                    <div class="queue-filter-bar">
                        <div class="status-tabs" id="statusTabGroup">
                            <button type="button" class="status-tab-btn active" data-status="all">
                                <span>Tất cả</span>
                                <span class="tab-count">{{ $kpi['tong'] }}</span>
                            </button>
                            <button type="button" class="status-tab-btn" data-status="cho_den">
                                <span>Chờ đến</span>
                                <span class="tab-count">{{ $kpi['cho_den'] }}</span>
                            </button>
                            <button type="button" class="status-tab-btn" data-status="ChoKham">
                                <span>Chờ khám</span>
                                <span class="tab-count">{{ $kpi['cho_kham'] }}</span>
                            </button>
                            <button type="button" class="status-tab-btn" data-status="DangKham">
                                <span>Đang khám</span>
                                <span class="tab-count">{{ $kpi['dang_kham'] }}</span>
                            </button>
                            <button type="button" class="status-tab-btn" data-status="HoanThanh">
                                <span>Đã xong</span>
                                <span class="tab-count">{{ $kpi['hoan_thanh'] }}</span>
                            </button>
                        </div>

                        <select id="roomDoctorFilter" class="filter-select-room">
                            <option value="">Tất cả Phòng khám / Bác sĩ</option>
                            @foreach($phongKhams as $pk)
                                <option value="phong_{{ $pk->MaPhong }}">{{ $pk->TenPhong }} ({{ $pk->Tang ?? 'Tầng 1' }})</option>
                            @endforeach
                            @foreach($bacSis as $bs)
                                <option value="bacsi_{{ $bs->MaBacSi }}">BS. {{ $bs->user->HoTen ?? 'Bác sĩ' }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="queue-table-wrap">
                        <table class="queue-table">
                            <thead>
                                <tr>
                                    <th>Mã Phiếu / Giờ</th>
                                    <th>Thông Tin Bệnh Nhân</th>
                                    <th>Dịch Vụ & Bác Sĩ</th>
                                    <th>Trạng Thái</th>
                                    <th>Thao Tác Nhanh</th>
                                </tr>
                            </thead>
                            <tbody id="queueTableBody">
                                @forelse($lichHens as $lh)
                                    @php
                                        $bn = $lh->benhnhan;
                                        $bnUser = $bn->user ?? null;
                                        $bs = $lh->bacsi;
                                        $bsUser = $bs->user ?? null;
                                        $dv = $lh->dichvu;
                                        $pk = $lh->phongkham;
                                        $kq = $lh->ketquakham;

                                        $diUngText = trim($bn->DiUng ?? '');
                                        $hasAllergy = !empty($diUngText) && !in_array(mb_strtolower($diUngText, 'UTF-8'), ['không', 'khong', 'không có', 'khong co', 'none']);

                                        $docName = $bsUser->HoTen ?? 'Bác sĩ';
                                        $docParts = explode(' ', trim($docName));
                                        $docInitial = strtoupper(substr(end($docParts), 0, 1));

                                        $statusGroup = in_array($lh->TrangThai, ['ChoXacNhan', 'DaXacNhan']) ? 'cho_den' : $lh->TrangThai;

                                        $rowData = [
                                            'ma_lich_hen' => $lh->MaLichHen,
                                            'ma_phieu_hen' => $lh->MaPhieuHen ?? ('#' . $lh->MaLichHen),
                                            'so_thu_tu' => $lh->SoThuTu ?? '',
                                            'loai_lich_hen' => $lh->LoaiLichHen ?? 'DatTruoc',
                                            'ngay_hen' => \Carbon\Carbon::parse($lh->NgayHen)->format('d/m/Y'),
                                            'gio_hen' => substr($lh->GioHen, 0, 5),
                                            'trang_thai' => $lh->TrangThai,
                                            'ly_do_kham' => $lh->LyDoKham ?? '',
                                            'ma_dich_vu' => $lh->MaDichVu,
                                            'ten_dich_vu' => $dv->TenDichVu ?? 'Khám nội tổng quát',
                                            'ma_bac_si' => $lh->MaBacSi,
                                            'ten_bac_si' => 'BS. ' . $docName,
                                            'ma_phong' => $lh->MaPhong ?? 1,
                                            'ten_phong' => $pk->TenPhong ?? 'Phòng khám 101',
                                            'ho_ten' => $bnUser->HoTen ?? 'Bệnh nhân',
                                            'ma_benh_nhan_code' => $bn->MaBenhNhanCode ?? ('BN' . str_pad($lh->MaBenhNhan, 4, '0', STR_PAD_LEFT)),
                                            'ngay_sinh' => $bnUser && $bnUser->NgaySinh ? \Carbon\Carbon::parse($bnUser->NgaySinh)->format('d/m/Y') : '---',
                                            'gioi_tinh' => $bnUser->GioiTinh ?? '---',
                                            'so_dien_thoai' => $bnUser->SoDienThoai ?? '---',
                                            'cccd' => $bn->CCCD ?? '---',
                                            'di_ung' => $diUngText,
                                            'has_allergy' => $hasAllergy,
                                            'huyet_ap_thu' => $kq->HuyetApTamThu ?? '',
                                            'huyet_ap_truong' => $kq->HuyetApTamTruong ?? '',
                                            'nhip_tim' => $kq->NhipTim ?? '',
                                            'nhiet_do' => $kq->NhietDo ?? '',
                                            'can_nang' => $kq->CanNang ?? '',
                                            'spo2' => $kq->SpO2 ?? '',
                                            'checkin_url' => route('letan.tiep-nhan.checkin', $lh->MaLichHen),
                                            'vaophong_url' => route('letan.tiep-nhan.vao-phong', $lh->MaLichHen),
                                        ];
                                    @endphp
                                    <tr
                                        class="queue-row"
                                        data-id="{{ $lh->MaLichHen }}"
                                        data-status="{{ $lh->TrangThai }}"
                                        data-status-group="{{ $statusGroup }}"
                                        data-phong="phong_{{ $lh->MaPhong }}"
                                        data-bacsi="bacsi_{{ $lh->MaBacSi }}"
                                        data-search="{{ mb_strtolower(($lh->MaPhieuHen ?? '') . ' ' . ($lh->SoThuTu ?? '') . ' ' . ($bnUser->HoTen ?? '') . ' ' . ($bnUser->SoDienThoai ?? '') . ' ' . ($bn->CCCD ?? ''), 'UTF-8') }}"
                                        data-payload='@json($rowData)'
                                    >
                                        <td>
                                            <div class="col-phieu-code">{{ $lh->MaPhieuHen ?? ('#' . $lh->MaLichHen) }}</div>
                                            <div class="col-time">{{ substr($lh->GioHen, 0, 5) }} • {{ \Carbon\Carbon::parse($lh->NgayHen)->format('d/m') }}</div>
                                            @if(!empty($lh->SoThuTu))
                                                <span class="stt-badge">STT: {{ $lh->SoThuTu }}</span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="patient-name-line">
                                                <strong>{{ $bnUser->HoTen ?? 'Bệnh nhân' }}</strong>
                                                @if(($lh->LoaiLichHen ?? 'DatTruoc') === 'VangLai')
                                                    <span class="badge-loai badge-vang-lai">Vãng lai</span>
                                                @else
                                                    <span class="badge-loai badge-dat-truoc">Đặt trước</span>
                                                @endif
                                                @if($hasAllergy)
                                                    <span class="badge-allergy-warn" title="Dị ứng: {{ $diUngText }}">⚠ Dị ứng</span>
                                                @endif
                                            </div>
                                            <div class="patient-sub-line">
                                                {{ $bnUser && $bnUser->NgaySinh ? \Carbon\Carbon::parse($bnUser->NgaySinh)->format('Y') : '---' }}
                                                • {{ $bnUser->GioiTinh ?? '---' }}
                                                • SĐT: {{ $bnUser->SoDienThoai ?? '---' }}
                                            </div>
                                        </td>

                                        <td>
                                            <div class="doc-cell-flex">
                                                @if(!empty($bs->HinhAnh))
                                                    <img src="{{ $bs->HinhAnh }}" alt="{{ $docName }}" class="doc-mini-avatar">
                                                @else
                                                    <div class="doc-mini-avatar">{{ $docInitial }}</div>
                                                @endif
                                                <div>
                                                    <div style="font-weight: 700; color: var(--text-main);">{{ $dv->TenDichVu ?? 'Khám nội tổng quát' }}</div>
                                                    <div class="col-time">{{ $pk->TenPhong ?? 'Phòng khám 101' }} • BS. {{ $docName }}</div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            @switch($lh->TrangThai)
                                                @case('ChoXacNhan')
                                                @case('DaXacNhan')
                                                    <span class="status-pill pill-choden">Chờ đến</span>
                                                    @break
                                                @case('ChoKham')
                                                    <span class="status-pill pill-chokham">Đã Check-in / Chờ khám</span>
                                                    @break
                                                @case('DangKham')
                                                    <span class="status-pill pill-dangkham">Đang khám</span>
                                                    @break
                                                @case('HoanThanh')
                                                    <span class="status-pill pill-hoanthanh">Đã xong</span>
                                                    @break
                                                @case('DaHuy')
                                                    <span class="status-pill pill-dahuy">Đã hủy</span>
                                                    @break
                                                @default
                                                    <span class="status-pill pill-choden">{{ $lh->TrangThai }}</span>
                                            @endswitch
                                        </td>

                                        <td>
                                            @if(in_array($lh->TrangThai, ['ChoXacNhan', 'DaXacNhan']))
                                                <button type="button" class="btn-quick-action btn-qa-checkin js-select-row-btn">
                                                    Check-in
                                                </button>
                                            @elseif($lh->TrangThai === 'ChoKham')
                                                <form action="{{ route('letan.tiep-nhan.vao-phong', $lh->MaLichHen) }}" method="POST" style="margin:0; display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn-quick-action btn-qa-call" onclick="event.stopPropagation();">
                                                        Gọi khám
                                                    </button>
                                                </form>
                                            @else
                                                <button type="button" class="btn-quick-action btn-qa-detail js-select-row-btn">
                                                    Chi tiết
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" style="text-align:center; padding: 36px; color: var(--text-muted);">
                                            Chưa có lịch hẹn nào trong danh sách.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- CỘT PHẢI: BẢNG CHI TIẾT TIẾP NHẬN & PHÂN LUỒNG (STICKY) -->
                <aside class="detail-panel-sticky">
                    <div class="detail-card">
                        <div class="detail-header">
                            <h3>Chi Tiết Tiếp Nhận & Phân Luồng</h3>
                            <span class="status-pill pill-choden" id="detailStatusBadge">Chưa chọn</span>
                        </div>

                        <!-- 1. THÔNG TIN HÀNH CHÍNH -->
                        <div class="admin-info-box">
                            <div class="admin-info-top">
                                <span class="admin-patient-name" id="dtHoTen">Chọn bệnh nhân từ bảng</span>
                                <span class="admin-patient-code tabular-nums" id="dtMaBN">---</span>
                            </div>

                            <div class="admin-meta-grid">
                                <div class="admin-meta-item">
                                    <span>Mã phiếu:</span>
                                    <strong id="dtMaPhieu">---</strong>
                                </div>
                                <div class="admin-meta-item">
                                    <span>Giờ hẹn:</span>
                                    <strong id="dtGioHen">---</strong>
                                </div>
                                <div class="admin-meta-item">
                                    <span>Ngày sinh / GT:</span>
                                    <strong id="dtSinhGT">---</strong>
                                </div>
                                <div class="admin-meta-item">
                                    <span>SĐT:</span>
                                    <strong id="dtSDT">---</strong>
                                </div>
                                <div class="admin-meta-item" style="grid-column: 1 / -1;">
                                    <span>Số CCCD:</span>
                                    <strong id="dtCCCD">---</strong>
                                </div>
                            </div>
                        </div>

                        <!-- HỘP CẢNH BÁO DỊ ỨNG (Chỉ hiển thị khi có dị ứng) -->
                        <div class="allergy-alert-box" id="dtAllergyBox">
                            ⚠ Cảnh báo dị ứng: <span id="dtAllergyText"></span>
                        </div>

                        <!-- FORM CHECK-IN, PHÂN LUỒNG & SINH HIỆU -->
                        <form id="checkinForm" action="#" method="POST">
                            @csrf

                            <div class="detail-section-label">2. Phân Bổ Dịch Vụ, Phòng Khám & STT</div>

                            <div class="form-field">
                                <label for="dtSelectDichVu">Dịch vụ khám</label>
                                <select name="MaDichVu" id="dtSelectDichVu" class="lt-select" required>
                                    @foreach($dichVus as $dv)
                                        <option value="{{ $dv->MaDichVu }}">
                                            {{ $dv->TenDichVu }} ({{ number_format($dv->GiaTien) }}đ)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-field">
                                <label for="dtSelectBacSi">Bác sĩ phụ trách</label>
                                <select name="MaBacSi" id="dtSelectBacSi" class="lt-select" required>
                                    @foreach($bacSis as $bs)
                                        <option value="{{ $bs->MaBacSi }}">
                                            BS. {{ $bs->user->HoTen ?? 'Bác sĩ' }} ({{ $bs->TrinhDoChuyenMon ?? 'Nội khoa' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="room-stt-row">
                                <div class="form-field">
                                    <label for="dtSelectPhong">Phòng khám (Số chờ)</label>
                                    <select name="MaPhong" id="dtSelectPhong" class="lt-select">
                                        @foreach($phongKhams as $pk)
                                            @php
                                                $waitCount = $waitingByRoom[$pk->MaPhong] ?? 0;
                                            @endphp
                                            <option value="{{ $pk->MaPhong }}">
                                                {{ $pk->TenPhong }} (Chờ: {{ $waitCount }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-field">
                                    <label for="dtInputSTT">Số thứ tự (STT)</label>
                                    <input type="text" id="dtInputSTT" class="lt-input tabular-nums" value="Tự cấp" readonly>
                                </div>
                            </div>

                            <div class="detail-section-label">3. Sinh Hiệu Ban Đầu (Lưu vào Bệnh án)</div>

                            <div class="vitals-mini-grid">
                                <div class="vital-input-group" style="grid-column: span 2;">
                                    <label>Huyết áp (mmHg)</label>
                                    <div class="vital-bp-pair">
                                        <input type="number" name="HuyetApTamThu" id="dtHaThu" class="lt-input tabular-nums" placeholder="120">
                                        <span>/</span>
                                        <input type="number" name="HuyetApTamTruong" id="dtHaTruong" class="lt-input tabular-nums" placeholder="80">
                                    </div>
                                </div>

                                <div class="vital-input-group">
                                    <label>Mạch (l/phút)</label>
                                    <input type="number" name="NhipTim" id="dtNhipTim" class="lt-input tabular-nums" placeholder="75">
                                </div>

                                <div class="vital-input-group">
                                    <label>Nhiệt độ (°C)</label>
                                    <input type="number" step="0.1" name="NhietDo" id="dtNhietDo" class="lt-input tabular-nums" placeholder="36.7">
                                </div>

                                <div class="vital-input-group">
                                    <label>Cân nặng (kg)</label>
                                    <input type="number" step="0.1" name="CanNang" id="dtCanNang" class="lt-input tabular-nums" placeholder="60">
                                </div>

                                <div class="vital-input-group">
                                    <label>SpO2 (%)</label>
                                    <input type="number" name="SpO2" id="dtSpO2" class="lt-input tabular-nums" placeholder="99">
                                </div>
                            </div>

                            <div class="form-field">
                                <label for="dtLyDoKham">Triệu chứng / Lý do khám sơ bộ</label>
                                <textarea name="LyDoKham" id="dtLyDoKham" rows="2" class="lt-textarea" placeholder="Ghi chú triệu chứng ban đầu tại quầy tiếp nhận..."></textarea>
                            </div>

                            <div class="detail-action-stack">
                                <button type="submit" id="btnSubmitCheckin" class="btn-checkin-main" disabled>
                                    Xác nhận Check-in & Cấp STT
                                </button>

                                <div class="detail-sub-actions">
                                    <button type="button" id="btnOpenPrintModal" class="btn-print-stt" disabled>
                                        In phiếu thứ tự
                                    </button>
                                    <button type="button" id="btnSendToRoom" class="btn-send-room" disabled>
                                        Chuyển vào phòng khám
                                    </button>
                                </div>
                            </div>
                        </form>

                        <form id="vaoPhongHiddenForm" action="#" method="POST" style="display:none;">
                            @csrf
                        </form>
                    </div>
                </aside>

            </section>
        </main>
    </div>

    <!-- ==========================================================
         3.4. MODAL 1: TIẾP NHẬN KHÁCH VÃNG LAI
    =========================================================== -->
    <div class="lt-modal-backdrop" id="walkinModal">
        <div class="lt-modal-box">
            <div class="lt-modal-header">
                <h3>Tiếp Nhận Khách Vãng Lai (Đăng Ký Nhanh)</h3>
                <button type="button" class="btn-modal-close" data-close-modal="walkinModal">&times;</button>
            </div>

            <form action="{{ route('letan.tiep-nhan.vang-lai') }}" method="POST">
                @csrf
                <div class="lt-modal-body">
                    <div class="existing-patient-hint" id="existingPatientHint"></div>

                    <div class="modal-grid-2">
                        <div>
                            <label class="form-field" style="font-size:12px; font-weight:700;">Số điện thoại *</label>
                            <input type="text" name="SoDienThoai" id="wkSDT" class="lt-input tabular-nums" required placeholder="Nhập SĐT để kiểm tra hồ sơ cũ">
                        </div>

                        <div>
                            <label class="form-field" style="font-size:12px; font-weight:700;">Số CCCD (Tùy chọn)</label>
                            <input type="text" name="CCCD" id="wkCCCD" class="lt-input tabular-nums" placeholder="12 chữ số CCCD">
                        </div>

                        <div>
                            <label class="form-field" style="font-size:12px; font-weight:700;">Họ và tên bệnh nhân *</label>
                            <input type="text" name="HoTen" id="wkHoTen" class="lt-input" required placeholder="Nhập họ tên đầy đủ">
                        </div>

                        <div>
                            <label class="form-field" style="font-size:12px; font-weight:700;">Ngày sinh *</label>
                            <input type="date" name="NgaySinh" id="wkNgaySinh" class="lt-input" value="1990-01-01" required>
                        </div>

                        <div>
                            <label class="form-field" style="font-size:12px; font-weight:700;">Giới tính *</label>
                            <select name="GioiTinh" id="wkGioiTinh" class="lt-select" required>
                                <option value="Nam">Nam</option>
                                <option value="Nữ">Nữ</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-field" style="font-size:12px; font-weight:700;">Tiền sử dị ứng (nếu có)</label>
                            <input type="text" name="DiUng" id="wkDiUng" class="lt-input" placeholder="VD: Dị ứng kháng sinh, hải sản...">
                        </div>

                        <div class="modal-col-full">
                            <label class="form-field" style="font-size:12px; font-weight:700;">Địa chỉ liên hệ</label>
                            <input type="text" name="DiaChi" id="wkDiaChi" class="lt-input" placeholder="Nhập địa chỉ cư trú">
                        </div>

                        <div>
                            <label class="form-field" style="font-size:12px; font-weight:700;">Gói dịch vụ khám *</label>
                            <select name="MaDichVu" class="lt-select" required>
                                @foreach($dichVus as $dv)
                                    <option value="{{ $dv->MaDichVu }}">{{ $dv->TenDichVu }} ({{ number_format($dv->GiaTien) }}đ)</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="form-field" style="font-size:12px; font-weight:700;">Bác sĩ khám (Đang mở ca trực) *</label>
                            <select name="MaBacSi" class="lt-select" required>
                                @foreach($bacSis as $bs)
                                    <option value="{{ $bs->MaBacSi }}">BS. {{ $bs->user->HoTen ?? 'Bác sĩ' }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="modal-col-full">
                            <label class="form-field" style="font-size:12px; font-weight:700;">Phòng khám chỉ định</label>
                            <select name="MaPhong" class="lt-select">
                                @foreach($phongKhams as $pk)
                                    <option value="{{ $pk->MaPhong }}">{{ $pk->TenPhong }} ({{ $pk->Tang ?? 'Tầng 1' }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="modal-col-full">
                            <label class="form-field" style="font-size:12px; font-weight:700;">Triệu chứng / Lý do khám *</label>
                            <textarea name="LyDoKham" rows="2" class="lt-textarea" required placeholder="Mô tả triệu chứng khách vãng lai cần khám..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="lt-modal-footer">
                    <button type="button" class="btn-print-stt" data-close-modal="walkinModal">Đóng</button>
                    <button type="submit" class="btn-top-primary">Tiếp Nhận & Cấp STT Ngay</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ==========================================================
         3.4. MODAL 2: QUÉT MÃ QR / TRA CỨU NHANH PHIẾU HẸN
    =========================================================== -->
    <div class="lt-modal-backdrop" id="qrModal">
        <div class="lt-modal-box modal-sm">
            <div class="lt-modal-header">
                <h3>Quét Mã QR / Tra Cứu Phiếu Hẹn</h3>
                <button type="button" class="btn-modal-close" data-close-modal="qrModal">&times;</button>
            </div>

            <div class="lt-modal-body">
                <p style="font-size:13px; color:var(--text-muted); margin-bottom:12px;">
                    Đưa máy quét Barcode/QR vào ô bên dưới hoặc nhập mã phiếu hẹn (VD: <strong>PH001</strong>) rồi nhấn Enter:
                </p>

                <div style="display:flex; gap:8px; margin-bottom:14px;">
                    <input
                        type="text"
                        id="qrCodeInput"
                        class="lt-input tabular-nums"
                        placeholder="Nhập mã phiếu hẹn (VD: PH001)..."
                    >
                    <button type="button" id="btnQrLookup" class="btn-top-primary">Tìm</button>
                </div>

                <div id="qrResultBox" style="display:none; background:var(--bg-body); border:1px solid var(--border-color); border-radius:10px; padding:14px; font-size:13px;"></div>
            </div>

            <div class="lt-modal-footer">
                <button type="button" class="btn-print-stt" data-close-modal="qrModal">Đóng</button>
            </div>
        </div>
    </div>

    <!-- ==========================================================
         3.4. MODAL 3: IN PHIẾU SỐ THỨ TỰ KHỔ NHIỆT 80MM
    =========================================================== -->
    <div class="lt-modal-backdrop" id="printTicketModal">
        <div class="lt-modal-box modal-sm">
            <div class="lt-modal-header">
                <h3>Xem Trước Phiếu Số Thứ Tự (80mm)</h3>
                <button type="button" class="btn-modal-close" data-close-modal="printTicketModal">&times;</button>
            </div>

            <div class="lt-modal-body">
                <div class="thermal-ticket-preview" id="printTicketArea">
                    <div class="ticket-clinic-name">PHÒNG KHÁM NỘI TỔNG QUÁT TH</div>
                    <div class="ticket-sub">ĐC: TP. Hồ Chí Minh • Hotline: 0901.111.111</div>

                    <div class="ticket-stt-label">SỐ THỨ TỰ KHÁM BỆNH</div>
                    <div class="ticket-stt-number" id="tkSTT">A001</div>
                    <div class="ticket-room-name" id="tkRoom">Phòng khám Nội 101</div>

                    <div class="ticket-meta-table">
                        <div class="ticket-meta-row">
                            <span>Mã phiếu hẹn:</span>
                            <strong class="tabular-nums" id="tkPhieu">PH001</strong>
                        </div>
                        <div class="ticket-meta-row">
                            <span>Bệnh nhân:</span>
                            <strong id="tkPatient">Lê Văn Minh</strong>
                        </div>
                        <div class="ticket-meta-row">
                            <span>Bác sĩ khám:</span>
                            <strong id="tkDoctor">BS. Trần Văn An</strong>
                        </div>
                        <div class="ticket-meta-row">
                            <span>Dịch vụ:</span>
                            <strong id="tkService">Khám nội tổng quát</strong>
                        </div>
                        <div class="ticket-meta-row">
                            <span>Giờ cấp số:</span>
                            <strong class="tabular-nums" id="tkTime">{{ now()->format('H:i - d/m/Y') }}</strong>
                        </div>
                    </div>

                    <div class="ticket-footer-note">
                        Quý khách vui lòng giữ phiếu và chờ gọi số tại cửa phòng khám. Xin cảm ơn!
                    </div>
                </div>
            </div>

            <div class="lt-modal-footer">
                <button type="button" class="btn-print-stt" data-close-modal="printTicketModal">Đóng</button>
                <button type="button" class="btn-top-primary" onclick="window.print();">In Phiếu Ngay</button>
            </div>
        </div>
    </div>

    @include('partials.toast')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const existingPatients = @json($existingPatients);
            const lookupApiUrl = @json(route('letan.tiep-nhan.lookup'));
            const preselectedId = @json(request()->query('selected'));

            // 1. Live Clock
            const clockEl = document.getElementById('liveClockDisplay');
            setInterval(function () {
                const now = new Date();
                const pad = n => String(n).padStart(2, '0');
                if (clockEl) {
                    clockEl.textContent = `${pad(now.getDate())}/${pad(now.getMonth() + 1)}/${now.getFullYear()} - ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
                }
            }, 1000);

            // Mobile sidebar toggle
            const btnToggleSidebar = document.getElementById('btnToggleSidebar');
            const ltSidebar = document.getElementById('ltSidebar');
            if (btnToggleSidebar && ltSidebar) {
                btnToggleSidebar.addEventListener('click', function () {
                    ltSidebar.classList.toggle('open');
                });
            }

            // 2. Filtering (Search + Status Tabs + KPI Cards + Room/Doctor dropdown)
            const rows = document.querySelectorAll('.queue-row');
            const statusTabBtns = document.querySelectorAll('.status-tab-btn');
            const kpiCards = document.querySelectorAll('.kpi-card');
            const roomDoctorFilter = document.getElementById('roomDoctorFilter');
            const quickSearchInput = document.getElementById('quickSearchInput');

            let activeStatusFilter = 'all';

            function applyFilters() {
                const q = (quickSearchInput.value || '').trim().toLowerCase();
                const roomDocVal = roomDoctorFilter.value;

                rows.forEach(function (row) {
                    const rowStatus = row.getAttribute('data-status');
                    const rowGroup = row.getAttribute('data-status-group');
                    const rowPhong = row.getAttribute('data-phong');
                    const rowBacSi = row.getAttribute('data-bacsi');
                    const rowSearch = row.getAttribute('data-search') || '';

                    let matchStatus = true;
                    if (activeStatusFilter === 'cho_den') {
                        matchStatus = (rowGroup === 'cho_den');
                    } else if (activeStatusFilter !== 'all') {
                        matchStatus = (rowStatus === activeStatusFilter);
                    }

                    let matchRoomDoc = true;
                    if (roomDocVal) {
                        matchRoomDoc = (rowPhong === roomDocVal || rowBacSi === roomDocVal);
                    }

                    let matchSearch = true;
                    if (q) {
                        matchSearch = rowSearch.includes(q);
                    }

                    row.style.display = (matchStatus && matchRoomDoc && matchSearch) ? '' : 'none';
                });
            }

            statusTabBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    statusTabBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    activeStatusFilter = btn.getAttribute('data-status');

                    kpiCards.forEach(k => {
                        k.classList.toggle('active-filter', k.getAttribute('data-kpi-filter') === activeStatusFilter);
                    });
                    applyFilters();
                });
            });

            kpiCards.forEach(function (card) {
                card.addEventListener('click', function () {
                    const targetStatus = card.getAttribute('data-kpi-filter') || 'all';
                    activeStatusFilter = targetStatus;
                    kpiCards.forEach(k => k.classList.remove('active-filter'));
                    card.classList.add('active-filter');

                    statusTabBtns.forEach(b => {
                        b.classList.toggle('active', b.getAttribute('data-status') === targetStatus);
                    });
                    applyFilters();
                });
            });

            const sidebarFilterWaitingBtn = document.getElementById('sidebarFilterWaitingBtn');
            if (sidebarFilterWaitingBtn) {
                sidebarFilterWaitingBtn.addEventListener('click', function () {
                    const waitingTab = document.querySelector('.status-tab-btn[data-status="ChoKham"]');
                    if (waitingTab) waitingTab.click();
                });
            }

            if (roomDoctorFilter) roomDoctorFilter.addEventListener('change', applyFilters);
            if (quickSearchInput) quickSearchInput.addEventListener('input', applyFilters);

            // 3. Row Selection -> Populate Right Panel
            const checkinForm = document.getElementById('checkinForm');
            const vaoPhongHiddenForm = document.getElementById('vaoPhongHiddenForm');
            const btnSubmitCheckin = document.getElementById('btnSubmitCheckin');
            const btnOpenPrintModal = document.getElementById('btnOpenPrintModal');
            const btnSendToRoom = document.getElementById('btnSendToRoom');
            const detailStatusBadge = document.getElementById('detailStatusBadge');
            const dtAllergyBox = document.getElementById('dtAllergyBox');
            const dtAllergyText = document.getElementById('dtAllergyText');

            let currentSelectedPayload = null;

            function selectRow(row) {
                rows.forEach(r => r.classList.remove('selected-row'));
                row.classList.add('selected-row');

                const detailCardEl = document.querySelector('.detail-card');
                if (detailCardEl) {
                    detailCardEl.scrollTop = 0;
                }

                const payload = JSON.parse(row.getAttribute('data-payload'));
                currentSelectedPayload = payload;

                document.getElementById('dtHoTen').textContent = payload.ho_ten;
                document.getElementById('dtMaBN').textContent = payload.ma_benh_nhan_code;
                document.getElementById('dtMaPhieu').textContent = payload.ma_phieu_hen;
                document.getElementById('dtGioHen').textContent = `${payload.gio_hen} (${payload.ngay_hen})`;
                document.getElementById('dtSinhGT').textContent = `${payload.ngay_sinh} / ${payload.gioi_tinh}`;
                document.getElementById('dtSDT').textContent = payload.so_dien_thoai;
                document.getElementById('dtCCCD').textContent = payload.cccd;

                // Status badge
                const statusLabels = {
                    'ChoXacNhan': ['Chờ đến', 'pill-choden'],
                    'DaXacNhan': ['Chờ đến', 'pill-choden'],
                    'ChoKham': ['Chờ khám', 'pill-chokham'],
                    'DangKham': ['Đang khám', 'pill-dangkham'],
                    'HoanThanh': ['Đã xong', 'pill-hoanthanh'],
                    'DaHuy': ['Đã hủy', 'pill-dahuy']
                };
                const stInfo = statusLabels[payload.trang_thai] || [payload.trang_thai, 'pill-choden'];
                detailStatusBadge.textContent = stInfo[0];
                detailStatusBadge.className = 'status-pill ' + stInfo[1];

                // Allergy box
                if (payload.has_allergy) {
                    dtAllergyBox.style.display = 'block';
                    dtAllergyText.textContent = payload.di_ung;
                } else {
                    dtAllergyBox.style.display = 'none';
                }

                // Form inputs
                if (payload.ma_dich_vu) document.getElementById('dtSelectDichVu').value = payload.ma_dich_vu;
                if (payload.ma_bac_si) document.getElementById('dtSelectBacSi').value = payload.ma_bac_si;
                if (payload.ma_phong) document.getElementById('dtSelectPhong').value = payload.ma_phong;
                document.getElementById('dtInputSTT').value = payload.so_thu_tu || 'Tự cấp khi Check-in';

                document.getElementById('dtHaThu').value = payload.huyet_ap_thu || 120;
                document.getElementById('dtHaTruong').value = payload.huyet_ap_truong || 80;
                document.getElementById('dtNhipTim').value = payload.nhip_tim || 75;
                document.getElementById('dtNhietDo').value = payload.nhiet_do || 36.7;
                document.getElementById('dtCanNang').value = payload.can_nang || 60;
                document.getElementById('dtSpO2').value = payload.spo2 || 99;
                document.getElementById('dtLyDoKham').value = payload.ly_do_kham || '';

                checkinForm.action = payload.checkin_url;
                vaoPhongHiddenForm.action = payload.vaophong_url;

                btnSubmitCheckin.disabled = false;
                btnOpenPrintModal.disabled = false;
                btnSendToRoom.disabled = (payload.trang_thai === 'HoanThanh' || payload.trang_thai === 'DaHuy');

                // Update print ticket preview
                document.getElementById('tkSTT').textContent = payload.so_thu_tu || 'A001';
                document.getElementById('tkRoom').textContent = payload.ten_phong;
                document.getElementById('tkPhieu').textContent = payload.ma_phieu_hen;
                document.getElementById('tkPatient').textContent = payload.ho_ten;
                document.getElementById('tkDoctor').textContent = payload.ten_bac_si;
                document.getElementById('tkService').textContent = payload.ten_dich_vu;
            }

            rows.forEach(function (row) {
                row.addEventListener('click', function () {
                    selectRow(row);
                });
            });

            if (preselectedId) {
                const targetRow = document.querySelector(`.queue-row[data-id="${preselectedId}"]`);
                if (targetRow) selectRow(targetRow);
            } else if (rows.length > 0) {
                selectRow(rows[0]);
            }

            if (btnSendToRoom) {
                btnSendToRoom.addEventListener('click', function () {
                    if (currentSelectedPayload && vaoPhongHiddenForm.action !== '#') {
                        vaoPhongHiddenForm.submit();
                    }
                });
            }

            // 4. Modals Open / Close
            function openModal(id) {
                const m = document.getElementById(id);
                if (m) m.classList.add('open');
            }

            function closeModal(id) {
                const m = document.getElementById(id);
                if (m) m.classList.remove('open');
            }

            document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    closeModal(btn.getAttribute('data-close-modal'));
                });
            });

            document.getElementById('btnOpenWalkinModal')?.addEventListener('click', () => openModal('walkinModal'));
            document.getElementById('sidebarOpenWalkinBtn')?.addEventListener('click', () => openModal('walkinModal'));
            document.getElementById('btnOpenPrintModal')?.addEventListener('click', () => openModal('printTicketModal'));
            document.getElementById('btnOpenQrModal')?.addEventListener('click', function () {
                openModal('qrModal');
                setTimeout(() => document.getElementById('qrCodeInput')?.focus(), 100);
            });

            // 5. Walk-in Auto-suggest Existing Patient by Phone or CCCD
            const wkSDT = document.getElementById('wkSDT');
            const wkCCCD = document.getElementById('wkCCCD');
            const hintBox = document.getElementById('existingPatientHint');

            function checkDuplicateWalkinPatient() {
                const sdtVal = (wkSDT.value || '').trim();
                const cccdVal = (wkCCCD.value || '').trim();

                const found = existingPatients.find(p =>
                    (sdtVal.length >= 9 && p.so_dien_thoai === sdtVal) ||
                    (cccdVal.length >= 9 && p.cccd === cccdVal)
                );

                if (found) {
                    hintBox.style.display = 'block';
                    hintBox.textContent = `Đã tìm thấy hồ sơ bệnh nhân cũ: ${found.ho_ten} (${found.ma_code}). Hệ thống đã tự động điền thông tin để tránh tạo trùng hồ sơ.`;
                    document.getElementById('wkHoTen').value = found.ho_ten;
                    if (found.ngay_sinh) document.getElementById('wkNgaySinh').value = found.ngay_sinh;
                    if (found.gioi_tinh) document.getElementById('wkGioiTinh').value = found.gioi_tinh;
                    if (found.dia_chi) document.getElementById('wkDiaChi').value = found.dia_chi;
                    if (found.di_ung) document.getElementById('wkDiUng').value = found.di_ung;
                    if (found.cccd && !wkCCCD.value) wkCCCD.value = found.cccd;
                } else {
                    hintBox.style.display = 'none';
                }
            }

            wkSDT?.addEventListener('input', checkDuplicateWalkinPatient);
            wkCCCD?.addEventListener('input', checkDuplicateWalkinPatient);

            // 6. QR / MaPhieuHen Lookup Modal (Supports Barcode/QR USB Enter)
            const qrCodeInput = document.getElementById('qrCodeInput');
            const btnQrLookup = document.getElementById('btnQrLookup');
            const qrResultBox = document.getElementById('qrResultBox');

            async function performQrLookup() {
                const code = (qrCodeInput.value || '').trim();
                if (!code) return;

                qrResultBox.style.display = 'block';
                qrResultBox.innerHTML = 'Đang tra cứu mã phiếu hẹn...';

                try {
                    const res = await fetch(`${lookupApiUrl}?ma_phieu=${encodeURIComponent(code)}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();

                    if (!data.found) {
                        qrResultBox.innerHTML = `<div style="color:#be123c; font-weight:600;">${data.message}</div>`;
                        return;
                    }

                    const lh = data.lich_hen;
                    qrResultBox.innerHTML = `
                        <div style="margin-bottom:10px;">
                            <div style="font-weight:800; font-size:15px; color:var(--primary);">${lh.ma_phieu_hen} — ${lh.ho_ten}</div>
                            <div style="color:var(--text-muted); font-size:12px;">SĐT: ${lh.so_dien_thoai} • Giờ hẹn: ${lh.gio_hen} (${lh.ngay_hen})</div>
                            <div style="margin-top:4px; font-weight:600;">${lh.dich_vu} — BS. ${lh.bac_si} (${lh.ten_phong})</div>
                        </div>
                        <button type="button" id="btnQrOneTouchSelect" class="btn-checkin-main" style="padding:9px 14px; font-size:13px;">
                            Chọn & Mở Hồ Sơ Check-in Ngay
                        </button>
                    `;

                    document.getElementById('btnQrOneTouchSelect')?.addEventListener('click', function () {
                        const targetRow = document.querySelector(`.queue-row[data-id="${lh.ma_lich_hen}"]`);
                        if (targetRow) {
                            selectRow(targetRow);
                            closeModal('qrModal');
                            targetRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    });
                } catch (e) {
                    qrResultBox.innerHTML = '<div style="color:#be123c;">Lỗi kết nối khi tra cứu phiếu hẹn.</div>';
                }
            }

            btnQrLookup?.addEventListener('click', performQrLookup);
            qrCodeInput?.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    performQrLookup();
                }
            });
        });
    </script>

</body>
</html>
