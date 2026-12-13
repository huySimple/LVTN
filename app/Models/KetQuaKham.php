<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KetQuaKham extends Model
{
    protected $table = 'ketquakham';
    protected $primaryKey = 'MaKetQua';

    public $timestamps = false;

    protected $fillable = [
        'MaLichHen',
        'HuyetApTamThu',
        'HuyetApTamTruong',
        'NhipTim',
        'NhietDo',
        'CanNang',
        'ChieuCao',
        'SpO2',
        'TrieuChung',
        'ChanDoan',
        'KetQuaKham',
        'HuongDieuTri',
        'LoiDanBacSi',
        'NgayTaiKham',
        'NgayKham',
        'NgayTao',
    ];

    public function lichhen(): BelongsTo
    {
        return $this->belongsTo(LichHen::class, 'MaLichHen', 'MaLichHen');
    }

    public function donthuoc(): HasMany
    {
        return $this->hasMany(DonThuoc::class, 'MaKetQua', 'MaKetQua');
    }
}
