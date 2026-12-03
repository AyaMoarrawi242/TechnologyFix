<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Melbedran\Multira\Traits\Translatable;

class Customer extends Model
{
  use Translatable;
  protected $fillable = [
    'name',
    'email',
    'phone',
    'notes'
  ];
  public function devices(): HasMany
  {
    return $this->hasMany(Device::class, 'customer_id');
  }


  public function getTranslatableAttributes(): array
  {
    return [
      'name',
      'notes',
    ];
  }
}
