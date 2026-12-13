<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Thuoc extends Model
{
    protected $table = 'thuoc';
    protected $primaryKey = 'MaThuoc';

    public $timestamps = false;

    protected $fillable = [
        'TenThuoc',
        'HoatChat',
        'DonViTinh',
        'DonGia',
        'SoLuongTon',
        'MoTa',
        'TrangThai'
    ];

    public function chitietdonthuoc(): HasMany
    {
        return $this->hasMany(
            ChiTietDonThuoc::class,
            'MaThuoc',
            'MaThuoc'
        );
    }
}

