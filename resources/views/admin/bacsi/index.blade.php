@extends('admin.layout')

@section('title', 'Quản Lý Bác Sĩ')

@section('styles')
    @vite(['resources/css/admin/bacsi.css'])
@endsection

@section('content')

<div class="crud-form-card">
    <div class="crud-form-header">
        <h4 id="crudFormTitle">Thêm Bác Sĩ Mới</h4>
    </div>
    <div class="crud-form-body">
        <form id="crudForm" action="{{ route('admin.bac-si.store') }}" method="POST" data-store-url="{{ route('admin.bac-si.store') }}">
            @csrf
            <input type="hidden" name="_method" id="crudMethod" value="POST">

            <div class="crud-grid">
                <div>
                    <label class="crud-label">Họ Và Tên Bác Sĩ *</label>
                    <input type="text" name="HoTen" id="f_HoTen" class="crud-control" required placeholder="VD: BS. Nguyễn Văn A">
                </div>
                <div>
                    <label class="crud-label">Email *</label>
                    <input type="email" name="Email" id="f_Email" class="crud-control" required placeholder="bacsi@phongkham.vn">
                </div>
                <div>
                    <label class="crud-label">Số Điện Thoại</label>
                    <input type="text" name="SoDienThoai" id="f_SoDienThoai" class="crud-control" placeholder="090...">
                </div>
                <div>
                    <label class="crud-label">Số CCHN (Giấy Phép) *</label>
                    <input type="text" name="SoGiayPhepHanhNghe" id="f_SoGiayPhepHanhNghe" class="crud-control" required placeholder="VD: CCHN-00123">
                </div>
                <div>
                    <label class="crud-label">Trình Độ Chuyên Môn</label>
                    <input type="text" name="TrinhDoChuyenMon" id="f_TrinhDoChuyenMon" class="crud-control" value="Bác sĩ Chuyên khoa I">
                </div>
                <div>
                    <label class="crud-label">Kinh Nghiệm (năm)</label>
                    <input type="number" name="SoNamKinhNghiem" id="f_SoNamKinhNghiem" class="crud-control" min="0" value="5">
                </div>
                <div>
                    <label class="crud-label">Phí Khám (VNĐ)</label>
                    <input type="number" name="PhiKham" id="f_PhiKham" class="crud-control" min="0" value="200000">
                </div>
                <div>
                    <label class="crud-label">Trạng Thái *</label>
                    <select name="TrangThai" id="f_TrangThai" class="crud-control">
                        <option value="NhanLich">Nhận lịch</option>
                        <option value="TamNgung">Tạm ngưng</option>
                    </select>
                </div>
                <div>
                    <label class="crud-label" id="lbl_MatKhau">Mật Khẩu Tài Khoản *</label>
                    <input type="password" name="MatKhau" id="f_MatKhau" class="crud-control" required placeholder="Tối thiểu 6 ký tự">
                </div>
            </div>

            <div class="crud-actions">
                <button type="button" id="crudCancelBtn" class="btn-crud-cancel">Hủy chỉnh sửa</button>
                <button type="submit" id="crudSubmitBtn" class="btn-crud-save">Thêm Bác Sĩ</button>
            </div>
        </form>
    </div>
</div>

