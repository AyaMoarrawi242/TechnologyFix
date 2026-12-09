<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;
use Melbedran\Multira\Traits\Translatable;

class Admin extends Authenticatable
{
    use Translatable;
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
    public function getTranslatableAttributes(): array
    {
        return [
            'name',
        ];
    }
}
// CRUD => Create , Read , Update , Delete ,
