@extends('admin.layout')

@section('title', 'Quản Lý Kho Thuốc')

@section('styles')
    @vite(['resources/css/admin/kho.css'])
@endsection

@section('content')

<div class="crud-form-card">
    <div class="crud-form-header">
        <h4 id="crudFormTitle">Thêm Thuốc Mới Vào Kho</h4>
    </div>
    <div class="crud-form-body">
        <form id="crudForm" action="{{ route('admin.kho.store') }}" method="POST" data-store-url="{{ route('admin.kho.store') }}">
            @csrf
            <input type="hidden" name="_method" id="crudMethod" value="POST">

            <div class="crud-grid">
                <div>
                    <label class="crud-label">Tên Biệt Dược / Thuốc *</label>
                    <input type="text" name="TenThuoc" id="f_TenThuoc" class="crud-control" required placeholder="VD: Paracetamol 500mg">
                </div>
                <div>
                    <label class="crud-label">Hoạt Chất</label>
                    <input type="text" name="HoatChat" id="f_HoatChat" class="crud-control" placeholder="VD: Acetaminophen">
                </div>
                <div>
                    <label class="crud-label">Đơn Vị Tính *</label>
                    <input type="text" name="DonViTinh" id="f_DonViTinh" class="crud-control" value="Viên" required>
                </div>
                <div>
                    <label class="crud-label">Đơn Giá (VNĐ) *</label>
                    <input type="number" name="DonGia" id="f_DonGia" class="crud-control" min="0" value="2000" required>
                </div>
                <div>
                    <label class="crud-label">Số Lượng Tồn *</label>
                    <input type="number" name="SoLuongTon" id="f_SoLuongTon" class="crud-control" min="0" value="500" required>
                </div>
                <div>
                    <label class="crud-label">Trạng Thái *</label>
                    <select name="TrangThai" id="f_TrangThai" class="crud-control">
                        <option value="HoatDong">Còn hàng (Hoạt động)</option>
                        <option value="HetHang">Hết hàng</option>
                    </select>
                </div>
                <div class="crud-full">
                    <label class="crud-label">Mô Tả / Công Dụng</label>
                    <input type="text" name="MoTa" id="f_MoTa" class="crud-control" placeholder="Mô tả công dụng thuốc...">
                </div>
            </div>

            <div class="crud-actions">
                <button type="button" id="crudCancelBtn" class="btn-crud-cancel">Hủy chỉnh sửa</button>
                <button type="submit" id="crudSubmitBtn" class="btn-crud-save">Thêm Thuốc Mới</button>
            </div>
        </form>
    </div>
</div>

<div class="admin-page-card">
    <div class="admin-page-header">
        <h3>Danh Mục Thuốc Trong Kho</h3>
        <span class="admin-page-count">Tổng cộng: {{ $thuocs->count() }} loại thuốc</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã Thuốc</th>
                    <th>Tên Biệt Dược / Thuốc</th>
                    <th>Hoạt Chất</th>
                    <th>Đơn Vị Tính</th>
                    <th>Đơn Giá</th>
                    <th>Số Lượng Tồn</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($thuocs as $t)
                    <tr>
                        <td class="cell-code">TH{{ str_pad($t->MaThuoc, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <strong>{{ $t->TenThuoc }}</strong>
                            <div class="cell-subtext">{{ $t->MoTa ?? '' }}</div>
                        </td>
                        <td>{{ $t->HoatChat ?? '---' }}</td>
                        <td>{{ $t->DonViTinh ?? 'Viên' }}</td>
                        <td class="cell-price">{{ number_format($t->DonGia) }} đ</td>
                        <td>
                            @if($t->SoLuongTon <= 100)
                                <span class="stock-low">{{ number_format($t->SoLuongTon) }} (Sắp hết)</span>
                            @else
                                <span class="stock-normal">{{ number_format($t->SoLuongTon) }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge-active">
                                {{ $t->TrangThai == 'HoatDong' ? 'Còn hàng' : $t->TrangThai }}
                            </span>
                        </td>
                        <td>
                            <div class="crud-btn-group">
                                <button
                                    type="button"
                                    class="btn-crud-edit"
                                    data-update-url="{{ route('admin.kho.update', $t->MaThuoc) }}"
                                    data-tenthuoc="{{ $t->TenThuoc }}"
                                    data-hoatchat="{{ $t->HoatChat }}"
                                    data-donvitinh="{{ $t->DonViTinh }}"
                                    data-dongia="{{ $t->DonGia }}"
                                    data-soluongton="{{ $t->SoLuongTon }}"
                                    data-trangthai="{{ $t->TrangThai }}"
                                    data-mota="{{ $t->MoTa }}"
                                >Sửa</button>

                                <form action="{{ route('admin.kho.destroy', $t->MaThuoc) }}" method="POST" onsubmit="return confirm('Xóa thuốc này khỏi kho?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-crud-delete">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-row">Chưa có dữ liệu thuốc trong kho.</td>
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
                title.textContent = 'Cập Nhật Thông Tin Thuốc';
                submitBtn.textContent = 'Lưu Cập Nhật';
                cancelBtn.style.display = 'inline-block';

                document.getElementById('f_TenThuoc').value = btn.getAttribute('data-tenthuoc') || '';
                document.getElementById('f_HoatChat').value = btn.getAttribute('data-hoatchat') || '';
                document.getElementById('f_DonViTinh').value = btn.getAttribute('data-donvitinh') || 'Viên';
                document.getElementById('f_DonGia').value = btn.getAttribute('data-dongia') || 0;
                document.getElementById('f_SoLuongTon').value = btn.getAttribute('data-soluongton') || 0;
                document.getElementById('f_TrangThai').value = btn.getAttribute('data-trangthai') || 'HoatDong';
                document.getElementById('f_MoTa').value = btn.getAttribute('data-mota') || '';
                form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        cancelBtn.addEventListener('click', function () {
            form.reset();
            form.action = form.getAttribute('data-store-url');
            methodInput.value = 'POST';
            title.textContent = 'Thêm Thuốc Mới Vào Kho';
            submitBtn.textContent = 'Thêm Thuốc Mới';
            cancelBtn.style.display = 'none';
        });
    });
</script>
@endsection
