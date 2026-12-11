<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Auth;
use Melbedran\Multira\Traits\Translatable;

class RepairOrder extends Model
{

    use Translatable;
    protected $fillable = [
        'operation_number',
        'device_id',
        'employee_id',
        'problem_description',
        'diagnosis_notes',
        'work_notes',
        'status',
        'expected_ready_at',
        'received_at',
        'delivered_at'
    ];
    protected static function booted(): void
    {
        static::created(function (RepairOrder $order) {
            if (!$order->operation_number) {
                $order->update([
                    'operation_number' => 'TF-' . str_pad((string) $order->id, 4, '0', STR_PAD_LEFT),
                ]);
            }

            $order->repairStatusLogs()->create([
                'status' => $order->status ?: 'received',
                'note' => __('website.repair-orders.received_note'),
                'changed_by_user_id' => Auth::check() ? Auth::id() : null,
            ]);
        });
    } // TF-0000     TF-0001           TF-0002
    public function device(): BelongsTo
    {
        return $this->belongsTo(Device::class);
    }
    public function employee(): BelongsTo
    {
        return $this->belongsTo(HrEmployee::class, 'employee_id');
    }
    public function repairStatusLogs(): HasMany
    {
        return $this->hasMany(RepairStatusLog::class, 'repair_order_id');
    }
    public function repairPartUsages(): HasMany
    {
        return $this->hasMany(RepairPartUsage::class, 'repair_order_id');
    }
    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class, 'repair_order_id');
    }
    public function customer()
    {
        //بدنا نوصل لجدول من خلال جدول وسيط
        return $this->hasOneThrough(
            Customer::class,  // جدول الهدف
            Device::class, // جدول الوسيط
            'id', // devices.id
            'id', //customers.id
            'device_id', //repair_orders.device_id
            'customer_id' //devices.customer_id
        );
    }
    protected function casts(): array
    {
        return [
            'expected_ready_at' => 'datetime',
            'received_at'       => 'datetime',
            'delivered_at'      => 'datetime',
        ];
    }
    public function getTranslatableAttributes(): array
    {
        return [
            'problem_description',
            'diagnosis_notes',
            'work_notes',
        ];
    }
}
