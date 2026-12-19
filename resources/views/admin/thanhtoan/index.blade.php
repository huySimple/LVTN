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
                    <th>Biên Lai / Thao Tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($thanhToans as $tt)
                    @php
                        $receiptUrl = $tt->getReceiptUrl();
                        $hasReceipt = $receiptUrl !== null;
                        $maPhieu = $tt->lichhen->MaPhieuHen ?? ('#' . $tt->MaLichHen);
                        $patientName = $tt->lichhen->benhnhan->user->HoTen ?? 'Bệnh nhân';
                        $receiptTitle = 'Đối soát biên lai • ' . $maPhieu;
                        $soTienFormatted = number_format($tt->SoTien) . ' đ';
                        $vietQrUrl = $tt->getVietQrUrl();
                        $transferContent = $tt->getTransferContent();
                        $uploadReceiptRoute = $role === 'benhnhan'
                            ? route('benhnhan.thanh-toan.upload-receipt', $tt->MaThanhToan)
                            : '';
                        $confirmPayRoute = (in_array($role, ['letan', 'admin']) && $tt->TrangThai !== 'DaThanhToan')
                            ? route($role . '.thanh-toan.update', $tt->MaThanhToan)
                            : '';
                        $maGiaoDichText = $tt->MaGiaoDich ?? '';
                        $isPaid = $tt->TrangThai === 'DaThanhToan';
                        $hasPayOsOrderCode = preg_match('/^\d{6,16}$/', (string) $maGiaoDichText) === 1;
                        $payOsCheckoutRoute = $role === 'benhnhan'
                            ? route('benhnhan.thanh-toan.payos.checkout', $tt->MaThanhToan)
                            : '';
                        $payOsSyncRoute = in_array($role, ['benhnhan', 'letan', 'admin'])
                            ? route($role . '.thanh-toan.payos.sync', $tt->MaThanhToan)
                            : '';
                    @endphp
                    <tr>
                        <td class="cell-code">{{ $tt->MaGiaoDich ?? ('TT'.str_pad($tt->MaThanhToan, 4, '0', STR_PAD_LEFT)) }}</td>
                        <td>
                            <strong>{{ $maPhieu }}</strong>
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
                            @elseif($hasReceipt)
                                <span class="badge-uploaded">Đã gửi biên lai • Chờ duyệt</span>
                            @else
                                <span class="badge-pending">Chờ thanh toán</span>
                            @endif
                        </td>
                        <td>
                            <div class="tt-action-group">
                                @if(in_array($role, ['letan', 'admin']))
                                    @if(!$isPaid && $hasReceipt)
                                        <button
                                            type="button"
                                            class="btn-tt btn-tt-primary"
                                            onclick="openReceiptModal(@js($receiptUrl), @js($receiptTitle), @js($patientName), @js($maPhieu), @js($maGiaoDichText), @js($soTienFormatted), @js($confirmPayRoute))"
                                        >
                                            Xem biên lai & Xác nhận thu
                                        </button>
                                    @else
                                        @if($hasReceipt)
                                            <button
                                                type="button"
                                                class="btn-tt btn-tt-outline"
                                                onclick="openReceiptModal(@js($receiptUrl), @js($receiptTitle), @js($patientName), @js($maPhieu), @js($maGiaoDichText), @js($soTienFormatted), '')"
                                            >
                                                Xem biên lai
                                            </button>
                                        @endif

                                        @if(!$isPaid)
                                            @if($hasPayOsOrderCode)
                                                <form action="{{ $payOsSyncRoute }}" method="POST" style="margin:0;">
                                                    @csrf
                                                    <button type="submit" class="btn-tt btn-tt-outline">
                                                        Kiểm tra PayOS
                                                    </button>
                                                </form>
                                            @endif
                                            <form action="{{ $confirmPayRoute }}" method="POST" style="margin:0;">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn-tt btn-tt-success">
                                                    Xác nhận thu
                                                </button>
                                            </form>
                                        @elseif(!$hasReceipt)
                                            <span class="cell-subtext">Đã thu</span>
                                        @endif
                                    @endif
                                @else
                                    @if($hasReceipt)
                                        <button
                                            type="button"
                                            class="btn-tt btn-tt-outline"
                                            onclick="openReceiptModal(@js($receiptUrl), @js($receiptTitle), @js($patientName), @js($maPhieu), @js($maGiaoDichText), @js($soTienFormatted), '')"
                                        >
                                            Xem biên lai
                                        </button>
                                    @endif

                                    @if($role === 'benhnhan' && !$isPaid && $tt->PhuongThuc === 'ChuyenKhoan')
                                        <a href="{{ $payOsCheckoutRoute }}" class="btn-tt btn-tt-primary">
                                            Thanh toán PayOS (QR)
                                        </a>
                                        @if($hasPayOsOrderCode)
                                            <form action="{{ $payOsSyncRoute }}" method="POST" style="margin:0;">
                                                @csrf
                                                <button type="submit" class="btn-tt btn-tt-outline">
                                                    Kiểm tra PayOS
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                    @if(!$hasReceipt && ($isPaid || $tt->PhuongThuc !== 'ChuyenKhoan'))
                                        <span class="cell-subtext">---</span>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty-row">Chưa có giao dịch thanh toán nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL XEM ẢNH BIÊN LAI & XÁC NHẬN THU -->
