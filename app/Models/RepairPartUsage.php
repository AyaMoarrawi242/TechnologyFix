<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairPartUsage extends Model
{
    protected $fillable = [
        'repair_order_id',
        'spare_part_id',
        'quantity_used',
        'unit_price',
    ];

    protected static function booted(): void
    {
        static::created(function (RepairPartUsage $usage) {
            $part = $usage->sparePart;
            if ($part) {
                $part->decrement('quantity', $usage->quantity_used);
            }
        });
    }

    public function repairOrder(): BelongsTo
    {
        return $this->belongsTo(RepairOrder::class, 'repair_order_id');
    }
    public function sparePart(): BelongsTo
    {
        return $this->belongsTo(SparePart::class, 'spare_part_id');
    }
    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
        ];
    }
}
