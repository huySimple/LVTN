<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhongKham extends Model
{
    protected $table = 'phongkham';
    protected $primaryKey = 'MaPhong';

    public $timestamps = false;

    protected $fillable = [
        'TenPhong',
        'LoaiPhong',
        'Tang',
        'TrangThai',
    ];

    public function lichlamviec(): HasMany
    {
        return $this->hasMany(LichLamViec::class, 'MaPhong', 'MaPhong');
    }

    public function lichhen(): HasMany
    {
        return $this->hasMany(LichHen::class, 'MaPhong', 'MaPhong');
    }
}
