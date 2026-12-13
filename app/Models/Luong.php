<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Luong extends Model
{
    protected $table = 'luong';
    protected $primaryKey = 'MaLuong';

    public $timestamps = false;

    protected $fillable = [
        'MaUser',
        'Thang',
        'Nam',
        'LuongCoBan',
        'PhuCap',
        'Thuong',
        'KhauTru',
        'TongLuong',
        'NgayThanhToan',
        'TrangThai',
        'GhiChu'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'MaUser', 'MaUser');
    }
}
