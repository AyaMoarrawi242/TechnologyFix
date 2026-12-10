<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairStatusLog extends Model
{
    protected $fillable = [
        'repair_order_id',
        'status',
        'note',
        'changed_by_user_id',
    ];

    public function repairOrder()
    {
        return $this->belongsTo(RepairOrder::class, 'repair_order_id');
    }
    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }
    protected static function booted(): void
    {
        static::created(function (RepairStatusLog $log) {
            $log->repairOrder()?->update([
                'status' => $log->status,
            ]);
        });
    }
}
