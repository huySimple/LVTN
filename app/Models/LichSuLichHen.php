<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LichSuLichHen extends Model
{
    protected $table = 'lichsulichhen';
    protected $primaryKey = 'MaLichSu';

    public $timestamps = false;

    protected $fillable = [
        'MaLichHen',
        'MaUser',
        'TrangThaiCu',
        'TrangThaiMoi',
        'LyDoThayDoi',
        'ThoiGianThayDoi'
    ];

    public function lichhen(): BelongsTo
    {
        return $this->belongsTo(LichHen::class, 'MaLichHen', 'MaLichHen');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'MaUser', 'MaUser');
    }
}
