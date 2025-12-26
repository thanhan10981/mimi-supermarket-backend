<?php

namespace Database\Seeders;
use App\Models\Bill;
use Illuminate\Database\Seeder;

class BillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    

public function run(): void
{
    Bill::create([
        'code' => 'HDV001',
        'customer_name' => 'Nguyễn Văn A',
        'customer_phone' => '0909 111 222',
        'service_name' => 'Bảo dưỡng định kỳ',
        'staff_name' => 'Kỹ thuật 1',
        'total' => 850000,
        'paid' => 850000,
        'status' => 'PAID',
    ]);

    Bill::create([
        'code' => 'HDV002',
        'customer_name' => 'Trần Thị B',
        'customer_phone' => '0909 333 444',
        'service_name' => 'Thay nhớt + lọc',
        'staff_name' => 'Kỹ thuật 2',
        'total' => 450000,
        'paid' => 200000,
        'status' => 'PARTIAL',
    ]);
}

}
