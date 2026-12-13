<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class LichHen extends Model
{
    protected $table = 'lichhen';
    protected $primaryKey = 'MaLichHen';

    public $timestamps = false;

    /**
     * Sinh mã phiếu hẹn theo định dạng ymd + STT (VD: 261205A001).
     * Tự động thêm hậu tố -02, -03... nếu đã tồn tại để đảm bảo UNIQUE.
     */
    public static function generateMaPhieuHen($ngayHen, $soThuTu): string
    {
        $ymd = Carbon::parse($ngayHen)->format('ymd');
        $base = $ymd . $soThuTu;

        if (!self::where('MaPhieuHen', $base)->exists()) {
            return $base;
        }

        $seq = 2;
        while (self::where('MaPhieuHen', $base . '-' . str_pad($seq, 2, '0', STR_PAD_LEFT))->exists()) {
            $seq++;
        }

        return $base . '-' . str_pad($seq, 2, '0', STR_PAD_LEFT);
    }

    protected $fillable = [
        'MaBenhNhan',
        'MaBacSi',
        'MaLichLamViec',
        'MaDichVu',
        'MaPhong',
        'MaNguoiTao',
        'MaPhieuHen',
        'SoThuTu',
        'LoaiLichHen',
        'NgayHen',
        'GioHen',
        'ThoiGianCheckIn',
        'LyDoKham',
        'TrangThai',
        'LyDoHuy',
        'NgayTao',
        'NgayCapNhat',
    ];

    public function benhnhan(): BelongsTo
    {
        return $this->belongsTo(BenhNhan::class, 'MaBenhNhan', 'MaBenhNhan');
    }

    public function bacsi(): BelongsTo
    {
        return $this->belongsTo(BacSi::class, 'MaBacSi', 'MaBacSi');
    }

    public function lichlamviec(): BelongsTo
    {
        return $this->belongsTo(LichLamViec::class, 'MaLichLamViec', 'MaLichLamViec');
    }

    public function dichvu(): BelongsTo
    {
        return $this->belongsTo(DichVu::class, 'MaDichVu', 'MaDichVu');
    }

    public function phongkham(): BelongsTo
    {
        return $this->belongsTo(PhongKham::class, 'MaPhong', 'MaPhong');
    }

    public function nguoiTao(): BelongsTo
    {
        return $this->belongsTo(User::class, 'MaNguoiTao', 'MaUser');
    }

    public function ketquakham(): HasOne
    {
        return $this->hasOne(KetQuaKham::class, 'MaLichHen', 'MaLichHen');
    }

    public function chitietdichvu(): HasMany
    {
        return $this->hasMany(ChiTietDichVu::class, 'MaLichHen', 'MaLichHen');
    }

    public function thanhtoan(): HasMany
    {
        return $this->hasMany(ThanhToan::class, 'MaLichHen', 'MaLichHen');
    }

    public function thongbao(): HasMany
    {
        return $this->hasMany(ThongBao::class, 'MaLichHen', 'MaLichHen');
    }

    public function lichsu(): HasMany
    {
        return $this->hasMany(LichSuLichHen::class, 'MaLichHen', 'MaLichHen');
    }
}
