<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ReportTopProduct;

class ReportTopProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            ['id'=>1,'name'=>'Mì Hảo Hảo'],
            ['id'=>2,'name'=>'Coca Cola'],
            ['id'=>3,'name'=>'Trứng gà'],
            ['id'=>4,'name'=>'Sữa Vinamilk'],
            ['id'=>5,'name'=>'Bánh Oreo'],
            ['id'=>6,'name'=>'Nước mắm Nam Ngư'],
            ['id'=>7,'name'=>'Snack Oishi'],
            ['id'=>8,'name'=>'Cà phê G7'],
            ['id'=>9,'name'=>'Bia Tiger'],
            ['id'=>10,'name'=>'Nước suối Lavie'],
        ];

        $years  = [2024, 2025, 2026];
        $months = range(1, 12);

        foreach ($years as $year) {
            foreach ($months as $month) {

                $reportMonth = sprintf('%d-%02d', $year, $month);

                // ❗ tránh duplicate khi seed lại
                ReportTopProduct::where('report_month', $reportMonth)->delete();

                foreach ($products as $index => $p) {

                    // 📊 scale nhẹ theo năm + rank
                    $baseQuantity = rand(150, 600);
                    $baseRevenue  = rand(3_000_000, 25_000_000);

                    $yearFactor = match ($year) {
                        2024 => 1,
                        2025 => 1.2,
                        2026 => 1.4,
                        default => 1,
                    };

                    $rankFactor = (count($products) - $index) / count($products);

                    ReportTopProduct::create([
                        'product_id' => $p['id'],
                        'product_name' => $p['name'],
                        'total_quantity_sold' => (int) ($baseQuantity * $yearFactor * $rankFactor),
                        'total_revenue' => (int) ($baseRevenue * $yearFactor * $rankFactor),
                        'report_month' => $reportMonth,
                    ]);
                }
            }
        }
    }
}
