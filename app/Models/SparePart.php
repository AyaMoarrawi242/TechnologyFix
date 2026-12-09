<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Melbedran\Multira\Traits\Translatable;

class SparePart extends Model
{
    use Translatable;
    protected $fillable = [
        'name',
        'sku', // كود او رمز القطعة
        //Stock Keeping Unit  وحدة قطع المخزون 
        'quantity',
        'unit_cost', // تكلفة الشراء
        'selling_price', // البيع 
        'status',
        'min_quantity',
        'max_quantity',
    ];

    public function repairPartUsages(): HasMany
    {
        return $this->hasMany(RepairPartUsage::class, 'spare_part_id');
    }
    protected function casts(): array
    {
        return [
            'unit_cost'     => 'decimal:2',
            'selling_price' => 'decimal:2',
        ];
    }
    public function getTranslatableAttributes(): array
    {
        return [
            'name',
        ];
    }
}
