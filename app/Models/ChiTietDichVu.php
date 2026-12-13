<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChiTietDichVu extends Model
{
    protected $table = 'chitiet_dichvu';
    protected $primaryKey = 'MaChiTietDV';

    public $timestamps = false;

    protected $fillable = [
        'MaLichHen',
        'MaDichVu',
        'SoLuong',
        'DonGia',
        'KetQua',
        'TrangThai',
        'NgayChiDinh',
    ];

    public function lichhen(): BelongsTo
    {
        return $this->belongsTo(LichHen::class, 'MaLichHen', 'MaLichHen');
    }

    public function dichvu(): BelongsTo
    {
        return $this->belongsTo(DichVu::class, 'MaDichVu', 'MaDichVu');
    }
}
