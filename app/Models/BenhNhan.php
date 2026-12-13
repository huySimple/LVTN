<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BenhNhan extends Model
{
    protected $table = 'benhnhan';
    protected $primaryKey = 'MaBenhNhan';
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'MaUser',
        'MaBenhNhanCode',
        'CCCD',
        'TienSuBenh',
        'DiUng',
        'NguoiLienHeKhanCap',
        'NgayTao',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'MaUser', 'MaUser');
    }

    public function lichhen(): HasMany
    {
        return $this->hasMany(LichHen::class, 'MaBenhNhan', 'MaBenhNhan');
    }
}
