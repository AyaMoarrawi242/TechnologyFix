<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SparePart extends Model
{
    protected $fillable = [
        'name',
        'sku', // كود او رمز القطعة
        'quantity',
        'unit_cost', // تكلفة الشراء
        'selling_price', // البيع 
        'status',
    ];

    public function repairPartUsages(): HasMany
    {
        return $this->hasMany(RepairPartUsage::class, 'spare_part_id');
    }
}
