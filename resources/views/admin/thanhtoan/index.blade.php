@php
    $role = auth()->check() ? auth()->user()->VaiTro : 'admin';
    $layout = in_array($role, ['admin', 'bacsi', 'letan', 'benhnhan']) ? $role . '.layout' : 'admin.layout';
@endphp

@extends($layout)

@section('title', 'Quản Lý Thanh Toán')

@section('styles')
    @vite(['resources/css/admin/thanhtoan.css'])
@endsection

@section('content')
<div class="admin-page-card">
    <div class="admin-page-header">
        <h3>Quản Lý Hóa Đơn & Giao Dịch Thanh Toán</h3>
        <span class="admin-page-count">Tổng cộng: {{ $thanhToans->count() }} giao dịch</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã GD</th>
                    <th>Phiếu Hẹn / Bệnh Nhân</th>
                    <th>Tiền Dịch Vụ</th>
                    <th>Tiền Thuốc</th>
                    <th>Tổng Thanh Toán</th>
                    <th>Phương Thức / Thu Ngân</th>
                    <th>Thời Gian</th>
                    <th>Trạng Thái</th>
                    @if(in_array($role, ['letan', 'admin']))
                        <th>Thao Tác</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($thanhToans as $tt)
                    <tr>
                        <td class="cell-code">{{ $tt->MaGiaoDich ?? ('TT'.str_pad($tt->MaThanhToan, 4, '0', STR_PAD_LEFT)) }}</td>
                        <td>
                            <strong>{{ $tt->lichhen->MaPhieuHen ?? ('#'.$tt->MaLichHen) }}</strong>
                            <div class="cell-subtext">{{ $tt->lichhen->benhnhan->user->HoTen ?? 'Bệnh nhân' }}</div>
                        </td>
                        <td>{{ number_format($tt->TienDichVu ?? 0) }} đ</td>
                        <td>{{ number_format($tt->TienThuoc ?? 0) }} đ</td>
                        <td class="cell-amount">{{ number_format($tt->SoTien) }} đ</td>
                        <td>
                            <div>{{ $tt->PhuongThuc == 'ChuyenKhoan' ? 'Chuyển khoản' : 'Tiền mặt' }}</div>
                            @if($tt->nguoiThu)
                                <div class="cell-subtext">Thu ngân: {{ $tt->nguoiThu->HoTen }}</div>
                            @endif
                        </td>
                        <td class="cell-muted">
                            {{ $tt->NgayThanhToan ? \Carbon\Carbon::parse($tt->NgayThanhToan)->format('d/m/Y H:i') : '---' }}
                        </td>
                        <td>
                            @if($tt->TrangThai == 'DaThanhToan')
                                <span class="badge-paid">Đã thanh toán</span>
                            @else
                                <span class="badge-pending">Chờ thanh toán</span>
                            @endif
                        </td>
                        @if(in_array($role, ['letan', 'admin']))
                            <td>
                                @if($tt->TrangThai !== 'DaThanhToan')
                                    <form action="{{ route($role . '.thanh-toan.update', $tt->MaThanhToan) }}" method="POST" style="margin:0;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" style="background:#0284c7; color:#fff; border:none; border-radius:6px; padding:6px 12px; font-size:12px; font-weight:600; cursor:pointer;">
                                            Xác nhận thu
                                        </button>
                                    </form>
                                @else
                                    <span class="cell-subtext">Đã thu</span>
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ in_array($role, ['letan', 'admin']) ? 9 : 8 }}" class="empty-row">Chưa có giao dịch thanh toán nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
