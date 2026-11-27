<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Device extends Model
{
    protected $fillable = [
        'customer_id',
        'device_type',
        'brand', // الشركة المصنعة
        'model', // موديل الجهاز
        'serial_or_imei', // الرقم التعريفي للجهاز
        'notes',
    ];
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
    public function repairOrders(): HasMany
    {
        return $this->hasMany(RepairOrder::class, 'device_id');
    }
}
