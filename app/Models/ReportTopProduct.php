<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportTopProduct extends Model
{
    protected $fillable = [
        'product_id',
        'product_name',
        'total_quantity_sold',
        'total_revenue',
        'report_month'
    ];
}


