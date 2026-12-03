<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Melbedran\Multira\Traits\Translatable;

class Invoice extends Model
{
    use Translatable;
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
    protected static function booted(): void
    {
        static::saving(function (Invoice $invoice) {
            $invoice->total_amount =
                (float) ($invoice->labor_cost ?? 0) +
                (float) ($invoice->parts_cost ?? 0);
        });
    }
    protected function casts(): array
    {
        return [
            'labor_cost'   => 'decimal:2',
            'parts_cost'   => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_amount'  => 'decimal:2',
            'paid_at'      => 'datetime',
        ];
    }
    public function getTranslatableAttributes(): array
    {
        return [
            'payment_notes',
        ];
    }
}
