<?php

namespace App\Http\Controllers\Api;
use Illuminate\Http\Request;
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBillRequest;
use App\Http\Requests\UpdateBillRequest;
use App\Http\Resources\BillResource;
use App\Models\Bill;
use Illuminate\Http\Request;

class BillController 
{
    // GET /api/bills?search=&status=&service=&staff=&min_total=&max_total=&date_from=&date_to=&page=
    public function index(Request $request)
    {
        $q = Bill::query();

        if ($s = $request->query('search')) {
            $q->where(function($sub) use ($s) {
                $sub->where('code', 'like', "%{$s}%")
                    ->orWhere('customer_name', 'like', "%{$s}%")
                    ->orWhere('customer_phone', 'like', "%{$s}%");
            });
        }

        if ($status = $request->query('status')) {
            $q->where('status', $status);
        }

        if ($service = $request->query('service')) {
            $q->where('service_name', $service);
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

        // date_from/date_to dạng YYYY-MM-DD
        if ($from = $request->query('date_from')) {
            $q->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->query('date_to')) {
            $q->whereDate('created_at', '<=', $to);
        }

        $q->orderByDesc('id');

        $perPage = (int) ($request->query('per_page', 10));
        $data = $q->paginate($perPage);

        return BillResource::collection($data);
    }

    public function store(StoreBillRequest $request)
    {
        $payload = $request->validated();

        // auto status nếu không gửi
        $total = (int)($payload['total'] ?? 0);
        $paid  = (int)($payload['paid'] ?? 0);

        $payload['paid'] = $paid;
        if (!isset($payload['status'])) {
            $payload['status'] = $paid <= 0 ? 'UNPAID' : ($paid >= $total ? 'PAID' : 'PARTIAL');
        }

        $bill = Bill::create($payload);

        return new BillResource($bill);
    }

    public function show(Bill $bill)
    {
        return new BillResource($bill);
    }

    public function update(UpdateBillRequest $request, Bill $bill)
    {
        $payload = $request->validated();

        // nếu update total/paid mà không update status → tự tính lại
        $total = array_key_exists('total', $payload) ? (int)$payload['total'] : (int)$bill->total;
        $paid  = array_key_exists('paid', $payload) ? (int)$payload['paid'] : (int)$bill->paid;

        if (!array_key_exists('status', $payload)) {
            $payload['status'] = $paid <= 0 ? 'UNPAID' : ($paid >= $total ? 'PAID' : 'PARTIAL');
        }

        $bill->update($payload);

        return new BillResource($bill->refresh());
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();
        return response()->json(['message' => 'Deleted'], 200);
    }
}
