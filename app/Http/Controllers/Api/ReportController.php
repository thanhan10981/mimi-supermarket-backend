<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ReportSalesMonthly;
use App\Models\ReportSalesDaily;
use App\Models\ReportTopProduct;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

use Carbon\Carbon;

class ReportController extends Controller
{
    public function salesMonthly(Request $request)
    {
        $year = $request->get('year', now()->year);

        // 1️⃣ Lấy dữ liệu theo năm
        $reports = ReportSalesMonthly::where('report_month', 'like', $year . '-%')
            ->orderBy('report_month')
            ->get();

        // 2️⃣ Summary
        $totalRevenue = $reports->sum('total_revenue');
        $totalOrders  = $reports->sum('total_orders');
        $avgRevenue   = $reports->count() > 0
            ? round($totalRevenue / $reports->count())
            : 0;

        // 3️⃣ Chart
        $chart = $reports->map(function ($item) {
            return [
                'month'   => 'T' . intval(substr($item->report_month, 5, 2)),
                'revenue' => (float) $item->total_revenue
            ];
        });

        // 4️⃣ Table
        $table = $reports->map(function ($item) {
            return [
                'month'   => 'T' . intval(substr($item->report_month, 5, 2)) . '/' . substr($item->report_month, 0, 4),
                'revenue' => (float) $item->total_revenue,
                'orders'  => $item->total_orders
            ];
        });

        return response()->json([
            'summary' => [
                'totalRevenue' => (float) $totalRevenue,
                'avgRevenue'   => (float) $avgRevenue,
                'totalOrders'  => $totalOrders
            ],
            'chart' => $chart,
            'table' => $table
        ]);
    }
    public function salesDaily(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));
        [$year, $monthNum] = explode('-', $month);

        $reports = ReportSalesDaily::whereYear('report_date', $year)
            ->whereMonth('report_date', $monthNum)
            ->orderBy('report_date')
            ->get();

        // Summary
        $totalRevenue = $reports->sum('total_revenue');
        $totalOrders  = $reports->sum('total_orders');

        $avgRevenue = $reports->count() > 0
            ? round($totalRevenue / $reports->count())
            : 0;

        // Chart
        $chart = $reports->map(fn ($item) => [
            'date'    => $item->report_date->format('d/m'),
            'revenue' => (float) $item->total_revenue
        ]);

        // Top cao nhất
        $topHighest = $reports
            ->sortByDesc('total_revenue')
            ->take(5)
            ->values()
            ->map(fn ($item, $index) => [
                'rank'    => $index + 1,
                'date'    => $item->report_date->format('d/m/Y'),
                'orders'  => $item->total_orders,
                'revenue' => (float) $item->total_revenue
            ]);

        // Top thấp nhất
        $topLowest = $reports
            ->sortBy('total_revenue')
            ->take(5)
            ->values()
            ->map(fn ($item, $index) => [
                'rank'    => $index + 1,
                'date'    => $item->report_date->format('d/m/Y'),
                'orders'  => $item->total_orders,
                'revenue' => (float) $item->total_revenue
            ]);

        return response()->json([
            'summary' => [
                'totalRevenue' => (float) $totalRevenue,
                'avgRevenue'   => (float) $avgRevenue,
                'totalOrders'  => $totalOrders
            ],
            'chart' => $chart,
            'topHighest' => $topHighest,
            'topLowest'  => $topLowest
        ]);
    }

    public function topProducts(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));

        $products = ReportTopProduct::where('report_month', $month)
            ->orderByDesc('total_revenue')
            ->get();

        // 1️⃣ BAR CHART (Top 5)
        $barChart = $products
            ->take(5)
            ->map(fn ($item) => [
                'name'    => $item->product_name,
                'revenue' => (float) $item->total_revenue
            ]);

        // 2️⃣ PIE CHART
        $top5Revenue = $products->take(5)->sum('total_revenue');
        $totalRevenue = $products->sum('total_revenue');

        $pieChart = $products
            ->take(5)
            ->map(fn ($item) => [
                'name'  => $item->product_name,
                'value' => (float) $item->total_revenue
            ])
            ->values();

        if ($totalRevenue > $top5Revenue) {
            $pieChart->push([
                'name'  => 'Khác',
                'value' => (float) ($totalRevenue - $top5Revenue)
            ]);
        }

        // 3️⃣ TABLE TOP 10
        $table = $products
            ->take(10)
            ->values()
            ->map(fn ($item, $index) => [
                'rank'     => $index + 1,
                'name'     => $item->product_name,
                'quantity' => $item->total_quantity_sold,
                'revenue'  => (float) $item->total_revenue
            ]);

        return response()->json([
            'barChart' => $barChart,
            'pieChart' => $pieChart,
            'table'    => $table
        ]);
    }

    public function syncSales(Request $request)
    {
        $request->validate([
            'month' => 'required|date_format:Y-m',
            'orders' => 'required|array'
        ]);

        $month = $request->month;
        $orders = $request->orders;

        DB::transaction(function () use ($month, $orders) {

            // 🔥 XÓA SNAPSHOT CŨ (IDEMPOTENT)
            ReportSalesDaily::whereRaw("DATE_FORMAT(report_date, '%Y-%m') = ?", [$month])->delete();
            ReportSalesMonthly::where('report_month', $month)->delete();
            ReportTopProduct::where('report_month', $month)->delete();

            $dailyStats = [];
            $productStats = [];

            foreach ($orders as $order) {
                $date = $this->normalizeDate($order['order_date']);


                // --- DAILY ---
                if (!isset($dailyStats[$date])) {
                    $dailyStats[$date] = [
                        'total_orders' => 0,
                        'total_revenue' => 0
                    ];
                }

                $dailyStats[$date]['total_orders'] += 1;
                $dailyStats[$date]['total_revenue'] += $order['total_amount'];

                // --- PRODUCTS ---
                foreach ($order['items'] as $item) {
                    $pid = $item['product_id'];

                    if (!isset($productStats[$pid])) {
                        $productStats[$pid] = [
                            'product_id' => $pid,
                            'product_name' => $item['product_name'],
                            'quantity' => 0,
                            'revenue' => 0
                        ];
                    }

                    $productStats[$pid]['quantity'] += $item['quantity'];
                    $productStats[$pid]['revenue'] += $item['quantity'] * $item['price'];
                }
            }

            // 💾 INSERT DAILY
            foreach ($dailyStats as $date => $stat) {
                ReportSalesDaily::create([
                    'report_date' => $date,
                    'total_orders' => $stat['total_orders'],
                    'total_revenue' => $stat['total_revenue']
                ]);
            }

            // 💾 INSERT MONTHLY
            ReportSalesMonthly::create([
                'report_month' => $month,
                'total_orders' => array_sum(array_column($dailyStats, 'total_orders')),
                'total_revenue' => array_sum(array_column($dailyStats, 'total_revenue'))
            ]);

            // 💾 INSERT TOP PRODUCTS
            foreach ($productStats as $product) {
                ReportTopProduct::create([
                    'product_id' => $product['product_id'],
                    'product_name' => $product['product_name'],
                    'total_quantity_sold' => $product['quantity'],
                    'total_revenue' => $product['revenue'],
                    'report_month' => $month
                ]);
            }
        });

        return response()->json([
            'message' => 'Sales report synced successfully'
        ]);
    }
    public function syncProducts(Request $request)
    {
        $request->validate([
            'month' => 'required|date_format:Y-m',
            'products' => 'required|array',
            'products.*.product_id' => 'required|integer',
            'products.*.product_name' => 'required|string',
            'products.*.total_quantity_sold' => 'required|integer',
            'products.*.total_revenue' => 'required|numeric',
        ]);

        $month = $request->month;

        DB::transaction(function () use ($request, $month) {

            ReportTopProduct::where('report_month', $month)->delete();

            foreach ($request->products as $product) {
                ReportTopProduct::create([
                    'product_id' => $product['product_id'],
                    'product_name' => $product['product_name'],
                    'total_quantity_sold' => $product['total_quantity_sold'],
                    'total_revenue' => $product['total_revenue'],
                    'report_month' => $month // ✅ FIX
                ]);
            }
        });


        return response()->json([
            'success' => true,
            'message' => 'Top products report synced successfully',
            'total_products' => count($request->products)
        ]);
    }

    public function syncAll(Request $request)
{
    $request->validate([
        'month' => 'required|date_format:Y-m',
        'sales_monthly' => 'array',
        'sales_daily' => 'array',
        'top_products' => 'array',
    ]);

    $month = $request->month;

    DB::transaction(function () use ($request, $month) {

        // ===== SALES MONTHLY =====
        if ($request->filled('sales_monthly')) {
            ReportSalesMonthly::where('report_month', $month)->delete();

            foreach ($request->sales_monthly as $item) {
                ReportSalesMonthly::create([
                    'report_month' => $month,
                    'total_orders' => $item['total_orders'],
                    'total_revenue' => $item['total_revenue'],
                ]);
            }
        }

        // ===== SALES DAILY =====
        if ($request->filled('sales_daily')) {
            ReportSalesDaily::whereRaw("DATE_FORMAT(report_date, '%Y-%m') = ?", [$month])->delete();

            foreach ($request->sales_daily as $item) {
                ReportSalesDaily::create([
                    'report_date' => $this->normalizeDate($item['date']),
                    'total_orders' => $item['total_orders'],
                    'total_revenue' => $item['total_revenue'],
                ]);
            }
        }

        // ===== TOP PRODUCTS =====
        if ($request->filled('top_products')) {
            ReportTopProduct::where('report_month', $month)->delete();

            foreach ($request->top_products as $product) {
                ReportTopProduct::create([
                    'product_id' => $product['product_id'],
                    'product_name' => $product['product_name'],
                    'total_quantity_sold' => $product['total_quantity_sold'],
                    'total_revenue' => $product['total_revenue'],
                    'report_month' => $month,
                ]);
            }
        }
    });

    return response()->json([
        'success' => true,
        'message' => 'All reports synced successfully'
    ]);
}
public function syncFromBills(Request $request)
{
    $request->validate([
        'month' => 'required|date_format:Y-m'
    ]);

    $month = $request->month;

    $from = Carbon::createFromFormat('Y-m', $month)->startOfMonth()->format('Y-m-d');
    $to   = Carbon::createFromFormat('Y-m', $month)->endOfMonth()->format('Y-m-d');

    // ===== 1. FETCH BILLS LIST =====
    $response = Http::get('http://127.0.0.1:8001/api/bills', [
        'date_from' => $from,
        'date_to'   => $to,
        'per_page'  => 1000
    ]);

    if (!$response->successful()) {
        return response()->json([
            'success' => false,
            'message' => 'Cannot fetch bills'
        ], 500);
    }

    // ⚠ BillResource trả về { data: [...] }
    $billList = collect($response->json('data'));

    // ===== 2. FETCH BILL DETAIL (CÓ ITEMS) =====
    $bills = $billList->map(function ($bill) {

        $detail = Http::get("http://127.0.0.1:8001/api/bills/{$bill['id']}");

        if (!$detail->successful()) {
            return null;
        }

        // BillResource show → { data: {...} }
        return $detail->json('data');

    })->filter();

    // ===== 3. SNAPSHOT → REPORT TABLES =====
    DB::transaction(function () use ($bills, $month) {

        // 🧹 CLEAR OLD SNAPSHOT (IDEMPOTENT)
        ReportSalesDaily::whereRaw(
            "DATE_FORMAT(report_date,'%Y-%m') = ?",
            [$month]
        )->delete();

        ReportSalesMonthly::where('report_month', $month)->delete();
        ReportTopProduct::where('report_month', $month)->delete();

        $dailyStats   = [];
        $productStats = [];

        foreach ($bills as $bill) {

            $date = $this->normalizeDate($bill['created_at']);

            // ===== DAILY =====
            if (!isset($dailyStats[$date])) {
                $dailyStats[$date] = [
                    'orders'  => 0,
                    'revenue' => 0
                ];
            }

            $dailyStats[$date]['orders']  += 1;
            $dailyStats[$date]['revenue'] += (int) $bill['total'];

            // ===== PRODUCTS =====
            if (!isset($bill['items']) || !is_array($bill['items'])) {
                continue;
            }

            foreach ($bill['items'] as $item) {

                if (!isset($item['product_id'])) continue;

                $pid = $item['product_id'];

                if (!isset($productStats[$pid])) {
                    $productStats[$pid] = [
                        'product_id' => $pid,
                        'product_name' => $item['product_name'] ?? 'N/A',
                        'quantity' => 0,
                        'revenue' => 0
                    ];
                }

                $qty = (int) $item['quantity'];
                $revenue = $item['subtotal']
                    ?? ((int) $item['price'] * $qty);

                $productStats[$pid]['quantity'] += $qty;
                $productStats[$pid]['revenue']  += $revenue;
            }
        }

        // ===== INSERT DAILY =====
        foreach ($dailyStats as $date => $stat) {
            ReportSalesDaily::create([
                'report_date'   => $date,
                'total_orders'  => $stat['orders'],
                'total_revenue' => $stat['revenue']
            ]);
        }

        // ===== INSERT MONTHLY =====
        ReportSalesMonthly::create([
            'report_month'  => $month,
            'total_orders'  => array_sum(array_column($dailyStats, 'orders')),
            'total_revenue' => array_sum(array_column($dailyStats, 'revenue')),
        ]);

        // ===== INSERT TOP PRODUCTS =====
        foreach ($productStats as $product) {
            ReportTopProduct::create([
                'product_id'            => $product['product_id'],
                'product_name'          => $product['product_name'],
                'total_quantity_sold'   => $product['quantity'],
                'total_revenue'         => $product['revenue'],
                'report_month'          => $month,
            ]);
        }
    });

    return response()->json([
        'success' => true,
        'message' => "Report synced successfully for {$month}",
        'total_bills' => $bills->count()
    ]);
}
    private function normalizeDate($date)
    {
        if ($date instanceof Carbon) {
            return $date->format('Y-m-d');
        }

        // d/m/Y (FE)
        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $date)) {
            return Carbon::createFromFormat('d/m/Y', $date)->format('Y-m-d');
        }

        // ISO / Y-m-d / timestamp
        return Carbon::parse($date)->format('Y-m-d');
    }

}
