<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Melbedran\Multira\Traits\Translatable;

class HrEmployee extends Model
{
    use Translatable;
    protected $fillable = [
        'user_id',
        'department_id',
        'name',
        'email',
        'phone',
        'address',
        'job_title',
        'is_manager',
        'hire_date',
        'salary',
        'status',
        'notes',
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function department(): BelongsTo
    {
        return $this->belongsTo(HrDepartment::class, 'department_id');
    }
    public function managedDepartments(): HasMany
    {
        return $this->hasMany(HrDepartment::class, 'manager_id');
    }
    public function repairOrders(): HasMany
    {
        return $this->hasMany(RepairOrder::class, 'employee_id');
    }
    public function hrLeaveRequests(): HasMany
    {
        return $this->hasMany(HrLeaveRequest::class, 'employee_id');
    }
    public function hrBonuses(): HasMany
    {
        return $this->hasMany(HrBonus::class, 'employee_id');
    }
    public function hrDeducations(): HasMany
    {
        return $this->hasMany(HrDeducation::class, 'employee_id');
    }
    public function payrolls(): HasMany
    {
        return $this->hasMany(HrPayroll::class, 'employee_id');
    }
    //casts => سلوك الموديل طول عمره 
    //validation => مايدخل شيء غلط الى قاعدة البيانات من الفورم
    protected function casts(): array
    {
        return [
            'is_manager' => 'boolean',
            'hire_date'  => 'date',
            'salary'     => 'decimal:2',
        ];
    }
    public function getTranslatableAttributes(): array
    {
        return [
            'name',
            'email',
            'address',
            'job_title',
            'notes',
        ];
    }
}
