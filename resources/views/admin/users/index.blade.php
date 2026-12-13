@extends('admin.layout')

@section('title', 'Quản Lý Tài Khoản Người Dùng')

@section('styles')
    @vite(['resources/css/admin/users.css'])
@endsection

@section('content')

<div class="crud-form-card">
    <div class="crud-form-header">
        <h4 id="crudFormTitle">Thêm Tài Khoản Người Dùng Mới</h4>
    </div>
    <div class="crud-form-body">
        <form id="crudForm" action="{{ route('admin.users.store') }}" method="POST" data-store-url="{{ route('admin.users.store') }}">
            @csrf
            <input type="hidden" name="_method" id="crudMethod" value="POST">

            <div class="crud-grid">
                <div>
                    <label class="crud-label">Họ Và Tên *</label>
                    <input type="text" name="HoTen" id="f_HoTen" class="crud-control" required placeholder="Nhập họ tên">
                </div>
                <div>
                    <label class="crud-label">Email *</label>
                    <input type="email" name="Email" id="f_Email" class="crud-control" required placeholder="example@gmail.com">
                </div>
                <div>
                    <label class="crud-label">Số Điện Thoại</label>
                    <input type="text" name="SoDienThoai" id="f_SoDienThoai" class="crud-control" placeholder="Nhập SĐT">
                </div>
                <div>
                    <label class="crud-label">Vai Trò Phân Quyền *</label>
                    <select name="VaiTro" id="f_VaiTro" class="crud-control">
                        <option value="benhnhan">Bệnh nhân</option>
                        <option value="bacsi">Bác sĩ</option>
                        <option value="letan">Lễ tân</option>
                        <option value="admin">Quản trị viên</option>
                    </select>
                </div>
                <div>
                    <label class="crud-label">Trạng Thái *</label>
                    <select name="TrangThai" id="f_TrangThai" class="crud-control">
                        <option value="HoatDong">Hoạt động</option>
                        <option value="Khoa">Khóa tài khoản</option>
                    </select>
                </div>
                <div>
                    <label class="crud-label" id="lbl_MatKhau">Mật Khẩu *</label>
                    <input type="password" name="MatKhau" id="f_MatKhau" class="crud-control" required placeholder="Tối thiểu 6 ký tự">
                </div>
            </div>

            <div class="crud-actions">
                <button type="button" id="crudCancelBtn" class="btn-crud-cancel">Hủy chỉnh sửa</button>
                <button type="submit" id="crudSubmitBtn" class="btn-crud-save">Tạo Tài Khoản</button>
            </div>
        </form>
    </div>
</div>

<div class="admin-page-card">
    <div class="admin-page-header">
        <h3>Danh Sách Tài Khoản Hệ Thống</h3>
        <span class="admin-page-count">Tổng cộng: {{ $users->count() }} tài khoản</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ Và Tên</th>
                    <th>Email</th>
                    <th>Số Điện Thoại</th>
                    <th>Vai Trò Phân Quyền</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td class="cell-code">#{{ $u->MaUser }}</td>
                        <td><strong>{{ $u->HoTen }}</strong></td>
                        <td>{{ $u->Email }}</td>
                        <td>{{ $u->SoDienThoai ?? '---' }}</td>
                        <td>
                            @switch($u->VaiTro)
                                @case('admin')
                                    <span class="badge-role role-admin">Quản trị viên</span>
                                    @break
                                @case('bacsi')
                                    <span class="badge-role role-bacsi">Bác sĩ</span>
                                    @break
                                @case('letan')
                                    <span class="badge-role role-letan">Lễ tân</span>
                                    @break
                                @case('benhnhan')
                                    <span class="badge-role role-benhnhan">Bệnh nhân</span>
                                    @break
                                @default
                                    <span>{{ $u->VaiTro }}</span>
                            @endswitch
                        </td>
                        <td>
                            <span class="badge-active">
                                {{ $u->TrangThai == 'HoatDong' ? 'Hoạt động' : $u->TrangThai }}
                            </span>
                        </td>
                        <td>
                            <div class="crud-btn-group">
                                <button
                                    type="button"
                                    class="btn-crud-edit"
                                    data-update-url="{{ route('admin.users.update', $u->MaUser) }}"
                                    data-hoten="{{ $u->HoTen }}"
                                    data-email="{{ $u->Email }}"
                                    data-sodienthoai="{{ $u->SoDienThoai }}"
                                    data-vaitro="{{ $u->VaiTro }}"
                                    data-trangthai="{{ $u->TrangThai }}"
                                >Sửa</button>

                                <form action="{{ route('admin.users.destroy', $u->MaUser) }}" method="POST" onsubmit="return confirm('Xóa tài khoản người dùng này?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-crud-delete">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-row">Chưa có tài khoản nào.</td>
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
                title.textContent = 'Cập Nhật Tài Khoản Người Dùng';
                submitBtn.textContent = 'Lưu Cập Nhật';
                cancelBtn.style.display = 'inline-block';
                passInput.required = false;
                passInput.value = '';
                passLabel.textContent = 'Mật Khẩu Mới (Bỏ trống nếu giữ nguyên)';

                document.getElementById('f_HoTen').value = btn.getAttribute('data-hoten') || '';
                document.getElementById('f_Email').value = btn.getAttribute('data-email') || '';
                document.getElementById('f_SoDienThoai').value = btn.getAttribute('data-sodienthoai') || '';
                document.getElementById('f_VaiTro').value = btn.getAttribute('data-vaitro') || 'benhnhan';
                document.getElementById('f_TrangThai').value = btn.getAttribute('data-trangthai') || 'HoatDong';
                form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        cancelBtn.addEventListener('click', function () {
            form.reset();
            form.action = form.getAttribute('data-store-url');
            methodInput.value = 'POST';
            title.textContent = 'Thêm Tài Khoản Người Dùng Mới';
            submitBtn.textContent = 'Tạo Tài Khoản';
            cancelBtn.style.display = 'none';
            passInput.required = true;
            passLabel.textContent = 'Mật Khẩu *';
        });
    });
</script>
@endsection
