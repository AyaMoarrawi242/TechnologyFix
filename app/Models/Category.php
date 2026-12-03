<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Melbedran\Multira\Traits\Translatable;

class Category extends Model
{
    use Translatable;
    protected $fillable = [
        'name',
        'description',
        'status',
    ];
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }


    public function getTranslatableAttributes(): array
    {
        return [
            'name',
            'description',

        ];
    }
}
