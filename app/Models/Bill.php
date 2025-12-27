<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
   protected $fillable = [
    'code',
    'customer_name',
    'customer_phone',
    'staff_name',
    'total',
    'paid',
    'status',
];
 public function items()
    {
        return $this->hasMany(BillItem::class);
    }
}
