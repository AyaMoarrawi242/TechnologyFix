<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Melbedran\Multira\Traits\Translatable;

class HrDepartment extends Model
{
    use Translatable;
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
    public function getTranslatableAttributes(): array
    {
        return [
            'name',
            'description',
            'status',
        ];
    }
}
