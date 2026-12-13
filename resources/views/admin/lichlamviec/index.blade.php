@php
    $role = auth()->check() ? auth()->user()->VaiTro : 'admin';
    $layout = in_array($role, ['admin', 'bacsi', 'letan', 'benhnhan']) ? $role . '.layout' : 'admin.layout';
@endphp

@extends($layout)

@section('title', 'Lịch Làm Việc Bác Sĩ')

@section('styles')
    @vite(['resources/css/admin/lichlamviec.css', 'resources/css/admin/crud.css'])
@endsection

@section('content')

@if($role === 'admin')
<div class="crud-form-card">
    <div class="crud-form-header">
        <h4 id="crudFormTitle">Thêm Ca Làm Việc Bác Sĩ</h4>
    </div>
    <div class="crud-form-body">
        <form id="crudForm" action="{{ route('admin.lich-lam-viec.store') }}" method="POST" data-store-url="{{ route('admin.lich-lam-viec.store') }}">
            @csrf
            <input type="hidden" name="_method" id="crudMethod" value="POST">

            <div class="crud-grid">
                <div>
                    <label class="crud-label">Bác Sĩ Phụ Trách *</label>
                    <select name="MaBacSi" id="f_MaBacSi" class="crud-control" required>
                        <option value="">-- Chọn bác sĩ --</option>
                        @foreach($bacSis ?? [] as $bs)
                            <option value="{{ $bs->MaBacSi }}">{{ $bs->user->HoTen ?? 'Bác sĩ' }} ({{ $bs->SoGiayPhepHanhNghe ?? '' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="crud-label">Phòng Khám</label>
                    <select name="MaPhong" id="f_MaPhong" class="crud-control">
                        <option value="">-- Chọn phòng khám --</option>
                        @foreach($phongKhams ?? [] as $pk)
                            <option value="{{ $pk->MaPhong }}">{{ $pk->TenPhong }} ({{ $pk->Tang ?? '' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="crud-label">Ngày Làm Việc *</label>
                    <input type="date" name="NgayLamViec" id="f_NgayLamViec" class="crud-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div>
                    <label class="crud-label">Ca Làm Việc *</label>
                    <select name="CaLamViec" id="f_CaLamViec" class="crud-control">
                        <option value="Ca sáng">Ca sáng</option>
                        <option value="Ca chiều">Ca chiều</option>
                        <option value="Cả ngày">Cả ngày</option>
                    </select>
                </div>
                <div>
                    <label class="crud-label">Giờ Bắt Đầu *</label>
                    <input type="time" name="GioBatDau" id="f_GioBatDau" class="crud-control" value="07:00" required>
                </div>
                <div>
                    <label class="crud-label">Giờ Kết Thúc *</label>
                    <input type="time" name="GioKetThuc" id="f_GioKetThuc" class="crud-control" value="11:30" required>
                </div>
                <div>
                    <label class="crud-label">Số Lượng Tối Đa *</label>
                    <input type="number" name="SoLuongToiDa" id="f_SoLuongToiDa" class="crud-control" min="1" value="10" required>
                </div>
                <div>
                    <label class="crud-label">Trạng Thái *</label>
                    <select name="TrangThai" id="f_TrangThai" class="crud-control">
                        <option value="Mo">Đang mở</option>
                        <option value="Dong">Đã đóng</option>
                    </select>
                </div>
            </div>

            <div class="crud-actions">
                <button type="button" id="crudCancelBtn" class="btn-crud-cancel">Hủy chỉnh sửa</button>
                <button type="submit" id="crudSubmitBtn" class="btn-crud-save">Thêm Ca Làm Việc</button>
            </div>
        </form>
    </div>
</div>
@endif

<div class="admin-page-card">
    <div class="admin-page-header">
        <h3>Lịch Làm Việc Của Đội Ngũ Bác Sĩ</h3>
        <span class="admin-page-count">Tổng cộng: {{ $lichLamViecs->count() }} ca trực</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã Ca</th>
                    <th>Bác Sĩ Phụ Trách</th>
                    <th>Phòng Khám</th>
                    <th>Ngày Làm Việc</th>
                    <th>Ca / Khung Giờ</th>
                    <th>Số Lượng (Đã đặt / Tối đa)</th>
                    <th>Trạng Thái</th>
                    @if($role === 'admin')
                        <th>Thao Tác</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($lichLamViecs as $llv)
                    <tr>
                        <td class="cell-code">LLV{{ str_pad($llv->MaLichLamViec, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <strong>{{ $llv->bacsi->user->HoTen ?? 'Bác sĩ' }}</strong>
                            <div class="cell-subtext">CCHN: {{ $llv->bacsi->SoGiayPhepHanhNghe ?? '---' }}</div>
                        </td>
                        <td>
                            <div>{{ $llv->phongkham->TenPhong ?? '---' }}</div>
                            <div class="cell-subtext">{{ $llv->phongkham->Tang ?? '' }}</div>
                        </td>
                        <td><strong>{{ \Carbon\Carbon::parse($llv->NgayLamViec)->format('d/m/Y') }}</strong></td>
                        <td>
                            <div>{{ $llv->CaLamViec ?? 'Ca khám' }}</div>
                            <div class="cell-subtext">{{ substr($llv->GioBatDau, 0, 5) }} - {{ substr($llv->GioKetThuc, 0, 5) }}</div>
                        </td>
                        <td>
                            <span class="booked-count">{{ $llv->SoLuongDaDat }}</span> / {{ $llv->SoLuongToiDa }} bệnh nhân
                        </td>
                        <td>
                            <span class="badge-active">
                                {{ $llv->TrangThai == 'Mo' ? 'Đang mở' : $llv->TrangThai }}
                            </span>
                        </td>
                        @if($role === 'admin')
                            <td>
                                <div class="crud-btn-group">
                                    <button
                                        type="button"
                                        class="btn-crud-edit"
                                        data-update-url="{{ route('admin.lich-lam-viec.update', $llv->MaLichLamViec) }}"
                                        data-mabacsi="{{ $llv->MaBacSi }}"
                                        data-maphong="{{ $llv->MaPhong }}"
                                        data-ngaylamviec="{{ \Carbon\Carbon::parse($llv->NgayLamViec)->format('Y-m-d') }}"
                                        data-calamviec="{{ $llv->CaLamViec }}"
                                        data-giobatdau="{{ substr($llv->GioBatDau, 0, 5) }}"
                                        data-gioketthuc="{{ substr($llv->GioKetThuc, 0, 5) }}"
                                        data-soluongtoida="{{ $llv->SoLuongToiDa }}"
                                        data-trangthai="{{ $llv->TrangThai }}"
                                    >Sửa</button>

                                    <form action="{{ route('admin.lich-lam-viec.destroy', $llv->MaLichLamViec) }}" method="POST" onsubmit="return confirm('Xóa ca làm việc này?');" style="margin:0;">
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
                        <td colspan="{{ $role === 'admin' ? 8 : 7 }}" class="empty-row">Chưa có lịch làm việc nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($role === 'admin')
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
                title.textContent = 'Cập Nhật Ca Làm Việc Bác Sĩ';
                submitBtn.textContent = 'Lưu Cập Nhật';
                cancelBtn.style.display = 'inline-block';

                document.getElementById('f_MaBacSi').value = btn.getAttribute('data-mabacsi') || '';
                document.getElementById('f_MaPhong').value = btn.getAttribute('data-maphong') || '';
                document.getElementById('f_NgayLamViec').value = btn.getAttribute('data-ngaylamviec') || '';
                document.getElementById('f_CaLamViec').value = btn.getAttribute('data-calamviec') || 'Ca sáng';
                document.getElementById('f_GioBatDau').value = btn.getAttribute('data-giobatdau') || '07:00';
                document.getElementById('f_GioKetThuc').value = btn.getAttribute('data-gioketthuc') || '11:30';
                document.getElementById('f_SoLuongToiDa').value = btn.getAttribute('data-soluongtoida') || 10;
                document.getElementById('f_TrangThai').value = btn.getAttribute('data-trangthai') || 'Mo';
                form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        cancelBtn.addEventListener('click', function () {
            form.reset();
            form.action = form.getAttribute('data-store-url');
            methodInput.value = 'POST';
            title.textContent = 'Thêm Ca Làm Việc Bác Sĩ';
            submitBtn.textContent = 'Thêm Ca Làm Việc';
            cancelBtn.style.display = 'none';
        });
    });
</script>
@endif
@endsection
