@php
    $role = auth()->check() ? auth()->user()->VaiTro : 'admin';
    $layout = in_array($role, ['admin', 'bacsi', 'letan', 'benhnhan']) ? $role . '.layout' : 'admin.layout';
@endphp

@extends($layout)

@section('title', $role === 'bacsi' ? 'Khám Lâm Sàng & Kê Đơn Thuốc' : 'Kết Quả Khám Bệnh')

@section('styles')
    @vite(['resources/css/admin/ketquakham.css'])
@endsection

@section('content')

@if($role === 'bacsi')
<div class="admin-page-card clinical-form-card">
    <div class="admin-page-header">
        <h3>Khu Vực Khám Lâm Sàng & Kê Đơn Thuốc</h3>
        <span class="admin-page-count">Ghi nhận sinh hiệu, chẩn đoán lâm sàng và kê đơn thuốc trực tiếp</span>
    </div>

    <div class="clinical-form-body">
        <form action="{{ route('bacsi.ket-qua-kham.store') }}" method="POST">
            @csrf

            <div class="section-subtitle">1. Chọn Ca Khám & Chỉ Số Sinh Hiệu</div>
            <div class="clinical-grid">
                <div class="clinical-full">
                    <label class="clinical-label" for="MaLichHen">Chọn ca khám / Bệnh nhân *</label>
                    <select id="MaLichHen" name="MaLichHen" class="clinical-control" required>
                        <option value="">-- Chọn phiếu hẹn bệnh nhân cần khám --</option>
                        @foreach($lichHensChoKham ?? [] as $lh)
                            <option
                                value="{{ $lh->MaLichHen }}"
                                data-lydo="{{ $lh->LyDoKham }}"
                                data-tiensu="{{ $lh->benhnhan->TienSuBenh ?? 'Không có' }}"
                                data-diung="{{ $lh->benhnhan->DiUng ?? 'Không có' }}"
                                {{ old('MaLichHen', $selectedLichHenId ?? '') == $lh->MaLichHen ? 'selected' : '' }}
                            >
                                [{{ $lh->MaPhieuHen ?? ('#'.$lh->MaLichHen) }}{{ $lh->SoThuTu ? ' - STT '.$lh->SoThuTu : '' }}] {{ $lh->benhnhan->user->HoTen ?? 'Bệnh nhân' }} - {{ \Carbon\Carbon::parse($lh->NgayHen)->format('d/m/Y') }} ({{ substr($lh->GioHen, 0, 5) }}) - {{ $lh->dichvu->TenDichVu ?? 'Khám tổng quát' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="clinical-full patient-medical-alert" id="patientMedicalAlert" style="display: none;">
                    <div><strong>Tiền sử bệnh:</strong> <span id="infoTienSu">---</span></div>
                    <div><strong>Dị ứng:</strong> <span id="infoDiUng" class="text-danger">---</span></div>
                </div>
            </div>

            <div class="vitals-grid" style="display:grid; grid-template-columns: repeat(7, 1fr); gap: 10px; margin-top: 14px; margin-bottom: 18px;">
                <div>
                    <label class="clinical-label">HA Tâm thu (mmHg)</label>
                    <input type="number" name="HuyetApTamThu" class="clinical-control" value="{{ old('HuyetApTamThu', 120) }}" placeholder="120">
                </div>
                <div>
                    <label class="clinical-label">HA Tâm trương</label>
                    <input type="number" name="HuyetApTamTruong" class="clinical-control" value="{{ old('HuyetApTamTruong', 80) }}" placeholder="80">
                </div>
                <div>
                    <label class="clinical-label">Nhịp tim (l/p)</label>
                    <input type="number" name="NhipTim" class="clinical-control" value="{{ old('NhipTim', 75) }}" placeholder="75">
                </div>
                <div>
                    <label class="clinical-label">Nhiệt độ (°C)</label>
                    <input type="number" step="0.1" name="NhietDo" class="clinical-control" value="{{ old('NhietDo', '36.7') }}" placeholder="36.7">
                </div>
                <div>
                    <label class="clinical-label">Cân nặng (kg)</label>
                    <input type="number" step="0.1" name="CanNang" class="clinical-control" value="{{ old('CanNang', 60) }}" placeholder="60">
                </div>
                <div>
                    <label class="clinical-label">Chiều cao (cm)</label>
                    <input type="number" step="0.1" name="ChieuCao" class="clinical-control" value="{{ old('ChieuCao', 165) }}" placeholder="165">
                </div>
                <div>
                    <label class="clinical-label">SpO2 (%)</label>
                    <input type="number" name="SpO2" class="clinical-control" value="{{ old('SpO2', 99) }}" placeholder="99">
                </div>
            </div>

            <div class="section-subtitle">2. Khám Lâm Sàng & Chẩn Đoán</div>
            <div class="clinical-grid">
                <div>
                    <label class="clinical-label" for="TrieuChung">Triệu chứng lâm sàng</label>
                    <textarea id="TrieuChung" name="TrieuChung" class="clinical-control" placeholder="Mô tả triệu chứng khi thăm khám...">{{ old('TrieuChung') }}</textarea>
                </div>

                <div>
                    <label class="clinical-label" for="ChanDoan">Chẩn đoán bệnh *</label>
                    <textarea id="ChanDoan" name="ChanDoan" class="clinical-control" placeholder="Nhập kết luận chẩn đoán bệnh..." required>{{ old('ChanDoan') }}</textarea>
                </div>

                <div>
                    <label class="clinical-label" for="KetQuaKham">Kết quả khám chi tiết</label>
                    <textarea id="KetQuaKham" name="KetQuaKham" class="clinical-control" placeholder="VD: Tim nhịp đều, phổi thông khí rõ, bụng mềm...">{{ old('KetQuaKham') }}</textarea>
                </div>

                <div>
                    <label class="clinical-label" for="HuongDieuTri">Hướng điều trị</label>
                    <textarea id="HuongDieuTri" name="HuongDieuTri" class="clinical-control" placeholder="VD: Điều trị nội khoa ngoại trú, dùng thuốc theo đơn...">{{ old('HuongDieuTri') }}</textarea>
                </div>

                <div>
                    <label class="clinical-label" for="LoiDanBacSi">Lời dặn của bác sĩ</label>
                    <input type="text" id="LoiDanBacSi" name="LoiDanBacSi" class="clinical-control" value="{{ old('LoiDanBacSi') }}" placeholder="VD: Ăn nhạt, nghỉ ngơi hợp lý, uống thuốc đúng giờ">
                </div>

                <div>
                    <label class="clinical-label" for="NgayTaiKham">Ngày hẹn tái khám (nếu có)</label>
                    <input type="date" id="NgayTaiKham" name="NgayTaiKham" class="clinical-control" min="{{ date('Y-m-d') }}" value="{{ old('NgayTaiKham') }}">
                </div>
            </div>

            <div class="rx-inline-header">
                <div class="section-subtitle" style="margin: 0; border: none; padding: 0;">3. Kê Đơn Thuốc Điều Trị (Trực tiếp trong ca khám)</div>
                <button type="button" id="addMedicineRowBtn" class="btn-add-med">+ Thêm thuốc vào đơn</button>
            </div>

            <div id="medicineRowsContainer" class="rx-rows-container">
                <div class="rx-med-row">
                    <div>
                        <label class="clinical-label">Thuốc điều trị</label>
                        <select name="MaThuoc[]" class="clinical-control">
                            <option value="">-- Chọn thuốc (Bỏ trống nếu không kê đơn) --</option>
                            @foreach($thuocs ?? [] as $th)
                                <option value="{{ $th->MaThuoc }}">
                                    {{ $th->TenThuoc }} ({{ $th->HoatChat ?? '' }} - {{ number_format($th->DonGia) }}đ/{{ $th->DonViTinh ?? 'viên' }} - Tồn: {{ $th->SoLuongTon }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="clinical-label">Số lượng</label>
                        <input type="number" name="SoLuong[]" class="clinical-control" min="1" value="10">
                    </div>

                    <div>
                        <label class="clinical-label">Liều dùng</label>
                        <input type="text" name="LieuDung[]" class="clinical-control" value="1 viên/lần" placeholder="VD: 1 viên/lần">
                    </div>

                    <div>
                        <label class="clinical-label">Tần suất</label>
                        <input type="text" name="TanSuatSuDung[]" class="clinical-control" value="2 lần/ngày" placeholder="VD: 2 lần/ngày">
                    </div>

                    <div>
                        <label class="clinical-label">Số ngày</label>
                        <input type="text" name="ThoiGianSuDung[]" class="clinical-control" value="5 ngày" placeholder="VD: 5 ngày">
                    </div>

                    <div>
                        <label class="clinical-label">Cách dùng</label>
                        <input type="text" name="HuongDanSuDung[]" class="clinical-control" value="Uống sau ăn" placeholder="VD: Uống sau ăn">
                    </div>

                    <div>
                        <button type="button" class="btn-remove-med" title="Xóa dòng thuốc">&times;</button>
                    </div>
                </div>
            </div>

            <div class="clinical-actions">
                <button type="submit" class="btn-clinical-primary">Hoàn Tất Khám & Lưu Đơn Thuốc</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectLh = document.getElementById('MaLichHen');
        const alertBox = document.getElementById('patientMedicalAlert');
        const infoTienSu = document.getElementById('infoTienSu');
        const infoDiUng = document.getElementById('infoDiUng');
        const trieuChungInput = document.getElementById('TrieuChung');

        function updatePatientInfo() {
            if (!selectLh) return;
            const opt = selectLh.options[selectLh.selectedIndex];
            if (opt && opt.value) {
                alertBox.style.display = 'flex';
                infoTienSu.textContent = opt.getAttribute('data-tiensu') || 'Không có';
                infoDiUng.textContent = opt.getAttribute('data-diung') || 'Không có';
                if (!trieuChungInput.value.trim() && opt.getAttribute('data-lydo')) {
                    trieuChungInput.value = opt.getAttribute('data-lydo');
                }
            } else {
                alertBox.style.display = 'none';
            }
        }

        if (selectLh) {
            selectLh.addEventListener('change', updatePatientInfo);
            updatePatientInfo();
        }

        const container = document.getElementById('medicineRowsContainer');
        const addBtn = document.getElementById('addMedicineRowBtn');

        function bindRemoveButtons() {
            if (!container) return;
            const removeBtns = container.querySelectorAll('.btn-remove-med');
            removeBtns.forEach(function (btn) {
                btn.onclick = function () {
                    if (container.querySelectorAll('.rx-med-row').length > 1) {
                        btn.closest('.rx-med-row').remove();
                    } else {
                        const firstSelect = container.querySelector('select');
                        if (firstSelect) firstSelect.value = '';
                    }
                };
            });
        }

        if (addBtn && container) {
            addBtn.addEventListener('click', function () {
                const firstRow = container.querySelector('.rx-med-row');
                if (!firstRow) return;
                const clone = firstRow.cloneNode(true);
                const select = clone.querySelector('select');
                if (select) select.value = '';
                container.appendChild(clone);
                bindRemoveButtons();
            });
            bindRemoveButtons();
        }
    });
</script>
@endif

<div class="admin-page-card">
    <div class="admin-page-header">
        <h3>Danh Sách Bệnh Án & Kết Quả Khám</h3>
        <span class="admin-page-count">Tổng cộng: {{ $ketQuaKhams->count() }} kết quả</span>
    </div>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã KQ</th>
                    <th>Phiếu Hẹn / Dịch Vụ</th>
                    <th>Bệnh Nhân</th>
                    <th>Bác Sĩ Khám</th>
                    <th>Chỉ Số Sinh Hiệu</th>
                    <th>Triệu Chứng & Chẩn Đoán</th>
                    <th>Hướng Điều Trị & Đơn Thuốc</th>
                    <th>Ngày Khám / Tái Khám</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ketQuaKhams as $kq)
                    <tr>
                        <td class="cell-code">KQ{{ str_pad($kq->MaKetQua, 3, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <strong>{{ $kq->lichhen->MaPhieuHen ?? ('#'.$kq->MaLichHen) }}</strong>
                            <div class="cell-subtext">{{ $kq->lichhen->dichvu->TenDichVu ?? 'Khám nội tổng quát' }}</div>
                        </td>
                        <td>
                            <strong>{{ $kq->lichhen->benhnhan->user->HoTen ?? 'Bệnh nhân' }}</strong>
                            <div class="cell-subtext">{{ $kq->lichhen->benhnhan->user->SoDienThoai ?? '' }}</div>
                        </td>
                        <td>{{ $kq->lichhen->bacsi->user->HoTen ?? 'Bác sĩ' }}</td>
                        <td>
                            <div class="cell-subtext">
                                @if($kq->HuyetApTamThu && $kq->HuyetApTamTruong)
                                    <div>HA: <strong>{{ $kq->HuyetApTamThu }}/{{ $kq->HuyetApTamTruong }}</strong> mmHg</div>
                                @endif
                                @if($kq->NhipTim)
                                    <div>Mạch: <strong>{{ $kq->NhipTim }}</strong> l/p {{ $kq->SpO2 ? '• SpO2: '.$kq->SpO2.'%' : '' }}</div>
                                @endif
                                @if($kq->NhietDo)
                                    <div>Nhiệt độ: <strong>{{ $kq->NhietDo }}°C</strong></div>
                                @endif
                                @if($kq->CanNang || $kq->ChieuCao)
                                    <div>{{ $kq->CanNang ? $kq->CanNang.'kg' : '' }} {{ $kq->ChieuCao ? '• '.$kq->ChieuCao.'cm' : '' }}</div>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="cell-diagnosis">{{ $kq->ChanDoan ?? '---' }}</div>
                            @if(!empty($kq->TrieuChung))
                                <div class="cell-subtext">Triệu chứng: {{ $kq->TrieuChung }}</div>
                            @endif
                            @if(!empty($kq->KetQuaKham))
                                <div class="cell-subtext">Khám: {{ $kq->KetQuaKham }}</div>
                            @endif
                        </td>
                        <td>
                            <div>{{ $kq->HuongDieuTri ?? '---' }}</div>
                            @if(!empty($kq->LoiDanBacSi))
                                <div class="cell-subtext">Lời dặn: {{ $kq->LoiDanBacSi }}</div>
                            @endif
                            @if($kq->donthuoc && $kq->donthuoc->count() > 0)
                                <div class="rx-summary-box">
                                    @foreach($kq->donthuoc as $dt)
                                        @foreach($dt->chitietdonthuoc ?? [] as $ct)
                                            <div class="rx-summary-item">
                                                • <strong>{{ $ct->thuoc->TenThuoc ?? 'Thuốc' }}</strong> ({{ $ct->SoLuong }} {{ $ct->thuoc->DonViTinh ?? 'viên' }}) - {{ $ct->LieuDung }}, {{ $ct->TanSuatSuDung }}
                                            </div>
                                        @endforeach
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td>
                            <div>
                                {{ $kq->NgayKham ? \Carbon\Carbon::parse($kq->NgayKham)->format('d/m/Y H:i') : '---' }}
                            </div>
                            @if(!empty($kq->NgayTaiKham))
                                <div class="cell-subtext">
                                    <span class="badge-revisit">Tái khám: {{ \Carbon\Carbon::parse($kq->NgayTaiKham)->format('d/m/Y') }}</span>
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-row">Chưa có kết quả khám bệnh nào.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
