<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReportSalesMonthly;

class ReportSalesMonthlySeeder extends Seeder
{
    public function run()
    {
        // Xoá dữ liệu cũ (nếu seed lại nhiều lần)
        ReportSalesMonthly::truncate();

        $data = [
            ['2025-01', 420, 210000000],
            ['2025-02', 460, 235000000],
            ['2025-03', 510, 268000000],
            ['2025-04', 580, 305000000],
            ['2025-05', 640, 350000000],
            ['2025-06', 700, 395000000],
            ['2025-07', 760, 430000000],
            ['2025-08', 820, 470000000],
            ['2025-09', 880, 515000000],
            ['2025-10', 950, 570000000],
            ['2025-11', 1100, 680000000],
            ['2025-12', 1350, 820000000], // 🔥 MỐC CHÍNH
        ];

        foreach ($data as [$month, $orders, $revenue]) {
            ReportSalesMonthly::create([
                'report_month'  => $month,
                'total_orders'  => $orders,
                'total_revenue' => $revenue,
            ]);
        }
    }
}
