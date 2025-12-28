<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReportSalesDaily;
use Carbon\Carbon;

class ReportSalesDailySeeder extends Seeder
{
    public function run()
    {
        ReportSalesDaily::truncate();

        for ($month = 1; $month <= 12; $month++) {
            $daysInMonth = Carbon::create(2025, $month)->daysInMonth;

            for ($day = 1; $day <= $daysInMonth; $day++) {
                ReportSalesDaily::create([
                    'report_date'   => Carbon::create(2025, $month, $day),
                    'total_orders'  => rand(20, 120),
                    'total_revenue' => rand(8_000_000, 45_000_000),
                ]);
            }
        }
    }
}
