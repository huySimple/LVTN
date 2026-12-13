<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Admin extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'MaAdmin';

    public $timestamps = false;

    protected $fillable = ['MaUser'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'MaUser', 'MaUser');
    }
}
