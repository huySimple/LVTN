@php
    $role = auth()->check() ? auth()->user()->VaiTro : 'admin';
    $layout = in_array($role, ['admin', 'bacsi', 'letan', 'benhnhan']) ? $role . '.layout' : 'admin.layout';
    $routePrefix = $role === 'letan' ? 'letan' : 'admin';
@endphp

@extends($layout)

@section('title', 'Quản Lý Bệnh Nhân')

@section('styles')
    @vite(['resources/css/admin/benhnhan.css', 'resources/css/admin/crud.css'])
@endsection

@section('content')

@if(in_array($role, ['admin', 'letan']))
<div class="crud-form-card">
    <div class="crud-form-header">
        <h4 id="crudFormTitle">Thêm Hồ Sơ Bệnh Nhân Mới</h4>
    </div>
    <div class="crud-form-body">
        <form id="crudForm" action="{{ route($routePrefix . '.benh-nhan.store') }}" method="POST" data-store-url="{{ route($routePrefix . '.benh-nhan.store') }}">
            @csrf
            <input type="hidden" name="_method" id="crudMethod" value="POST">

            <div class="crud-grid">
                <div>
                    <label class="crud-label">Họ Và Tên Bệnh Nhân *</label>
                    <input type="text" name="HoTen" id="f_HoTen" class="crud-control" required placeholder="Nhập họ tên">
                </div>
                <div>
                    <label class="crud-label">Email *</label>
                    <input type="email" name="Email" id="f_Email" class="crud-control" required placeholder="benhnhan@gmail.com">
                </div>
                <div>
                    <label class="crud-label">Số Điện Thoại</label>
                    <input type="text" name="SoDienThoai" id="f_SoDienThoai" class="crud-control" placeholder="090...">
                </div>
                <div>
                    <label class="crud-label">Số CCCD</label>
                    <input type="text" name="CCCD" id="f_CCCD" class="crud-control" placeholder="12 chữ số CCCD">
                </div>
                <div>
                    <label class="crud-label">Giới Tính</label>
                    <select name="GioiTinh" id="f_GioiTinh" class="crud-control">
                        <option value="Nam">Nam</option>
                        <option value="Nữ">Nữ</option>
                        <option value="Khác">Khác</option>
                    </select>
                </div>
                <div>
                    <label class="crud-label">Địa Chỉ</label>
                    <input type="text" name="DiaChi" id="f_DiaChi" class="crud-control" placeholder="Địa chỉ cư trú">
                </div>
                <div>
                    <label class="crud-label">Người Liên Hệ Khẩn Cấp</label>
                    <input type="text" name="NguoiLienHeKhanCap" id="f_NguoiLienHeKhanCap" class="crud-control" placeholder="Họ tên & SĐT người thân">
                </div>
                <div>
                    <label class="crud-label">Tiền Sử Bệnh</label>
                    <input type="text" name="TienSuBenh" id="f_TienSuBenh" class="crud-control" placeholder="VD: Không">
                </div>
                <div>
                    <label class="crud-label">Dị Ứng</label>
                    <input type="text" name="DiUng" id="f_DiUng" class="crud-control" placeholder="VD: Không">
                </div>
                <div id="wrap_MatKhau">
                    <label class="crud-label" id="lbl_MatKhau">Mật Khẩu Tài Khoản *</label>
                    <input type="password" name="MatKhau" id="f_MatKhau" class="crud-control" required placeholder="Tối thiểu 6 ký tự">
                </div>
            </div>

            <div class="crud-actions">
                <button type="button" id="crudCancelBtn" class="btn-crud-cancel">Hủy chỉnh sửa</button>
                <button type="submit" id="crudSubmitBtn" class="btn-crud-save">Thêm Bệnh Nhân</button>
            </div>
        </form>
    </div>
</div>
@endif

