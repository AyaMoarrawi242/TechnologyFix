<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HrDepartment extends Model
{
    protected $fillable = [
        'name',
        'description',
        'status',
        'manager_id',
    ];
    public function employees(): HasMany
    {
        return $this->hasMany(HrEmployee::class, 'department_id');
    }
    public function manager(): BelongsTo
    {
        return $this->belongsTo(HrEmployee::class, 'manager_id');
    }
}
