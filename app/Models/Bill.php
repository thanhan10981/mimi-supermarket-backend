<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
   protected $fillable = [
    'code',
    'customer_name',
    'customer_phone',
    'service_name',
    'staff_name',
    'total',
    'paid',
    'status',
];

}
