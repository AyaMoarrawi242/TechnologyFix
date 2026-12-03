<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Melbedran\Multira\Traits\Translatable;

class HrLeaveRequest extends Model
{
    use Translatable;
    protected $fillable = [
        'employee_id',
        'type',
        'status',
        'start_date',
        'end_date',
        'reason',
        'days',
        'reviewed_at',
        'review_notes',
    ];
    public function employee()
    {
        return $this->belongsTo(HrEmployee::class);
    }
    public static function calculateDays(string $startDate, string $endDate)
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();
        return (int) $start->diffInDays($end) + 1;
        //Carbon::parse بتحول النص إلى تاريخ
        //startOfDay() بضبطه لأول اليوم 00:00:00
        //endOfDay()      23:59:59:999999
        //1 نوفمبر          
        //5 نوفمبر
        //5-1 + 1 = 5
    }
    protected function casts(): array
    {
        return [
            'start_date'  => 'date',
            'end_date'    => 'date',
            'reviewed_at' => 'datetime',
        ];
    }
    public function getTranslatableAttributes(): array
    {
        return [
            'type',
            'status',
            'reason',

        ];
    }
}
