<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
       'bill_id',
        'amount',
        'method',
        'status',
        'transaction_code',
    ];

    protected $casts = [
        'raw_response' => 'array',
    ];
}
