<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Melbedran\Multira\Traits\Translatable;

class Product extends Model
{
    use Translatable;
    protected $fillable = [
        'category_id',
        'name',
        'description',
        'image',
        'price',
        'quantity',
        'status',
    ];
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }
    public function getTranslatableAttributes(): array
    {
        return [
            'name',
            'description',
        ];
    }
}
