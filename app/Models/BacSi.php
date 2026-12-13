<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BacSi extends Model
{
    protected $table = 'bacsi';
    protected $primaryKey = 'MaBacSi';

    public $timestamps = false;

    protected $fillable = [
        'MaUser',
        'SoGiayPhepHanhNghe',
        'TrinhDoChuyenMon',
        'SoNamKinhNghiem',
        'GioiThieu',
        'PhiKham',
        'HinhAnh',
        'TrangThai',
        'NgayTao'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'MaUser', 'MaUser');
    }

    public function lichlamviec(): HasMany
    {
        return $this->hasMany(LichLamViec::class, 'MaBacSi', 'MaBacSi');
    }

    public function lichhen(): HasMany
    {
        return $this->hasMany(LichHen::class, 'MaBacSi', 'MaBacSi');
    }

    public function donthuoc(): HasMany
    {
        return $this->hasMany(DonThuoc::class, 'MaBacSi', 'MaBacSi');
    }
}