<div class="tt-modal-backdrop" id="receiptViewModal" onclick="if (event.target === this) closeReceiptModal();">
    <div class="tt-modal-box">
        <div class="tt-modal-header">
            <h4 id="receiptModalTitle">Ảnh biên lai chuyển khoản</h4>
            <button type="button" class="tt-modal-close" onclick="closeReceiptModal()">&times;</button>
        </div>

        <div class="tt-bank-meta" style="margin-bottom: 12px;">
            <div class="tt-bank-meta-item">
                <span>Bệnh nhân</span>
                <strong id="receiptPatientName">---</strong>
            </div>
            <div class="tt-bank-meta-item">
                <span>Mã phiếu hẹn</span>
                <strong id="receiptMaPhieu">---</strong>
            </div>
            <div class="tt-bank-meta-item">
                <span>Mã giao dịch</span>
                <strong id="receiptMaGd">---</strong>
            </div>
            <div class="tt-bank-meta-item">
                <span>Số tiền cần thu</span>
                <strong id="receiptAmount" style="color: #059669;">0 đ</strong>
            </div>
        </div>

        <img id="receiptModalImg" src="" alt="Biên lai chuyển khoản" class="tt-receipt-full-img">

        <div style="margin-top: 12px; display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap;">
            <a id="receiptOpenFullLink" href="#" target="_blank" rel="noopener" class="btn-tt btn-tt-outline">
                Mở ảnh gốc
            </a>

            <form id="receiptConfirmForm" method="POST" style="margin: 0; display: none;">
                @csrf
                @method('PUT')
                <input type="hidden" name="PhuongThuc" value="ChuyenKhoan">
                <button type="submit" class="btn-tt btn-tt-success" style="padding: 9px 16px; font-size: 13px;">
                    Xác nhận đã nhận tiền & Thu viện phí
                </button>
            </form>
        </div>
    </div>
</div>

