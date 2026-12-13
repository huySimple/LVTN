<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThanhToan extends Model
{
    protected $table = 'thanhtoan';
    protected $primaryKey = 'MaThanhToan';

    public $timestamps = false;

    protected $fillable = [
        'MaLichHen',
        'MaNguoiThu',
        'TienDichVu',
        'TienThuoc',
        'SoTien',
        'PhuongThuc',
        'MaGiaoDich',
        'TrangThai',
        'NgayThanhToan',
        'NgayTao',
    ];

    public function lichhen(): BelongsTo
    {
        return $this->belongsTo(LichHen::class, 'MaLichHen', 'MaLichHen');
    }

    public function nguoiThu(): BelongsTo
    {
        return $this->belongsTo(User::class, 'MaNguoiThu', 'MaUser');
    }
}
