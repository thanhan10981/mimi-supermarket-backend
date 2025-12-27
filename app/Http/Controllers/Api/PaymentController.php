<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // POST /api/payments
    public function store(Request $request)
    {
    $data = $request->validate([
        'bill_id' => 'required|integer',
        'amount' => 'required|integer|min:1',
        'method' => 'required|in:cash,bank,momo,vnpay',
    ]);

    $payment = Payment::create([
        ...$data,
        'status' => 'PAID',
        'transaction_code' => 'PMT-' . now()->timestamp,
    ]);
    return response()->json($payment, 201);
}

    // GET /api/payments/by-bill/{billId}
    public function byBill($billId)
    {
        return Payment::where('bill_id', $billId)->get();
    }
}