<div class="admin-page-card">
    <div class="admin-page-header">
        <h3>Danh Sách Hồ Sơ Bệnh Nhân</h3>
        <span class="admin-page-count">Tổng cộng: {{ $benhNhans->count() }} bệnh nhân</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã BN</th>
                    <th>Họ Và Tên / Email</th>
                    <th>SĐT / CCCD</th>
                    <th>Giới Tính</th>
                    <th>Tiền Sử Bệnh</th>
                    <th>Dị Ứng</th>
                    <th>Liên Hệ Khẩn Cấp / Địa Chỉ</th>
                    @if(in_array($role, ['admin', 'letan']))
                        <th>Thao Tác</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($benhNhans as $bn)
                    <tr>
                        <td class="cell-code">{{ $bn->MaBenhNhanCode ?? ('BN'.str_pad($bn->MaBenhNhan, 3, '0', STR_PAD_LEFT)) }}</td>
                        <td>
                            <strong>{{ $bn->user->HoTen ?? 'Chưa cập nhật' }}</strong>
                            <div class="cell-subtext">{{ $bn->user->Email ?? '' }}</div>
                        </td>
                        <td>
                            <div>{{ $bn->user->SoDienThoai ?? '---' }}</div>
                            <div class="cell-subtext">CCCD: {{ $bn->CCCD ?? '---' }}</div>
                        </td>
                        <td>{{ $bn->user->GioiTinh ?? '---' }}</td>
                        <td>{{ $bn->TienSuBenh ?? 'Không' }}</td>
                        <td class="cell-danger">{{ $bn->DiUng ?? 'Không' }}</td>
                        <td>
                            <div>{{ $bn->NguoiLienHeKhanCap ?? '---' }}</div>
                            <div class="cell-subtext">{{ $bn->user->DiaChi ?? '---' }}</div>
                        </td>
                        @if(in_array($role, ['admin', 'letan']))
                            <td>
                                <div class="crud-btn-group">
                                    <button
                                        type="button"
                                        class="btn-crud-edit"
                                        data-update-url="{{ route($routePrefix . '.benh-nhan.update', $bn->MaBenhNhan) }}"
                                        data-hoten="{{ $bn->user->HoTen ?? '' }}"
                                        data-email="{{ $bn->user->Email ?? '' }}"
                                        data-sodienthoai="{{ $bn->user->SoDienThoai ?? '' }}"
                                        data-cccd="{{ $bn->CCCD ?? '' }}"
                                        data-nguoilienhe="{{ $bn->NguoiLienHeKhanCap ?? '' }}"
                                        data-gioitinh="{{ $bn->user->GioiTinh ?? 'Nam' }}"
                                        data-diachi="{{ $bn->user->DiaChi ?? '' }}"
                                        data-tiensubenh="{{ $bn->TienSuBenh ?? '' }}"
                                        data-diung="{{ $bn->DiUng ?? '' }}"
                                    >Sửa</button>

                                    <form action="{{ route($routePrefix . '.benh-nhan.destroy', $bn->MaBenhNhan) }}" method="POST" onsubmit="return confirm('Xóa hồ sơ bệnh nhân này?');" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-crud-delete">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ in_array($role, ['admin', 'letan']) ? 8 : 7 }}" class="empty-row">Chưa có dữ liệu bệnh nhân nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if(in_array($role, ['admin', 'letan']))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('crudForm');
        const methodInput = document.getElementById('crudMethod');
        const title = document.getElementById('crudFormTitle');
        const submitBtn = document.getElementById('crudSubmitBtn');
        const cancelBtn = document.getElementById('crudCancelBtn');
        const passInput = document.getElementById('f_MatKhau');
        const passWrap = document.getElementById('wrap_MatKhau');

        document.querySelectorAll('.btn-crud-edit').forEach(function (btn) {
            btn.addEventListener('click', function () {
                form.action = btn.getAttribute('data-update-url');
                methodInput.value = 'PUT';
                title.textContent = 'Cập Nhật Hồ Sơ Bệnh Nhân';
                submitBtn.textContent = 'Lưu Cập Nhật';
                cancelBtn.style.display = 'inline-block';
                passInput.required = false;
                passWrap.style.display = 'none';

                document.getElementById('f_HoTen').value = btn.getAttribute('data-hoten') || '';
                document.getElementById('f_Email').value = btn.getAttribute('data-email') || '';
                document.getElementById('f_SoDienThoai').value = btn.getAttribute('data-sodienthoai') || '';
                document.getElementById('f_CCCD').value = btn.getAttribute('data-cccd') || '';
                document.getElementById('f_NguoiLienHeKhanCap').value = btn.getAttribute('data-nguoilienhe') || '';
                document.getElementById('f_GioiTinh').value = btn.getAttribute('data-gioitinh') || 'Nam';
                document.getElementById('f_DiaChi').value = btn.getAttribute('data-diachi') || '';
                document.getElementById('f_TienSuBenh').value = btn.getAttribute('data-tiensubenh') || '';
                document.getElementById('f_DiUng').value = btn.getAttribute('data-diung') || '';
                form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        cancelBtn.addEventListener('click', function () {
            form.reset();
            form.action = form.getAttribute('data-store-url');
            methodInput.value = 'POST';
            title.textContent = 'Thêm Hồ Sơ Bệnh Nhân Mới';
            submitBtn.textContent = 'Thêm Bệnh Nhân';
            cancelBtn.style.display = 'none';
            passInput.required = true;
            passWrap.style.display = 'block';
        });
    });
</script>
@endif
@endsection
