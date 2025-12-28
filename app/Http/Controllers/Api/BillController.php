<?php

namespace App\Http\Controllers\Api;
use Illuminate\Http\Client\Response;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBillRequest;
use App\Http\Requests\UpdateBillRequest;
use App\Http\Resources\BillResource;
use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
class BillController 
{
    // GET /api/bills
    public function index(Request $request)
    {
        $q = Bill::query();

        if ($s = $request->query('search')) {
            $q->where(function ($sub) use ($s) {
                $sub->where('code', 'like', "%{$s}%")
                    ->orWhere('customer_name', 'like', "%{$s}%")
                    ->orWhere('customer_phone', 'like', "%{$s}%");
            });
        }

        if ($status = $request->query('status')) {
            $q->where('status', $status);
        }

        if ($staff = $request->query('staff')) {
            $q->where('staff_name', $staff);
        }

        if ($min = $request->query('min_total')) {
            $q->where('total', '>=', (int)$min);
        }

        if ($max = $request->query('max_total')) {
            $q->where('total', '<=', (int)$max);
        }

        if ($from = $request->query('date_from')) {
            $q->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->query('date_to')) {
            $q->whereDate('created_at', '<=', $to);
        }

        $q->orderByDesc('id');

        $perPage = (int)($request->query('per_page', 50));

        return BillResource::collection(
            $q->paginate($perPage)
        );
            }

    // POST /api/bills
    public function store(StoreBillRequest $request)
    {
        $response = Http::acceptJson()->post(
            'http://127.0.0.1:8000/api/products/check-and-reserve',
            [
                'items' => $request->items,
            ]
        );
        /** @var Response $response */
        if (!$response->successful()) {
            throw ValidationException::withMessages(
                $response->json('errors') ?? [
                    'stock' => 'Không đủ tồn kho'
                ]
            );
        }
        $bill = DB::transaction(function () use ($request) {

            $total = collect($request->items)
                ->sum(fn ($i) => $i['price'] * $i['quantity']);

            $bill = Bill::create([
                'code' => 'HD' . now()->timestamp,
                'customer_name' => $request->customer_name,
                'staff_name' => $request->staff_name,
                'total' => $total,
                'paid' => $total,
                'status' => 'PAID',
            ]);

            foreach ($request->items as $i) {
                $bill->items()->create([
                    'product_id' => $i['product_id'],
                    'product_name' => $i['product_name'],
                    'price' => $i['price'],
                    'quantity' => $i['quantity'],
                    'subtotal' => $i['price'] * $i['quantity'],
                ]);
            }
              Http::post('http://127.0.0.1:8003/api/reports/sync-from-bills', [
                    'month' => now()->format('Y-m')
                ]);
            return $bill;
    });

  

    return new BillResource($bill->load('items'));
}



    // GET /api/bills/{bill}
    public function show(Bill $bill)
    {
        return new BillResource(
            $bill->load('items')
        );
    }

    // PUT /api/bills/{bill}
    public function update(UpdateBillRequest $request, Bill $bill)
    {
        $payload = $request->validated();

        $total = array_key_exists('total', $payload)
            ? (int)$payload['total']
            : (int)$bill->total;

        $paid = array_key_exists('paid', $payload)
            ? (int)$payload['paid']
            : (int)$bill->paid;

        if (!array_key_exists('status', $payload)) {
            $payload['status'] = $paid <= 0
                ? 'UNPAID'
                : ($paid >= $total ? 'PAID' : 'PARTIAL');
        }

        $bill->update($payload);

        return new BillResource(
            $bill->refresh()
        );
    }

    // DELETE /api/bills/{bill}
    public function destroy(Bill $bill)
    {
        $bill->delete();

        return response()->json([
            'message' => 'Deleted'
        ], 200);
    }
}
