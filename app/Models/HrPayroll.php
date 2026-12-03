<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Melbedran\Multira\Traits\Translatable;
class HrPayroll extends Model
{
    use Translatable;
    protected $fillable = [
        'employee_id',
        'year',
        'month',
        'base_salary',
        'bonuses_total',
        'deducations_total',
        'net_salary',
        'status',
        'paid_at',
        'notes',
    ];
    public function employee()
    {
        return $this->belongsTo(HrEmployee::class);
    }
    public function period()
    {
        // return $this->year.'-'.$this->month ;
        return sprintf('%04d-%02d', $this->year, $this->month);
    }
    public function isPaid()
    {
        return $this->status === 'paid';
    }
    public  static function totalsFor(HrEmployee $employee, int $year, int $month)
    {
        $bonuses = $employee->hrBonuses()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->sum('amount');
        $deducations = $employee->hrDeducations()
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->sum('amount');
        $base = (float)($employee->salary ?? 0);
        return [
            'base_salary' => $base,
            'bonuses_total' => $bonuses,
            'deducations_total' => $deducations,
            'net_salary' => $base + $bonuses - $deducations,
        ];
    }
    public function getTranslatableAttributes(): array
    {
        return [
            'notes',
        ];
    }
}
