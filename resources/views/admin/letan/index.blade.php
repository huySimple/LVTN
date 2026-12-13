@extends('admin.layout')

@section('title', 'Quản Lý Lễ Tân')

@section('styles')
    @vite(['resources/css/admin/letan.css'])
@endsection

@section('content')

<div class="crud-form-card">
    <div class="crud-form-header">
        <h4 id="crudFormTitle">Thêm Nhân Viên Lễ Tân Mới</h4>
    </div>
    <div class="crud-form-body">
        <form id="crudForm" action="{{ route('admin.le-tan.store') }}" method="POST" data-store-url="{{ route('admin.le-tan.store') }}">
            @csrf
            <input type="hidden" name="_method" id="crudMethod" value="POST">

            <div class="crud-grid">
                <div>
                    <label class="crud-label">Họ Và Tên Lễ Tân *</label>
                    <input type="text" name="HoTen" id="f_HoTen" class="crud-control" required placeholder="Nhập họ tên">
                </div>
                <div>
                    <label class="crud-label">Email *</label>
                    <input type="email" name="Email" id="f_Email" class="crud-control" required placeholder="letan@phongkham.vn">
                </div>
                <div>
                    <label class="crud-label">Số Điện Thoại</label>
                    <input type="text" name="SoDienThoai" id="f_SoDienThoai" class="crud-control" placeholder="090...">
                </div>
                <div>
                    <label class="crud-label">Mã Nhân Viên</label>
                    <input type="text" name="MaNhanVien" id="f_MaNhanVien" class="crud-control" placeholder="VD: LT005 (Để trống tự tạo)">
                </div>
                <div>
                    <label class="crud-label">Ngày Vào Làm</label>
                    <input type="date" name="NgayVaoLam" id="f_NgayVaoLam" class="crud-control" value="{{ date('Y-m-d') }}">
                </div>
                <div>
                    <label class="crud-label">Trạng Thái *</label>
                    <select name="TrangThai" id="f_TrangThai" class="crud-control">
                        <option value="HoatDong">Hoạt động</option>
                        <option value="NghiViec">Nghỉ việc</option>
                    </select>
                </div>
                <div>
                    <label class="crud-label" id="lbl_MatKhau">Mật Khẩu Tài Khoản *</label>
                    <input type="password" name="MatKhau" id="f_MatKhau" class="crud-control" required placeholder="Tối thiểu 6 ký tự">
                </div>
            </div>

            <div class="crud-actions">
                <button type="button" id="crudCancelBtn" class="btn-crud-cancel">Hủy chỉnh sửa</button>
                <button type="submit" id="crudSubmitBtn" class="btn-crud-save">Thêm Lễ Tân</button>
            </div>
        </form>
    </div>
</div>

<div class="admin-page-card">
    <div class="admin-page-header">
        <h3>Danh Sách Nhân Viên Lễ Tân</h3>
        <span class="admin-page-count">Tổng cộng: {{ $leTans->count() }} nhân viên</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã NV</th>
                    <th>Họ Và Tên</th>
                    <th>Email</th>
                    <th>Số Điện Thoại</th>
                    <th>Ngày Vào Làm</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leTans as $lt)
                    <tr>
                        <td class="cell-code">{{ $lt->MaNhanVien ?? ('LT'.str_pad($lt->MaLeTan, 3, '0', STR_PAD_LEFT)) }}</td>
                        <td><strong>{{ $lt->user->HoTen ?? 'Chưa cập nhật' }}</strong></td>
                        <td>{{ $lt->user->Email ?? '' }}</td>
                        <td>{{ $lt->user->SoDienThoai ?? '---' }}</td>
                        <td>{{ $lt->NgayVaoLam ? \Carbon\Carbon::parse($lt->NgayVaoLam)->format('d/m/Y') : '---' }}</td>
                        <td>
                            <span class="badge-active">
                                {{ $lt->TrangThai == 'HoatDong' ? 'Hoạt động' : $lt->TrangThai }}
                            </span>
                        </td>
                        <td>
                            <div class="crud-btn-group">
                                <button
                                    type="button"
                                    class="btn-crud-edit"
                                    data-update-url="{{ route('admin.le-tan.update', $lt->MaLeTan) }}"
                                    data-hoten="{{ $lt->user->HoTen ?? '' }}"
                                    data-email="{{ $lt->user->Email ?? '' }}"
                                    data-sodienthoai="{{ $lt->user->SoDienThoai ?? '' }}"
                                    data-manv="{{ $lt->MaNhanVien }}"
                                    data-ngayvaolam="{{ $lt->NgayVaoLam ? \Carbon\Carbon::parse($lt->NgayVaoLam)->format('Y-m-d') : '' }}"
                                    data-trangthai="{{ $lt->TrangThai }}"
                                >Sửa</button>

                                <form action="{{ route('admin.le-tan.destroy', $lt->MaLeTan) }}" method="POST" onsubmit="return confirm('Xóa nhân viên lễ tân này?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-crud-delete">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-row">Chưa có dữ liệu lễ tân nào.</td>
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
                title.textContent = 'Cập Nhật Nhân Viên Lễ Tân';
                submitBtn.textContent = 'Lưu Cập Nhật';
                cancelBtn.style.display = 'inline-block';
                passInput.required = false;
                passInput.value = '';
                passLabel.textContent = 'Mật Khẩu Mới (Bỏ trống nếu giữ nguyên)';

                document.getElementById('f_HoTen').value = btn.getAttribute('data-hoten') || '';
                document.getElementById('f_Email').value = btn.getAttribute('data-email') || '';
                document.getElementById('f_SoDienThoai').value = btn.getAttribute('data-sodienthoai') || '';
                document.getElementById('f_MaNhanVien').value = btn.getAttribute('data-manv') || '';
                document.getElementById('f_NgayVaoLam').value = btn.getAttribute('data-ngayvaolam') || '';
                document.getElementById('f_TrangThai').value = btn.getAttribute('data-trangthai') || 'HoatDong';
                form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        cancelBtn.addEventListener('click', function () {
            form.reset();
            form.action = form.getAttribute('data-store-url');
            methodInput.value = 'POST';
            title.textContent = 'Thêm Nhân Viên Lễ Tân Mới';
            submitBtn.textContent = 'Thêm Lễ Tân';
            cancelBtn.style.display = 'none';
            passInput.required = true;
            passLabel.textContent = 'Mật Khẩu Tài Khoản *';
        });
    });
</script>
@endsection
