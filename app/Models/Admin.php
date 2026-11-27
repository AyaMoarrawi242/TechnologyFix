<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class Admin extends Authenticatable
{
    //إعطاء الموديل قدرات تسجيل الدخول
    use Notifiable;
    //يقدر يستقبل إشعارات (إيميل , تنبيه )
    protected $fillable = [
        'name',
        'email',
        'password',
        'super_admin',
    ];
    protected $hidden = [
        'password',
        'remember_token',
    ];
    protected function casts(): array
    {

        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'super_admin' => 'boolean',
        ];
    }
}