<div class="admin-page-card">
    <div class="admin-page-header">
        <h3>Danh Sách Bác Sĩ</h3>
        <span class="admin-page-count">Tổng cộng: {{ $bacSis->count() }} bác sĩ</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã BS</th>
                    <th>Họ Và Tên</th>
                    <th>Số CCHN</th>
                    <th>Trình Độ Chuyên Môn</th>
                    <th>Kinh Nghiệm</th>
                    <th>Phí Khám</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bacSis as $bs)
                    <tr>
                        <td class="cell-code">BS{{ str_pad($bs->MaBacSi, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <strong>{{ $bs->user->HoTen ?? 'Chưa cập nhật' }}</strong>
                            <div class="cell-subtext">{{ $bs->user->Email ?? '' }} • {{ $bs->user->SoDienThoai ?? '' }}</div>
                        </td>
                        <td>{{ $bs->SoGiayPhepHanhNghe ?? '---' }}</td>
                        <td>{{ $bs->TrinhDoChuyenMon ?? 'Bác sĩ nội tổng quát' }}</td>
                        <td>{{ $bs->SoNamKinhNghiem ?? 0 }} năm</td>
                        <td class="cell-price">{{ number_format($bs->PhiKham) }} đ</td>
                        <td>
                            <span class="badge-active">
                                {{ $bs->TrangThai == 'NhanLich' ? 'Nhận lịch' : $bs->TrangThai }}
                            </span>
                        </td>
                        <td>
                            <div class="crud-btn-group">
                                <button
                                    type="button"
                                    class="btn-crud-edit"
                                    data-update-url="{{ route('admin.bac-si.update', $bs->MaBacSi) }}"
                                    data-hoten="{{ $bs->user->HoTen ?? '' }}"
                                    data-email="{{ $bs->user->Email ?? '' }}"
                                    data-sodienthoai="{{ $bs->user->SoDienThoai ?? '' }}"
                                    data-cchn="{{ $bs->SoGiayPhepHanhNghe }}"
                                    data-trinhdo="{{ $bs->TrinhDoChuyenMon }}"
                                    data-kinhnghiem="{{ $bs->SoNamKinhNghiem }}"
                                    data-phikham="{{ $bs->PhiKham }}"
                                    data-trangthai="{{ $bs->TrangThai }}"
                                >Sửa</button>

                                <form action="{{ route('admin.bac-si.destroy', $bs->MaBacSi) }}" method="POST" onsubmit="return confirm('Xóa hồ sơ bác sĩ này?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-crud-delete">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-row">Chưa có dữ liệu bác sĩ nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('crudForm');
        const methodInput = document.getElementById('crudMethod');
        const title = document.getElementById('crudFormTitle');
        const submitBtn = document.getElementById('crudSubmitBtn');
        const cancelBtn = document.getElementById('crudCancelBtn');
        const passInput = document.getElementById('f_MatKhau');
        const passLabel = document.getElementById('lbl_MatKhau');

        document.querySelectorAll('.btn-crud-edit').forEach(function (btn) {
            btn.addEventListener('click', function () {
                form.action = btn.getAttribute('data-update-url');
                methodInput.value = 'PUT';
                title.textContent = 'Cập Nhật Thông Tin Bác Sĩ';
                submitBtn.textContent = 'Lưu Cập Nhật';
                cancelBtn.style.display = 'inline-block';
                passInput.required = false;
                passInput.value = '';
                passLabel.textContent = 'Mật Khẩu Mới (Bỏ trống nếu giữ nguyên)';

                document.getElementById('f_HoTen').value = btn.getAttribute('data-hoten') || '';
                document.getElementById('f_Email').value = btn.getAttribute('data-email') || '';
                document.getElementById('f_SoDienThoai').value = btn.getAttribute('data-sodienthoai') || '';
                document.getElementById('f_SoGiayPhepHanhNghe').value = btn.getAttribute('data-cchn') || '';
                document.getElementById('f_TrinhDoChuyenMon').value = btn.getAttribute('data-trinhdo') || '';
                document.getElementById('f_SoNamKinhNghiem').value = btn.getAttribute('data-kinhnghiem') || 0;
                document.getElementById('f_PhiKham').value = btn.getAttribute('data-phikham') || 0;
                document.getElementById('f_TrangThai').value = btn.getAttribute('data-trangthai') || 'NhanLich';
                form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        cancelBtn.addEventListener('click', function () {
            form.reset();
            form.action = form.getAttribute('data-store-url');
            methodInput.value = 'POST';
            title.textContent = 'Thêm Bác Sĩ Mới';
            submitBtn.textContent = 'Thêm Bác Sĩ';
            cancelBtn.style.display = 'none';
            passInput.required = true;
            passLabel.textContent = 'Mật Khẩu Tài Khoản *';
        });
    });
</script>
@endsection
