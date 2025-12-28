<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportSalesDaily extends Model
{
    protected $table = 'report_sales_dailies';

    protected $fillable = [
        'report_date',
        'total_orders',
        'total_revenue'
    ];

    protected $casts = [
        'report_date' => 'date'
    ];
}

