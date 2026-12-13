<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DonThuoc extends Model
{
    protected $table = 'donthuoc';
    protected $primaryKey = 'MaDonThuoc';

    public $timestamps = false;

    protected $fillable = [
        'MaKetQua',
        'MaBacSi',
        'NgayKeDon',
        'LoiDan',
        'TongTien',
        'TrangThaiPhatThuoc',
    ];

    public function ketquakham(): BelongsTo
    {
        return $this->belongsTo(
            KetQuaKham::class,
            'MaKetQua',
            'MaKetQua'
        );
    }

    public function bacsi(): BelongsTo
    {
        return $this->belongsTo(BacSi::class, 'MaBacSi', 'MaBacSi');
    }

    public function chitietdonthuoc(): HasMany
    {
        return $this->hasMany(
            ChiTietDonThuoc::class,
            'MaDonThuoc',
            'MaDonThuoc'
        );
    }
}
