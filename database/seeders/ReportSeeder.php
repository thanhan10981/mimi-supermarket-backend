<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ReportSalesMonthly;
class ReportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ReportSalesMonthly::create([
            'report_month' => '2024-12',
            'total_orders' => 1200,
            'total_revenue' => 450000000
        ]);
    }

}
