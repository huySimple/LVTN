@extends('admin.layout')

@section('title', 'Quản Lý Lương Nhân Sự')

@section('styles')
    @vite(['resources/css/admin/luong.css'])
@endsection

@section('content')

<div class="crud-form-card">
    <div class="crud-form-header">
        <h4 id="crudFormTitle">Thêm Bảng Lương Nhân Sự</h4>
    </div>
    <div class="crud-form-body">
        <form id="crudForm" action="{{ route('admin.luong.store') }}" method="POST" data-store-url="{{ route('admin.luong.store') }}">
            @csrf
            <input type="hidden" name="_method" id="crudMethod" value="POST">

            <div class="crud-grid">
                <div>
                    <label class="crud-label">Nhân Sự *</label>
                    <select name="MaUser" id="f_MaUser" class="crud-control" required>
                        <option value="">-- Chọn bác sĩ / nhân viên --</option>
                        @foreach($nhanSus ?? [] as $ns)
                            <option value="{{ $ns->MaUser }}">{{ $ns->HoTen }} ({{ $ns->VaiTro }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="crud-label">Tháng *</label>
                    <input type="number" name="Thang" id="f_Thang" class="crud-control" min="1" max="12" value="{{ date('n') }}" required>
                </div>
                <div>
                    <label class="crud-label">Năm *</label>
                    <input type="number" name="Nam" id="f_Nam" class="crud-control" min="2020" max="2100" value="{{ date('Y') }}" required>
                </div>
                <div>
                    <label class="crud-label">Lương Cơ Bản (VNĐ) *</label>
                    <input type="number" name="LuongCoBan" id="f_LuongCoBan" class="crud-control" min="0" value="10000000" required>
                </div>
                <div>
                    <label class="crud-label">Phụ Cấp (VNĐ)</label>
                    <input type="number" name="PhuCap" id="f_PhuCap" class="crud-control" min="0" value="1000000">
                </div>
                <div>
                    <label class="crud-label">Thưởng (VNĐ)</label>
                    <input type="number" name="Thuong" id="f_Thuong" class="crud-control" min="0" value="500000">
                </div>
                <div>
                    <label class="crud-label">Khấu Trừ (VNĐ)</label>
                    <input type="number" name="KhauTru" id="f_KhauTru" class="crud-control" min="0" value="0">
                </div>
                <div>
                    <label class="crud-label">Trạng Thái *</label>
                    <select name="TrangThai" id="f_TrangThai" class="crud-control">
                        <option value="DaThanhToan">Đã thanh toán</option>
                        <option value="ChuaThanhToan">Chưa thanh toán</option>
                    </select>
                </div>
                <div>
                    <label class="crud-label">Ghi Chú</label>
                    <input type="text" name="GhiChu" id="f_GhiChu" class="crud-control" placeholder="Ghi chú kỳ lương...">
                </div>
            </div>

            <div class="crud-actions">
                <button type="button" id="crudCancelBtn" class="btn-crud-cancel">Hủy chỉnh sửa</button>
                <button type="submit" id="crudSubmitBtn" class="btn-crud-save">Thêm Bảng Lương</button>
            </div>
        </form>
    </div>
</div>

<div class="admin-page-card">
    <div class="admin-page-header">
        <h3>Bảng Lương Bác Sĩ & Nhân Viên</h3>
        <span class="admin-page-count">Tổng cộng: {{ $luongs->count() }} bảng lương</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Kỳ Lương</th>
                    <th>Nhân Sự</th>
                    <th>Vai Trò</th>
                    <th>Lương Cơ Bản</th>
                    <th>Phụ Cấp + Thưởng</th>
                    <th>Khấu Trừ</th>
                    <th>Thực Lãnh</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($luongs as $l)
                    <tr>
                        <td class="cell-period">Tháng {{ $l->Thang }}/{{ $l->Nam }}</td>
                        <td><strong>{{ $l->user->HoTen ?? 'Nhân sự' }}</strong></td>
                        <td>
                            <span class="cell-role">{{ $l->user->VaiTro ?? '---' }}</span>
                        </td>
                        <td>{{ number_format($l->LuongCoBan) }} đ</td>
                        <td class="cell-bonus">+{{ number_format($l->PhuCap + $l->Thuong) }} đ</td>
                        <td class="cell-deduct">-{{ number_format($l->KhauTru) }} đ</td>
                        <td class="cell-total">{{ number_format($l->TongLuong) }} đ</td>
                        <td>
                            <span class="badge-active">
                                {{ $l->TrangThai == 'DaThanhToan' ? 'Đã thanh toán' : $l->TrangThai }}
                            </span>
                        </td>
                        <td>
                            <div class="crud-btn-group">
                                <button
                                    type="button"
                                    class="btn-crud-edit"
                                    data-update-url="{{ route('admin.luong.update', $l->MaLuong) }}"
                                    data-mauser="{{ $l->MaUser }}"
                                    data-thang="{{ $l->Thang }}"
                                    data-nam="{{ $l->Nam }}"
                                    data-luongcoban="{{ $l->LuongCoBan }}"
                                    data-phucap="{{ $l->PhuCap }}"
                                    data-thuong="{{ $l->Thuong }}"
                                    data-khautru="{{ $l->KhauTru }}"
                                    data-trangthai="{{ $l->TrangThai }}"
                                    data-ghichu="{{ $l->GhiChu }}"
                                >Sửa</button>

                                <form action="{{ route('admin.luong.destroy', $l->MaLuong) }}" method="POST" onsubmit="return confirm('Xóa bảng lương này?');" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-crud-delete">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty-row">Chưa có dữ liệu bảng lương nào.</td>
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
                title.textContent = 'Cập Nhật Bảng Lương Nhân Sự';
                submitBtn.textContent = 'Lưu Cập Nhật';
                cancelBtn.style.display = 'inline-block';

                document.getElementById('f_MaUser').value = btn.getAttribute('data-mauser') || '';
                document.getElementById('f_Thang').value = btn.getAttribute('data-thang') || '';
                document.getElementById('f_Nam').value = btn.getAttribute('data-nam') || '';
                document.getElementById('f_LuongCoBan').value = btn.getAttribute('data-luongcoban') || 0;
                document.getElementById('f_PhuCap').value = btn.getAttribute('data-phucap') || 0;
                document.getElementById('f_Thuong').value = btn.getAttribute('data-thuong') || 0;
                document.getElementById('f_KhauTru').value = btn.getAttribute('data-khautru') || 0;
                document.getElementById('f_TrangThai').value = btn.getAttribute('data-trangthai') || 'DaThanhToan';
                document.getElementById('f_GhiChu').value = btn.getAttribute('data-ghichu') || '';
                form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        cancelBtn.addEventListener('click', function () {
            form.reset();
            form.action = form.getAttribute('data-store-url');
            methodInput.value = 'POST';
            title.textContent = 'Thêm Bảng Lương Nhân Sự';
            submitBtn.textContent = 'Thêm Bảng Lương';
            cancelBtn.style.display = 'none';
        });
    });
</script>
@endsection
