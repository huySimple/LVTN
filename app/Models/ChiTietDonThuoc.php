<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChiTietDonThuoc extends Model
{
    protected $table = 'chitietdonthuoc';
    protected $primaryKey = 'MaChiTiet';

    public $timestamps = false;

    protected $fillable = [
        'MaDonThuoc',
        'MaThuoc',
        'SoLuong',
        'LieuDung',
        'TanSuatSuDung',
        'ThoiGianSuDung',
        'HuongDanSuDung',
        'DonGia'
    ];

    public function donthuoc(): BelongsTo
    {
        return $this->belongsTo(
            DonThuoc::class,
            'MaDonThuoc',
            'MaDonThuoc'
        );
    }

    public function thuoc(): BelongsTo
    {
        return $this->belongsTo(Kho::class, 'MaThuoc', 'MaThuoc');
    }
}