@if($role === 'benhnhan')
<!-- MODAL QUÉT VIETQR & TẢI BIÊN LAI CHO BỆNH NHÂN -->
<div class="tt-modal-backdrop" id="qrUploadModal" onclick="if (event.target === this) closeQrUploadModal();">
    <div class="tt-modal-box">
        <div class="tt-modal-header">
            <h4 id="qrModalTitle">Thanh toán chuyển khoản VietQR</h4>
            <button type="button" class="tt-modal-close" onclick="closeQrUploadModal()">&times;</button>
        </div>

        <div class="tt-qr-preview-wrap">
            <img id="qrModalImg" src="" alt="Mã VietQR thanh toán">
        </div>

        <div class="tt-bank-meta">
            <div class="tt-bank-meta-item">
                <span>Ngân hàng</span>
                <strong>{{ config('services.vietqr.bank_name', 'Techcombank (TCB)') }}</strong>
            </div>
            <div class="tt-bank-meta-item">
                <span>Số tài khoản</span>
                <strong>
                    <span id="qrBankAccountNo">{{ config('services.vietqr.account_no', '19030000000000') }}</span>
                    <button type="button" class="tt-copy-btn" onclick="copyTextValue(document.getElementById('qrBankAccountNo').textContent, this)">Sao chép</button>
                </strong>
            </div>
            <div class="tt-bank-meta-item">
                <span>Chủ tài khoản</span>
                <strong>{{ config('services.vietqr.account_name', 'PHONG KHAM NOI TONG QUAT TH') }}</strong>
            </div>
            <div class="tt-bank-meta-item">
                <span>Số tiền</span>
                <strong id="qrModalAmount" style="color: #059669;">0 đ</strong>
            </div>
            <div class="tt-bank-meta-item full">
                <span>Nội dung chuyển khoản</span>
                <strong>
                    <span id="qrModalContent"></span>
                    <button type="button" class="tt-copy-btn" onclick="copyTextValue(document.getElementById('qrModalContent').textContent, this)">Sao chép</button>
                </strong>
            </div>
        </div>

        <form id="qrUploadForm" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="tt-form-group">
                <label for="modalAnhBienLai">Tải ảnh chụp biên lai chuyển khoản *</label>
                <input type="file" id="modalAnhBienLai" name="AnhBienLai" accept="image/jpeg,image/png,image/webp" required>
            </div>
            <div class="tt-form-group">
                <label for="modalMaGiaoDich">Mã giao dịch ngân hàng (không bắt buộc)</label>
                <input type="text" id="modalMaGiaoDich" name="MaGiaoDich" maxlength="100" placeholder="VD: FT26352...">
            </div>
            <button type="submit" class="btn-tt btn-tt-primary" style="width: 100%; justify-content: center; padding: 10px 14px; font-size: 13px;">
                Gửi biên lai để lễ tân xác nhận
            </button>
        </form>
    </div>
</div>
@endif

<script>
    function openReceiptModal(url, title, patientName, maPhieu, maGd, amountText, confirmUrl) {
        document.getElementById('receiptModalTitle').textContent = title || 'Ảnh biên lai chuyển khoản';
        document.getElementById('receiptModalImg').src = url;
        document.getElementById('receiptOpenFullLink').href = url;
        document.getElementById('receiptPatientName').textContent = patientName || '---';
        document.getElementById('receiptMaPhieu').textContent = maPhieu || '---';
        document.getElementById('receiptMaGd').textContent = maGd || '---';
        document.getElementById('receiptAmount').textContent = amountText || '---';

        var confirmForm = document.getElementById('receiptConfirmForm');
        if (confirmUrl) {
            confirmForm.action = confirmUrl;
            confirmForm.style.display = 'inline-block';
        } else {
            confirmForm.action = '';
            confirmForm.style.display = 'none';
        }

        document.getElementById('receiptViewModal').classList.add('open');
    }

    function closeReceiptModal() {
        document.getElementById('receiptViewModal').classList.remove('open');
    }

    function openQrUploadModal(id, maPhieu, amountText, qrUrl, contentText, actionUrl, maGiaoDich) {
        var modal = document.getElementById('qrUploadModal');
        if (!modal) return;
        document.getElementById('qrModalTitle').textContent = 'Chuyển khoản phiếu hẹn ' + maPhieu;
        document.getElementById('qrModalImg').src = qrUrl;
        document.getElementById('qrModalAmount').textContent = amountText;
        document.getElementById('qrModalContent').textContent = contentText;
        document.getElementById('qrUploadForm').action = actionUrl;
        document.getElementById('modalMaGiaoDich').value = maGiaoDich || '';
        document.getElementById('modalAnhBienLai').value = '';
        modal.classList.add('open');
    }

    function closeQrUploadModal() {
        var modal = document.getElementById('qrUploadModal');
        if (modal) modal.classList.remove('open');
    }

    function copyTextValue(text, btn) {
        if (!navigator.clipboard) return;
        navigator.clipboard.writeText(text.trim()).then(function () {
            var old = btn.textContent;
            btn.textContent = 'Đã chép';
            setTimeout(function () { btn.textContent = old; }, 1500);
        });
    }
</script>
@endsection
