<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LichLamViec extends Model
{
    protected $table = 'lichlamviec';
    protected $primaryKey = 'MaLichLamViec';

    public $timestamps = false;

    protected $fillable = [
        'MaBacSi',
        'MaPhong',
        'NgayLamViec',
        'CaLamViec',
        'GioBatDau',
        'GioKetThuc',
        'SoLuongToiDa',
        'SoLuongDaDat',
        'TrangThai',
        'NgayTao',
    ];

    public function bacsi(): BelongsTo
    {
        return $this->belongsTo(BacSi::class, 'MaBacSi', 'MaBacSi');
    }

    public function phongkham(): BelongsTo
    {
        return $this->belongsTo(PhongKham::class, 'MaPhong', 'MaPhong');
    }

    public function lichhen(): HasMany
    {
        return $this->hasMany(LichHen::class, 'MaLichLamViec', 'MaLichLamViec');
    }
}
