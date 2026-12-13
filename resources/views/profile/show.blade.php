@php
    $role = auth()->user()->VaiTro ?? 'benhnhan';
    $layout = in_array($role, ['admin', 'bacsi', 'letan', 'benhnhan']) ? $role . '.layout' : 'benhnhan.layout';
    $updateRoute = $role . '.thong-tin.update';
@endphp

@extends($layout)

@section('title', 'Hồ Sơ Của Tôi')

@section('styles')
    @vite(['resources/css/profile.css'])
@endsection

@section('content')
<div class="profile-container">
    <!-- THÔNG TIN HIỆN TẠI CỦA ACTOR -->
    <div class="profile-card">
        <div class="profile-summary-header">
            <div class="profile-avatar-lg">
                {{ strtoupper(substr($user->HoTen ?? 'U', 0, 1)) }}
            </div>
            <div class="profile-name">{{ $user->HoTen ?? 'Người dùng' }}</div>
            <span class="profile-role-badge">
                @switch($role)
                    @case('benhnhan') Bệnh nhân @break
                    @case('bacsi') Bác sĩ Nội khoa @break
                    @case('letan') Nhân viên Lễ tân @break
                    @default Quản trị viên
                @endswitch
            </span>
        </div>

        <div class="profile-summary-body">
            <ul class="profile-info-list">
                @if($role === 'benhnhan' && isset($actorProfile))
                    <li class="profile-info-item">
                        <span class="profile-info-label">Mã bệnh nhân</span>
                        <span class="profile-info-value highlight">
                            {{ $actorProfile->MaBenhNhanCode ?? ('BN' . str_pad($actorProfile->MaBenhNhan, 4, '0', STR_PAD_LEFT)) }}
                        </span>
                    </li>
                @elseif($role === 'bacsi' && isset($actorProfile))
                    <li class="profile-info-item">
                        <span class="profile-info-label">Số giấy phép hành nghề</span>
                        <span class="profile-info-value highlight">{{ $actorProfile->SoGiayPhepHanhNghe ?? 'Chưa cập nhật' }}</span>
                    </li>
                    <li class="profile-info-item">
                        <span class="profile-info-label">Trình độ chuyên môn</span>
                        <span class="profile-info-value">{{ $actorProfile->TrinhDoChuyenMon ?? 'Chưa cập nhật' }}</span>
                    </li>
                    <li class="profile-info-item">
                        <span class="profile-info-label">Kinh nghiệm</span>
                        <span class="profile-info-value">{{ $actorProfile->SoNamKinhNghiem ?? 0 }} năm</span>
                    </li>
                @elseif($role === 'letan' && isset($actorProfile))
                    <li class="profile-info-item">
                        <span class="profile-info-label">Mã nhân viên</span>
                        <span class="profile-info-value highlight">{{ $actorProfile->MaNhanVien ?? ('LT' . str_pad($actorProfile->MaLeTan, 3, '0', STR_PAD_LEFT)) }}</span>
                    </li>
                    <li class="profile-info-item">
                        <span class="profile-info-label">Ngày vào làm</span>
                        <span class="profile-info-value">
                            {{ !empty($actorProfile->NgayVaoLam) ? \Carbon\Carbon::parse($actorProfile->NgayVaoLam)->format('d/m/Y') : 'Chưa cập nhật' }}
                        </span>
                    </li>
                @endif

                <li class="profile-info-item">
                    <span class="profile-info-label">Email</span>
                    <span class="profile-info-value">{{ $user->Email }}</span>
                </li>
                <li class="profile-info-item">
                    <span class="profile-info-label">Số điện thoại</span>
                    <span class="profile-info-value">{{ $user->SoDienThoai ?: 'Chưa cập nhật' }}</span>
                </li>
                <li class="profile-info-item">
                    <span class="profile-info-label">Ngày sinh</span>
                    <span class="profile-info-value">
                        {{ $user->NgaySinh ? \Carbon\Carbon::parse($user->NgaySinh)->format('d/m/Y') : 'Chưa cập nhật' }}
                    </span>
                </li>
                <li class="profile-info-item">
                    <span class="profile-info-label">Giới tính</span>
                    <span class="profile-info-value">{{ $user->GioiTinh ?: 'Chưa cập nhật' }}</span>
                </li>
                <li class="profile-info-item">
                    <span class="profile-info-label">Địa chỉ</span>
                    <span class="profile-info-value">{{ $user->DiaChi ?: 'Chưa cập nhật' }}</span>
                </li>

                @if($role === 'benhnhan' && isset($actorProfile))
                    <li class="profile-info-item">
                        <span class="profile-info-label">Số CCCD</span>
                        <span class="profile-info-value">{{ $actorProfile->CCCD ?: 'Chưa cập nhật' }}</span>
                    </li>
                    <li class="profile-info-item">
                        <span class="profile-info-label">Liên hệ khẩn cấp</span>
                        <span class="profile-info-value">{{ $actorProfile->NguoiLienHeKhanCap ?: 'Chưa cập nhật' }}</span>
                    </li>
                    <li class="profile-info-item">
                        <span class="profile-info-label">Tiền sử bệnh</span>
                        <span class="profile-info-value">{{ $actorProfile->TienSuBenh ?: 'Không có' }}</span>
                    </li>
                    <li class="profile-info-item">
                        <span class="profile-info-label">Dị ứng</span>
                        <span class="profile-info-value danger">{{ $actorProfile->DiUng ?: 'Không có' }}</span>
                    </li>
                @endif
            </ul>
        </div>
    </div>

    <!-- FORM CHỈNH SỬA THÔNG TIN CÁ NHÂN & HỒ SƠ ACTOR -->
    <div class="profile-card">
        <div class="profile-form-header">
            <h3>Thông Tin Hồ Sơ & Chỉnh Sửa</h3>
            <span>Cập nhật thông tin cá nhân của bạn</span>
        </div>

        <div class="profile-form-body">
            <form action="{{ route($updateRoute) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="profile-section-title">1. Thông Tin Cá Nhân</div>
                <div class="profile-form-grid">
                    <div>
                        <label class="form-label" for="HoTen">Họ và tên *</label>
                        <input type="text" id="HoTen" name="HoTen" class="form-control" value="{{ old('HoTen', $user->HoTen) }}" required>
                    </div>

                    <div>
                        <label class="form-label" for="Email">Địa chỉ Email *</label>
                        <input type="email" id="Email" name="Email" class="form-control" value="{{ old('Email', $user->Email) }}" required>
                    </div>

                    <div>
                        <label class="form-label" for="SoDienThoai">Số điện thoại</label>
                        <input type="text" id="SoDienThoai" name="SoDienThoai" class="form-control" value="{{ old('SoDienThoai', $user->SoDienThoai) }}" placeholder="Nhập số điện thoại">
                    </div>

                    <div>
                        <label class="form-label" for="NgaySinh">Ngày sinh</label>
                        <input type="date" id="NgaySinh" name="NgaySinh" class="form-control" value="{{ old('NgaySinh', $user->NgaySinh ? \Carbon\Carbon::parse($user->NgaySinh)->format('Y-m-d') : '') }}">
                    </div>

                    <div>
                        <label class="form-label" for="GioiTinh">Giới tính</label>
                        <select id="GioiTinh" name="GioiTinh" class="form-control">
                            <option value="">-- Chọn giới tính --</option>
                            <option value="Nam" {{ old('GioiTinh', $user->GioiTinh) === 'Nam' ? 'selected' : '' }}>Nam</option>
                            <option value="Nữ" {{ old('GioiTinh', $user->GioiTinh) === 'Nữ' ? 'selected' : '' }}>Nữ</option>
                            <option value="Khác" {{ old('GioiTinh', $user->GioiTinh) === 'Khác' ? 'selected' : '' }}>Khác</option>
                        </select>
                    </div>

                    <div>
                        <label class="form-label" for="DiaChi">Địa chỉ</label>
                        <input type="text" id="DiaChi" name="DiaChi" class="form-control" value="{{ old('DiaChi', $user->DiaChi) }}" placeholder="Nhập địa chỉ liên hệ">
                    </div>
                </div>

                @if($role === 'benhnhan')
                    <div class="profile-section-title">2. Thông Tin Y Tế Bệnh Nhân</div>
                    <div class="profile-form-grid">
                        <div>
                            <label class="form-label" for="CCCD">Số CCCD / CMND</label>
                            <input type="text" id="CCCD" name="CCCD" class="form-control" value="{{ old('CCCD', $actorProfile->CCCD ?? '') }}" placeholder="Nhập số CCCD (12 chữ số)">
                        </div>

                        <div>
                            <label class="form-label" for="NguoiLienHeKhanCap">Người liên hệ khẩn cấp (Tên & SĐT)</label>
                            <input type="text" id="NguoiLienHeKhanCap" name="NguoiLienHeKhanCap" class="form-control" value="{{ old('NguoiLienHeKhanCap', $actorProfile->NguoiLienHeKhanCap ?? '') }}" placeholder="VD: Nguyễn Văn B - 0901234567">
                        </div>

                        <div>
                            <label class="form-label" for="TienSuBenh">Tiền sử bệnh lý</label>
                            <textarea id="TienSuBenh" name="TienSuBenh" class="form-control" placeholder="Ví dụ: Cao huyết áp, tiểu đường... (Ghi Không nếu không có)">{{ old('TienSuBenh', $actorProfile->TienSuBenh ?? '') }}</textarea>
                        </div>

                        <div>
                            <label class="form-label" for="DiUng">Tiền sử dị ứng (thuốc / thực phẩm)</label>
                            <textarea id="DiUng" name="DiUng" class="form-control" placeholder="Ví dụ: Dị ứng kháng sinh Penicillin, hải sản...">{{ old('DiUng', $actorProfile->DiUng ?? '') }}</textarea>
                        </div>
                    </div>
                @elseif($role === 'bacsi')
                    <div class="profile-section-title">2. Hồ Sơ Chuyên Môn Bác Sĩ</div>
                    <div class="profile-form-grid">
                        <div>
                            <label class="form-label" for="SoGiayPhepHanhNghe">Số giấy phép hành nghề</label>
                            <input type="text" id="SoGiayPhepHanhNghe" name="SoGiayPhepHanhNghe" class="form-control" value="{{ old('SoGiayPhepHanhNghe', $actorProfile->SoGiayPhepHanhNghe ?? '') }}">
                        </div>

                        <div>
                            <label class="form-label" for="TrinhDoChuyenMon">Trình độ chuyên môn</label>
                            <input type="text" id="TrinhDoChuyenMon" name="TrinhDoChuyenMon" class="form-control" value="{{ old('TrinhDoChuyenMon', $actorProfile->TrinhDoChuyenMon ?? '') }}" placeholder="VD: Bác sĩ Chuyên khoa I">
                        </div>

                        <div>
                            <label class="form-label" for="SoNamKinhNghiem">Số năm kinh nghiệm</label>
                            <input type="number" id="SoNamKinhNghiem" name="SoNamKinhNghiem" min="0" class="form-control" value="{{ old('SoNamKinhNghiem', $actorProfile->SoNamKinhNghiem ?? 0) }}">
                        </div>

                        <div>
                            <label class="form-label" for="TrangThai">Trạng thái nhận lịch</label>
                            <select id="TrangThai" name="TrangThai" class="form-control">
                                <option value="NhanLich" {{ old('TrangThai', $actorProfile->TrangThai ?? 'NhanLich') === 'NhanLich' ? 'selected' : '' }}>Đang nhận lịch</option>
                                <option value="TamNgung" {{ old('TrangThai', $actorProfile->TrangThai ?? '') === 'TamNgung' ? 'selected' : '' }}>Tạm ngưng</option>
                            </select>
                        </div>

                        <div class="form-group-full">
                            <label class="form-label" for="GioiThieu">Giới thiệu chuyên môn</label>
                            <textarea id="GioiThieu" name="GioiThieu" class="form-control" placeholder="Mô tả kinh nghiệm và chuyên môn khám chữa bệnh...">{{ old('GioiThieu', $actorProfile->GioiThieu ?? '') }}</textarea>
                        </div>
                    </div>
                @elseif($role === 'letan')
                    <div class="profile-section-title">2. Thông Tin Nhân Viên Lễ Tân</div>
                    <div class="profile-form-grid">
                        <div>
                            <label class="form-label" for="MaNhanVien">Mã nhân viên</label>
                            <input type="text" id="MaNhanVien" class="form-control" value="{{ $actorProfile->MaNhanVien ?? ('LT' . str_pad($actorProfile->MaLeTan ?? 1, 3, '0', STR_PAD_LEFT)) }}" readonly>
                        </div>

                        <div>
                            <label class="form-label" for="NgayVaoLam">Ngày vào làm</label>
                            <input type="date" id="NgayVaoLam" name="NgayVaoLam" class="form-control" value="{{ old('NgayVaoLam', !empty($actorProfile->NgayVaoLam) ? \Carbon\Carbon::parse($actorProfile->NgayVaoLam)->format('Y-m-d') : '') }}">
                        </div>
                    </div>
                @endif

                <div class="profile-section-title">3. Đổi Mật Khẩu (Bỏ trống nếu không đổi)</div>
                <div class="profile-form-grid">
                    <div>
                        <label class="form-label" for="MatKhau">Mật khẩu mới</label>
                        <input type="password" id="MatKhau" name="MatKhau" class="form-control" placeholder="Tối thiểu 8 ký tự">
                    </div>

                    <div>
                        <label class="form-label" for="MatKhau_confirmation">Xác nhận mật khẩu mới</label>
                        <input type="password" id="MatKhau_confirmation" name="MatKhau_confirmation" class="form-control" placeholder="Nhập lại mật khẩu mới">
                    </div>
                </div>

                <div class="profile-form-actions">
                    <button type="submit" class="btn-save-profile">Lưu Thay Đổi Hồ Sơ</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
