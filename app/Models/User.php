<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'MaUser';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'HoTen',
        'Email',
        'MatKhau',
        'SoDienThoai',
        'NgaySinh',
        'GioiTinh',
        'DiaChi',
        'VaiTro',
        'TrangThai',
        'NgayTao',
    ];

    protected $hidden = [
        'MatKhau',
    ];

    public function getAuthPasswordName(): string
    {
        return 'MatKhau';
    }

    public function getAuthPassword(): string
    {
        return $this->MatKhau;
    }

    public function admin()
    {
        return $this->hasOne(Admin::class, 'MaUser', 'MaUser');
    }

    public function bacsi()
    {
        return $this->hasOne(BacSi::class, 'MaUser', 'MaUser');
    }

    public function letan()
    {
        return $this->hasOne(LeTan::class, 'MaUser', 'MaUser');
    }

    public function benhnhan()
    {
        return $this->hasOne(BenhNhan::class, 'MaUser', 'MaUser');
    }
}
