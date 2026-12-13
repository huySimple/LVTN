@extends((auth()->check() && in_array(auth()->user()->VaiTro, ['admin', 'bacsi', 'letan', 'benhnhan'])) ? auth()->user()->VaiTro . '.layout' : 'admin.layout')

@section('title', 'Lịch Sử Lịch Hẹn')

@section('styles')
    @vite(['resources/css/admin/lichsulichhen.css'])
@endsection

@section('content')
<div class="admin-page-card">
    <div class="admin-page-header">
        <h3>Lịch Sử Thay Đổi Lịch Hẹn</h3>
        <span class="admin-page-count">Tổng cộng: {{ $lichSuLichHens->count() }} bản ghi</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã LS</th>
                    <th>Phiếu Hẹn</th>
                    <th>Bệnh Nhân</th>
                    <th>Người Thực Hiện</th>
                    <th>Trạng Thái Cũ</th>
                    <th>Trạng Thái Mới</th>
                    <th>Lý Do Thay Đổi</th>
                    <th>Thời Gian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lichSuLichHens as $ls)
                    <tr>
                        <td class="cell-code">#{{ $ls->MaLichSu }}</td>
                        <td><strong>{{ $ls->lichhen->MaPhieuHen ?? ('#'.$ls->MaLichHen) }}</strong></td>
                        <td>{{ $ls->lichhen->benhnhan->user->HoTen ?? 'Bệnh nhân' }}</td>
                        <td>{{ $ls->user->HoTen ?? 'Hệ thống' }}</td>
                        <td>{{ $ls->TrangThaiCu ?? '---' }}</td>
                        <td><strong>{{ $ls->TrangThaiMoi ?? '---' }}</strong></td>
                        <td>{{ $ls->LyDoThayDoi ?? '---' }}</td>
                        <td>{{ $ls->ThoiGianThayDoi ? \Carbon\Carbon::parse($ls->ThoiGianThayDoi)->format('d/m/Y H:i') : '---' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-row">Chưa có lịch sử lịch hẹn nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
