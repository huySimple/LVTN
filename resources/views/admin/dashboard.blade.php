@extends('admin.layout')

@section('title', 'Bảng Điều Khiển Tổng Quan')

@section('styles')
    @vite(['resources/css/admin/dashboard.css'])
@endsection

@section('content')

    <!-- HERO BANNER -->
    <div class="dashboard-hero">
        <div class="hero-text">
            <h2>Xin chào, {{ Auth::user()->HoTen ?? 'Quản Trị Viên' }} 👋</h2>
            <p>Chào mừng bạn trở lại Trung tâm Quản trị Phòng khám TH. Theo dõi toàn diện hoạt động thăm khám, nhân sự và quản lý phòng khám nội tổng quát.</p>
        </div>
        <div>
            <div class="hero-badge-date">
                <span>🗓️</span> {{ \Carbon\Carbon::now()->locale('vi')->translatedFormat('l, d/m/Y') }}
            </div>
        </div>
    </div>

    <!-- 4 PRIMARY METRIC CARDS -->
    <div class="stats-grid">
        <!-- BỆNH NHÂN -->
        <div class="stat-card">
            <div class="stat-details">
                <div class="stat-title">Tổng Bệnh Nhân</div>
                <div class="stat-value">{{ number_format($tongBenhNhan) }}</div>
                <div class="stat-sub">Hồ sơ bệnh nhân đăng ký</div>
            </div>
            <div class="stat-icon icon-blue">🧑‍🤝‍🧑</div>
        </div>

        <!-- BÁC SĨ & LỄ TÂN -->
        <div class="stat-card">
            <div class="stat-details">
                <div class="stat-title">Đội Ngũ Bác Sĩ</div>
                <div class="stat-value">{{ number_format($tongBacSi) }}</div>
                <div class="stat-sub">{{ number_format($tongLeTan) }} nhân viên lễ tân hỗ trợ</div>
            </div>
            <div class="stat-icon icon-teal">👨‍⚕️</div>
        </div>

        <!-- LỊCH HẸN KHÁM -->
        <div class="stat-card">
            <div class="stat-details">
                <div class="stat-title">Tổng Lịch Hẹn</div>
                <div class="stat-value">{{ number_format($tongLichHen) }}</div>
                <div class="stat-sub">{{ $lichHenChoXacNhan }} lịch đang chờ duyệt</div>
            </div>
            <div class="stat-icon icon-purple">📅</div>
        </div>

        <!-- DOANH THU KHÁM -->
        <div class="stat-card">
            <div class="stat-details">
                <div class="stat-title">Tổng Doanh Thu</div>
                <div class="stat-value">{{ number_format($tongDoanhThu) }} <small style="font-size:16px;">đ</small></div>
                <div class="stat-sub">Tháng này: {{ number_format($doanhThuThangNay) }} đ</div>
            </div>
            <div class="stat-icon icon-emerald">💳</div>
        </div>
    </div>

    <!-- APPOINTMENT STATUS PROGRESS BAR -->
    <div class="status-counter-bar">
        <div class="status-item">
            <div class="status-dot dot-warning"></div>
            <div class="status-text">
                <div class="status-label">Chờ xác nhận</div>
                <div class="status-count">{{ $lichHenChoXacNhan }}</div>
            </div>
        </div>

        <div class="status-item">
            <div class="status-dot dot-info"></div>
            <div class="status-text">
                <div class="status-label">Đã xác nhận</div>
                <div class="status-count">{{ $lichHenDaXacNhan }}</div>
            </div>
        </div>

        <div class="status-item">
            <div class="status-dot dot-success"></div>
            <div class="status-text">
                <div class="status-label">Đã hoàn thành</div>
                <div class="status-count">{{ $lichHenHoanThanh }}</div>
            </div>
        </div>

        <div class="status-item">
            <div class="status-dot dot-danger"></div>
            <div class="status-text">
                <div class="status-label">Đã hủy</div>
                <div class="status-count">{{ $lichHenDaHuy }}</div>
            </div>
        </div>

        <div class="status-item">
            <span style="font-size: 20px;">💊</span>
            <div class="status-text">
                <div class="status-label">Thuốc trong kho</div>
                <div class="status-count">{{ $tongThuoc }} loại <small style="font-size:11px; color:#ef4444;">({{ $thuocSapHet }} sắp hết)</small></div>
            </div>
        </div>

        <div class="status-item">
            <span style="font-size: 20px;">🩺</span>
            <div class="status-text">
                <div class="status-label">Dịch vụ khám</div>
                <div class="status-count">{{ $tongDichVu }} gói dịch vụ</div>
            </div>
        </div>
    </div>

    <!-- MAIN TWO COLUMNS -->
    <div class="dashboard-layout">
        <!-- COLUMN LEFT (70%) -->
        <div class="layout-main">

            <!-- LỊCH HẸN KHÁM MỚI NHẤT -->
            <div class="content-card">
                <div class="card-header-flex">
                    <h3 class="card-title">
                        <span>📋</span> Lịch Hẹn Khám Gần Đây
                    </h3>
                    <a href="{{ route('admin.lich-hen.index') }}" class="card-action-link">Xem tất cả →</a>
                </div>

                <div class="table-container">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Mã phiếu</th>
                                <th>Bệnh nhân</th>
                                <th>Bác sĩ</th>
                                <th>Dịch vụ</th>
                                <th>Thời gian hẹn</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lichHenMoiNhat as $lich)
                                <tr>
                                    <td>
                                        <strong>{{ $lich->MaPhieuHen ?? ('#'.$lich->MaLichHen) }}</strong>
                                    </td>
                                    <td>
                                        <div><strong>{{ $lich->benhnhan->user->HoTen ?? 'Bệnh nhân' }}</strong></div>
                                        <div style="font-size:11px; color:#64748b;">{{ $lich->benhnhan->user->SoDienThoai ?? '---' }}</div>
                                    </td>
                                    <td>
                                        {{ $lich->bacsi->user->HoTen ?? 'Chưa chỉ định' }}
                                    </td>
                                    <td>
                                        {{ $lich->dichvu->TenDichVu ?? 'Khám tổng quát' }}
                                    </td>
                                    <td>
                                        <div>{{ \Carbon\Carbon::parse($lich->NgayHen)->format('d/m/Y') }}</div>
                                        <div style="font-size:11px; color:#64748b;">{{ substr($lich->GioHen, 0, 5) }}</div>
                                    </td>
                                    <td>
                                        @switch($lich->TrangThai)
                                            @case('ChoXacNhan')
                                                <span class="badge badge-warning">Chờ xác nhận</span>
                                                @break
                                            @case('DaXacNhan')
                                                <span class="badge badge-info">Đã xác nhận</span>
                                                @break
                                            @case('HoanThanh')
                                                <span class="badge badge-success">Hoàn thành</span>
                                                @break
                                            @case('DaHuy')
                                                <span class="badge badge-danger">Đã hủy</span>
                                                @break
                                            @default
                                                <span class="badge badge-secondary">{{ $lich->TrangThai }}</span>
                                        @endswitch
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #94a3b8; padding: 30px;">
                                        Chưa có lịch hẹn khám nào được ghi nhận.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- BẢNG DỊCH VỤ KHÁM NỘI TỔNG QUÁT -->
            <div class="content-card">
                <div class="card-header-flex">
                    <h3 class="card-title">
                        <span>🩺</span> Dịch Vụ Khám Bệnh Đang Cung Cấp
                    </h3>
                    <a href="{{ route('admin.dich-vu.index') }}" class="card-action-link">Quản lý dịch vụ →</a>
                </div>

                <div class="table-container">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Tên Dịch Vụ</th>
                                <th>Thời Lượng</th>
                                <th>Giá Niêm Yết</th>
                                <th>Trạng Thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($danhSachDichVu as $dv)
                                <tr>
                                    <td>
                                        <strong>{{ $dv->TenDichVu }}</strong>
                                        <div style="font-size:11px; color:#64748b;">{{ $dv->MoTa }}</div>
                                    </td>
                                    <td>{{ $dv->ThoiLuong ?? 30 }} phút</td>
                                    <td><strong style="color:#0284c7;">{{ number_format($dv->GiaTien) }} đ</strong></td>
                                    <td>
                                        @if($dv->TrangThai == 'HoatDong')
                                            <span class="badge badge-success">Đang hoạt động</span>
                                        @else
                                            <span class="badge badge-secondary">Tạm ngừng</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align: center; color: #94a3b8; padding: 25px;">
                                        Chưa có danh mục dịch vụ khám.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- COLUMN RIGHT (30%) -->
        <div class="layout-side">

            <!-- LỐI TẮT TÁC VỤ NHANH -->
            <div class="content-card">
                <div class="card-header-flex">
                    <h3 class="card-title">
                        <span>⚡</span> Lối Tắt Nhanh
                    </h3>
                </div>
                <div class="card-body">
                    <div class="quick-actions-grid">
                        <a href="{{ route('admin.bac-si.index') }}" class="btn-quick">
                            <span class="btn-quick-icon">👨‍⚕️</span>
                            <span>Bác sĩ</span>
                        </a>
                        <a href="{{ route('admin.lich-hen.index') }}" class="btn-quick">
                            <span class="btn-quick-icon">📅</span>
                            <span>Lịch hẹn</span>
                        </a>
                        <a href="{{ route('admin.kho.index') }}" class="btn-quick">
                            <span class="btn-quick-icon">💊</span>
                            <span>Kho thuốc</span>
                        </a>
                        <a href="{{ route('admin.dich-vu.index') }}" class="btn-quick">
                            <span class="btn-quick-icon">🩺</span>
                            <span>Dịch vụ</span>
                        </a>
                        <a href="{{ route('admin.thanh-toan.index') }}" class="btn-quick">
                            <span class="btn-quick-icon">💳</span>
                            <span>Thanh toán</span>
                        </a>
                        <a href="{{ route('admin.luong.index') }}" class="btn-quick">
                            <span class="btn-quick-icon">💰</span>
                            <span>Bảng lương</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- ĐỘI NGŨ BÁC SĨ HIỆN TẠI -->
            <div class="content-card">
                <div class="card-header-flex">
                    <h3 class="card-title">
                        <span>👨‍⚕️</span> Đội Ngũ Bác Sĩ
                    </h3>
                    <a href="{{ route('admin.bac-si.index') }}" class="card-action-link">Chi tiết →</a>
                </div>
                <div class="card-body">
                    @forelse($danhSachBacSi as $bs)
                        <div class="doctor-item">
                            <div class="doctor-avatar">
                                {{ strtoupper(substr($bs->user->HoTen ?? 'BS', 0, 1)) }}
                            </div>
                            <div class="doctor-meta" style="flex:1;">
                                <h4>{{ $bs->user->HoTen ?? 'Bác sĩ' }}</h4>
                                <p>{{ $bs->TrinhDoChuyenMon ?? 'Bác sĩ nội tổng quát' }}</p>
                                <p style="font-size:11px; color:#0284c7; margin-top:2px;">
                                    Kinh nghiệm: {{ $bs->SoNamKinhNghiem ?? 0 }} năm • CCHN: {{ $bs->SoGiayPhepHanhNghe ?? 'N/A' }}
                                </p>
                            </div>
                            <div>
                                <span class="badge badge-success" style="font-size:11px;">Nhận lịch</span>
                            </div>
                        </div>
                    @empty
                        <p style="text-align: center; color: #94a3b8; font-size: 13px; padding: 15px 0;">
                            Chưa có dữ liệu bác sĩ.
                        </p>
                    @endforelse
                </div>
            </div>

            <!-- GIAO DỊCH THANH TOÁN GẦN ĐÂY -->
            <div class="content-card">
                <div class="card-header-flex">
                    <h3 class="card-title">
                        <span>💳</span> Thanh Toán Mới Nhất
                    </h3>
                    <a href="{{ route('admin.thanh-toan.index') }}" class="card-action-link">Tất cả →</a>
                </div>
                <div class="card-body">
                    @forelse($thanhToanMoiNhat as $tt)
                        <div class="payment-item">
                            <div class="payment-info">
                                <h4>{{ $tt->lichhen->benhnhan->user->HoTen ?? 'Bệnh nhân' }}</h4>
                                <p>PT: {{ $tt->PhuongThuc == 'ChuyenKhoan' ? 'Chuyển khoản' : 'Tiền mặt' }}</p>
                            </div>
                            <div>
                                <div class="payment-amount">+{{ number_format($tt->SoTien) }} đ</div>
                                <div style="text-align:right;">
                                    @if($tt->TrangThai == 'DaThanhToan')
                                        <span class="badge badge-success" style="font-size:10px; padding:2px 6px;">Đã thanh toán</span>
                                    @else
                                        <span class="badge badge-warning" style="font-size:10px; padding:2px 6px;">Chờ thanh toán</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="text-align: center; color: #94a3b8; font-size: 13px; padding: 15px 0;">
                            Chưa có giao dịch thanh toán nào.
                        </p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

@endsection

