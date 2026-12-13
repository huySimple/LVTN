@php
    $role = auth()->check() ? auth()->user()->VaiTro : 'admin';
    $layout = in_array($role, ['admin', 'bacsi', 'letan', 'benhnhan']) ? $role . '.layout' : 'admin.layout';
@endphp

@extends($layout)

@section('title', 'Đơn Thuốc')

@section('styles')
    @vite(['resources/css/admin/donthuoc.css'])
@endsection

@section('content')
<div class="admin-page-card">
    <div class="admin-page-header">
        <h3>Danh Sách Đơn Thuốc</h3>
        <span class="admin-page-count">Tổng cộng: {{ $donThuocs->count() }} đơn thuốc</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã Đơn</th>
                    <th>Bệnh Nhân</th>
                    <th>Bác Sĩ Kê Đơn</th>
                    <th>Chi Tiết Thuốc</th>
                    <th>Lời Dặn</th>
                    <th>Tổng Tiền</th>
                    <th>Trạng Thái Phát Thuốc</th>
                    <th>Ngày Kê Đơn</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donThuocs as $dt)
                    <tr>
                        <td class="cell-code">DT{{ str_pad($dt->MaDonThuoc, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <strong>{{ $dt->ketquakham->lichhen->benhnhan->user->HoTen ?? 'Bệnh nhân' }}</strong>
                            <div class="cell-subtext">Chẩn đoán: {{ $dt->ketquakham->ChanDoan ?? '---' }}</div>
                        </td>
                        <td>{{ $dt->bacsi->user->HoTen ?? 'Bác sĩ' }}</td>
                        <td>
                            @if($dt->chitietdonthuoc && $dt->chitietdonthuoc->count() > 0)
                                <ul class="med-list">
                                    @foreach($dt->chitietdonthuoc as $ct)
                                        <li>
                                            <strong>{{ $ct->thuoc->TenThuoc ?? 'Thuốc' }}</strong>
                                            ({{ $ct->SoLuong }} {{ $ct->thuoc->DonViTinh ?? 'viên' }})
                                            <div class="cell-subtext">{{ $ct->LieuDung }} - {{ $ct->TanSuatSuDung }} ({{ $ct->ThoiGianSuDung }}) - {{ $ct->HuongDanSuDung }}</div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="cell-subtext">Chưa có chi tiết thuốc</span>
                            @endif
                        </td>
                        <td>{{ $dt->LoiDan ?? '---' }}</td>
                        <td class="cell-amount">{{ number_format($dt->TongTien ?? 0) }} đ</td>
                        <td>
                            @if(($dt->TrangThaiPhatThuoc ?? 'ChuaPhat') === 'DaPhat')
                                <span style="background:#d1fae5; color:#065f46; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:600;">Đã phát thuốc</span>
                            @else
                                <span style="background:#fef3c7; color:#92400e; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:600;">Chờ phát thuốc</span>
                            @endif
                        </td>
                        <td>{{ $dt->NgayKeDon ? \Carbon\Carbon::parse($dt->NgayKeDon)->format('d/m/Y H:i') : '---' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-row">Chưa có đơn thuốc nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
