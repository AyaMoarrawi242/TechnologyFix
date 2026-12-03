<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Melbedran\Multira\Traits\Translatable;
class HrDeducation extends Model
{
      use Translatable;
    protected $table = 'hr_deducations';
    protected $fillable = [
        'employee_id',
        'title',
        'type',
        'amount',
        'date',
        'notes',
    ];
    public function employee()
    {
        return $this->belongsTo(HrEmployee::class, 'employee_id');
    }
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'date'   => 'date',
        ];
    }
       public function getTranslatableAttributes(): array
    {
        return [
            'title',
            'type',
            'notes',
        ];
    }
}
