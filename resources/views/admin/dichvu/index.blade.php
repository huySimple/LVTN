@extends('admin.layout')

@section('title', 'Quản Lý Dịch Vụ Khám')

@section('styles')
    @vite(['resources/css/admin/dichvu.css'])
@endsection

@section('content')

<div class="crud-form-card">
    <div class="crud-form-header">
        <h4 id="crudFormTitle">Thêm Dịch Vụ Khám Mới</h4>
    </div>
    <div class="crud-form-body">
        <form id="crudForm" action="{{ route('admin.dich-vu.store') }}" method="POST" data-store-url="{{ route('admin.dich-vu.store') }}">
            @csrf
            <input type="hidden" name="_method" id="crudMethod" value="POST">

            <div class="crud-grid">
                <div>
                    <label class="crud-label">Tên Dịch Vụ Khám *</label>
                    <input type="text" name="TenDichVu" id="f_TenDichVu" class="crud-control" required placeholder="VD: Khám Nội Tổng Quát">
                </div>
                <div>
                    <label class="crud-label">Thời Lượng (phút) *</label>
                    <input type="number" name="ThoiLuong" id="f_ThoiLuong" class="crud-control" min="5" value="30" required>
                </div>
                <div>
                    <label class="crud-label">Đơn Giá (VNĐ) *</label>
                    <input type="number" name="GiaTien" id="f_GiaTien" class="crud-control" min="0" value="200000" required>
                </div>
                <div>
                    <label class="crud-label">Trạng Thái *</label>
                    <select name="TrangThai" id="f_TrangThai" class="crud-control">
                        <option value="HoatDong">Đang hoạt động</option>
                        <option value="TamNgung">Tạm ngưng</option>
                    </select>
                </div>
                <div style="grid-column: span 2;">
                    <label class="crud-label">Mô Tả Chi Tiết</label>
                    <input type="text" name="MoTa" id="f_MoTa" class="crud-control" placeholder="Mô tả nội dung gói khám...">
                </div>
            </div>

            <div class="crud-actions">
                <button type="button" id="crudCancelBtn" class="btn-crud-cancel">Hủy chỉnh sửa</button>
                <button type="submit" id="crudSubmitBtn" class="btn-crud-save">Thêm Dịch Vụ</button>
            </div>
        </form>
    </div>
</div>

<div class="admin-page-card">
    <div class="admin-page-header">
        <h3>Danh Mục Dịch Vụ Khám Bệnh</h3>
        <span class="admin-page-count">Tổng cộng: {{ $dichVus->count() }} dịch vụ</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã DV</th>
                    <th>Tên Dịch Vụ Khám</th>
                    <th>Mô Tả Chi Tiết</th>
                    <th>Thời Lượng</th>
                    <th>Đơn Giá (VNĐ)</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dichVus as $dv)
                    <tr>
                        <td class="cell-code">DV{{ str_pad($dv->MaDichVu, 3, '0', STR_PAD_LEFT) }}</td>
                        <td><strong>{{ $dv->TenDichVu }}</strong></td>
                        <td class="cell-desc">{{ $dv->MoTa ?? '---' }}</td>
                        <td>{{ $dv->ThoiLuong ?? 30 }} phút</td>
                        <td class="cell-price">{{ number_format($dv->GiaTien) }} đ</td>
                        <td>
                            <span class="badge-active">
                                {{ $dv->TrangThai == 'HoatDong' ? 'Đang hoạt động' : $dv->TrangThai }}
                            </span>
                        </td>
                        <td>
                            <div class="crud-btn-group">
                                <button
                                    type="button"
                                    class="btn-crud-edit"
                                    data-update-url="{{ route('admin.dich-vu.update', $dv->MaDichVu) }}"
                                    data-tendichvu="{{ $dv->TenDichVu }}"
                                    data-thoiluong="{{ $dv->ThoiLuong ?? 30 }}"
                                    data-giatien="{{ $dv->GiaTien }}"
                                    data-trangthai="{{ $dv->TrangThai }}"
                                    data-mota="{{ $dv->MoTa }}"
                                >Sửa</button>

                                <form action="{{ route('admin.dich-vu.destroy', $dv->MaDichVu) }}" method="POST" onsubmit="return confirm('Xóa dịch vụ khám này?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-crud-delete">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-row">Chưa có dịch vụ nào.</td>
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

        document.querySelectorAll('.btn-crud-edit').forEach(function (btn) {
            btn.addEventListener('click', function () {
                form.action = btn.getAttribute('data-update-url');
                methodInput.value = 'PUT';
                title.textContent = 'Cập Nhật Dịch Vụ Khám';
                submitBtn.textContent = 'Lưu Cập Nhật';
                cancelBtn.style.display = 'inline-block';

                document.getElementById('f_TenDichVu').value = btn.getAttribute('data-tendichvu') || '';
                document.getElementById('f_ThoiLuong').value = btn.getAttribute('data-thoiluong') || 30;
                document.getElementById('f_GiaTien').value = btn.getAttribute('data-giatien') || 0;
                document.getElementById('f_TrangThai').value = btn.getAttribute('data-trangthai') || 'HoatDong';
                document.getElementById('f_MoTa').value = btn.getAttribute('data-mota') || '';
                form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        cancelBtn.addEventListener('click', function () {
            form.reset();
            form.action = form.getAttribute('data-store-url');
            methodInput.value = 'POST';
            title.textContent = 'Thêm Dịch Vụ Khám Mới';
            submitBtn.textContent = 'Thêm Dịch Vụ';
            cancelBtn.style.display = 'none';
        });
    });
</script>
@endsection
