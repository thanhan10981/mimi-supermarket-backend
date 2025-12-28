<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportSalesMonthly extends Model
{

    protected $table = 'report_sales_monthlies';

    protected $fillable = [
        'report_month',
        'total_orders',
        'total_revenue'
    ];


}
