@php
    $role = auth()->check() ? auth()->user()->VaiTro : 'admin';
    $layout = in_array($role, ['admin', 'bacsi', 'letan', 'benhnhan']) ? $role . '.layout' : 'admin.layout';
    $unreadCount = $thongBaos->where('DaDoc', false)->count();
@endphp

@extends($layout)

@section('title', $role === 'benhnhan' ? 'Thông Báo Của Tôi' : 'Quản Lý Thông Báo Hệ Thống')

@section('styles')
    @vite(['resources/css/admin/thongbao.css'])
@endsection

@section('content')
<div class="admin-page-card">
    <div class="admin-page-header">
        <div>
            <h3>{{ $role === 'benhnhan' ? 'Thông Báo Của Tôi' : 'Thông Báo Gửi Đến Người Dùng' }}</h3>
            <span class="admin-page-count">
                Tổng cộng: {{ $thongBaos->count() }} thông báo ({{ $unreadCount }} chưa đọc)
            </span>
        </div>

        @if($role === 'benhnhan' && $unreadCount > 0)
            <form action="{{ route('benhnhan.thong-bao.read-all') }}" method="POST" style="margin:0;">
                @csrf
                @method('PUT')
                <button type="submit" class="btn-mark-all-read">
                    Xác nhận đã đọc tất cả ({{ $unreadCount }})
                </button>
            </form>
        @endif
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã TB</th>
                    @if($role !== 'benhnhan')
                        <th>Người Nhận</th>
                    @endif
                    <th>Tiêu Đề</th>
                    <th>Nội Dung</th>
                    <th>Thời Gian Tạo</th>
                    <th>Trạng Thái</th>
                    @if($role === 'benhnhan')
                        <th>Thao Tác</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($thongBaos as $tb)
                    <tr class="{{ !$tb->DaDoc ? 'row-unread' : '' }}">
                        <td class="cell-code">#{{ $tb->MaThongBao }}</td>
                        @if($role !== 'benhnhan')
                            <td><strong>{{ $tb->user->HoTen ?? 'Người dùng' }}</strong></td>
                        @endif
                        <td class="cell-title">{{ $tb->TieuDe }}</td>
                        <td class="cell-content">{{ $tb->NoiDung }}</td>
                        <td class="cell-muted">{{ $tb->NgayTao ? \Carbon\Carbon::parse($tb->NgayTao)->format('d/m/Y H:i') : '---' }}</td>
                        <td>
                            @if($tb->DaDoc)
                                <span class="badge-read">Đã đọc</span>
                            @else
                                <span class="badge-unread">Chưa đọc</span>
                            @endif
                        </td>
                        @if($role === 'benhnhan')
                            <td>
                                @if(!$tb->DaDoc)
                                    <form action="{{ route('benhnhan.thong-bao.read', $tb->MaThongBao) }}" method="POST" style="margin:0;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn-confirm-read">
                                            Xác nhận đã đọc
                                        </button>
                                    </form>
                                @else
                                    <span class="text-already-read">Đã xem</span>
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-row">Chưa có thông báo nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
