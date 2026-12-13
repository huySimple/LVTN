<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ThongBao extends Model
{
    protected $table = 'thongbao';
    protected $primaryKey = 'MaThongBao';

    public $timestamps = false;

    protected $fillable = [
        'MaUser',
        'MaLichHen',
        'TieuDe',
        'NoiDung',
        'DaDoc',
        'NgayTao'
    ];

    protected function casts(): array
    {
        return [
            'DaDoc' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'MaUser', 'MaUser');
    }

    public function lichhen(): BelongsTo
    {
        return $this->belongsTo(LichHen::class, 'MaLichHen', 'MaLichHen');
    }
}
