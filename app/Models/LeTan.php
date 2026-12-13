<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeTan extends Model
{
    protected $table = 'letan';
    protected $primaryKey = 'MaLeTan';

    public $timestamps = false;

    protected $fillable = [
        'MaUser',
        'MaNhanVien',
        'NgayVaoLam',
        'TrangThai',
        'NgayTao'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'MaUser', 'MaUser');
    }
}
