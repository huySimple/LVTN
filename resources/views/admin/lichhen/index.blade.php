@php
    $role = auth()->check() ? auth()->user()->VaiTro : 'admin';
    $layout = in_array($role, ['admin', 'bacsi', 'letan', 'benhnhan']) ? $role . '.layout' : 'admin.layout';
@endphp

@extends($layout)

@section('title', $role === 'bacsi' ? (!empty($isAllDoctorView) ? 'Tất Cả Lịch Khám' : 'Lịch Khám Bệnh Nhân Hôm Nay') : 'Quản Lý Lịch Hẹn Khám')

@section('styles')
    @vite(['resources/css/admin/lichhen.css'])
@endsection

@section('content')
<div class="admin-page-card">
    <div class="admin-page-header">
        <h3>
            @if($role === 'bacsi')
                {{ !empty($isAllDoctorView) ? 'Tất Cả Lịch Khám Bệnh Nhân' : 'Lịch Khám Bệnh Nhân Hôm Nay (' . now()->format('d/m/Y') . ')' }}
            @else
                Danh Sách Lịch Hẹn Khám
            @endif
        </h3>
        <span class="admin-page-count">Tổng cộng: {{ $lichHens->count() }} lịch hẹn</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã Phiếu / STT</th>
                    <th>Bệnh Nhân</th>
                    <th>Bác Sĩ / Phòng Khám</th>
                    <th>Dịch Vụ / Loại Lịch</th>
                    <th>Thời Gian Khám</th>
                    <th>Lý Do Khám</th>
                    <th>Trạng Thái</th>
                    <th>Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lichHens as $lh)
                    <tr>
                        <td class="cell-code">
                            <div>{{ $lh->MaPhieuHen ?? ('#'.$lh->MaLichHen) }}</div>
                            @if(!empty($lh->SoThuTu))
                                <div class="cell-subtext">STT: <strong>{{ $lh->SoThuTu }}</strong></div>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $lh->benhnhan->user->HoTen ?? 'Bệnh nhân' }}</strong>
                            <div class="cell-subtext">{{ $lh->benhnhan->user->SoDienThoai ?? '' }}</div>
                        </td>
                        <td>
                            <div>{{ $lh->bacsi->user->HoTen ?? 'Chưa chỉ định' }}</div>
                            <div class="cell-subtext">{{ $lh->phongkham->TenPhong ?? 'Phòng khám nội' }}</div>
                        </td>
                        <td>
                            <div>{{ $lh->dichvu->TenDichVu ?? 'Khám tổng quát' }}</div>
                            <div class="cell-subtext">{{ ($lh->LoaiLichHen ?? 'DatTruoc') === 'DatTruoc' ? 'Đặt trước' : $lh->LoaiLichHen }}</div>
                        </td>
                        <td>
                            <div>{{ \Carbon\Carbon::parse($lh->NgayHen)->format('d/m/Y') }} - {{ substr($lh->GioHen, 0, 5) }}</div>
                            @if(!empty($lh->ThoiGianCheckIn))
                                <div class="cell-subtext">Check-in: {{ \Carbon\Carbon::parse($lh->ThoiGianCheckIn)->format('H:i d/m') }}</div>
                            @endif
                        </td>
                        <td class="cell-reason">{{ $lh->LyDoKham ?? '---' }}</td>
                        <td>
                            @switch($lh->TrangThai)
                                @case('ChoXacNhan')
                                    <span class="badge-status badge-warning">Chờ xác nhận</span>
                                    @break
                                @case('DaXacNhan')
                                    <span class="badge-status badge-info">Đã xác nhận</span>
                                    @break
                                @case('ChoKham')
                                    <span class="badge-status badge-warning">Chờ khám</span>
                                    @break
                                @case('DangKham')
                                    <span class="badge-status badge-info">Đang khám</span>
                                    @break
                                @case('HoanThanh')
                                    <span class="badge-status badge-success">Hoàn thành</span>
                                    @break
                                @case('DaHuy')
                                    <span class="badge-status badge-danger">Đã hủy</span>
                                    @break
                                @default
                                    <span class="badge-status badge-secondary">{{ $lh->TrangThai }}</span>
                            @endswitch
                        </td>

                        @if(in_array($role, ['letan', 'admin']))
                            <td>
                                <div class="action-btn-group">
                                    @if($lh->TrangThai === 'ChoXacNhan')
                                        <form action="{{ route($role . '.lich-hen.update', $lh->MaLichHen) }}" method="POST" class="inline-form">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="TrangThai" value="DaXacNhan">
                                            <button type="submit" class="btn-action btn-confirm">Xác nhận</button>
                                        </form>
                                        <form action="{{ route($role . '.lich-hen.update', $lh->MaLichHen) }}" method="POST" class="inline-form">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="TrangThai" value="DaHuy">
                                            <button type="submit" class="btn-action btn-cancel">Hủy</button>
                                        </form>
                                    @elseif($lh->TrangThai === 'DaXacNhan')
                                        <form action="{{ route($role . '.lich-hen.update', $lh->MaLichHen) }}" method="POST" class="inline-form">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="TrangThai" value="HoanThanh">
                                            <button type="submit" class="btn-action btn-complete">Hoàn thành</button>
                                        </form>
                                    @else
                                        <span class="cell-subtext">Đã xử lý</span>
                                    @endif
                                </div>
                            </td>
                        @elseif($role === 'bacsi')
                            <td>
                                @if($lh->TrangThai !== 'DaHuy')
                                    <a href="{{ route('bacsi.ket-qua-kham.index', ['lich_hen' => $lh->MaLichHen]) }}" class="btn-action btn-confirm" style="text-decoration:none; display:inline-block;">
                                        Khám lâm sàng
                                    </a>
                                @else
                                    <span class="cell-subtext">Đã hủy</span>
                                @endif
                            </td>
                        @elseif($role === 'benhnhan')
                            <td>
                                @if($lh->TrangThai === 'ChoXacNhan')
                                    <form action="{{ route('benhnhan.lich-hen.huy', $lh->MaLichHen) }}" method="POST" class="inline-form">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn-action btn-cancel">Hủy lịch</button>
                                    </form>
                                @else
                                    <span class="cell-subtext">---</span>
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-row">{{ ($role === 'bacsi' && empty($isAllDoctorView)) ? 'Hôm nay chưa có bệnh nhân nào khám.' : 'Chưa có lịch hẹn nào.' }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
