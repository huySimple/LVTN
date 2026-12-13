<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DichVu extends Model
{
    protected $table = 'dichvu';
    protected $primaryKey = 'MaDichVu';

    public $timestamps = false;

    protected $fillable = [
        'TenDichVu',
        'MoTa',
        'GiaTien',
        'ThoiLuong',
        'TrangThai'
    ];

    public function lichhen(): HasMany
    {
        return $this->hasMany(LichHen::class, 'MaDichVu', 'MaDichVu');
    }
}
