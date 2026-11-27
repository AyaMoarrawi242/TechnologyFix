<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'repair_order_id',
        'invoice_number',
        'labor_cost',
        'parts_cost',
        'total_amount',
        'payment_status',
        'payment_method',
        'payment_notes',
        'paid_at',
        'paid_amount',
    ];
    public function repairOrder(): BelongsTo
    {
        return $this->belongsTo(RepairOrder::class, 'repair_order_id');
    }
}
