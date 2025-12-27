<?php

// app/Http/Controllers/Api/InventoryController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InventoryLog;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
  public function store(Request $request)
  {
    $data = $request->validate([
      'product_id' => 'required|exists:products,id',
      'type' => 'required|in:import,export,adjust',
      'quantity' => 'required|integer',
      'note' => 'nullable|string',
    ]);

    return DB::transaction(function () use ($data) {
      $product = Product::lockForUpdate()->findOrFail($data['product_id']);

      // Tính stock mới
      $newStock = $product->stock;

      if ($data['type'] === 'import') {
        $newStock += abs($data['quantity']);
      } elseif ($data['type'] === 'export') {
        $newStock -= abs($data['quantity']);
        if ($newStock < 0) {
          return response()->json(['message' => 'Không đủ tồn kho'], 422);
        }
      } else { // adjust: quantity là số +/- tuỳ bạn nhập
        $newStock += $data['quantity'];
        if ($newStock < 0) {
          return response()->json(['message' => 'Tồn kho không hợp lệ'], 422);
        }
      }

      $log = InventoryLog::create($data);
      $product->update(['stock' => $newStock]);

      return response()->json([
        'log' => $log,
        'product' => $product
      ], 201);
    });
  }

  public function index(Request $request)
  {
    $q = InventoryLog::with('product:id,code,name');

    if ($request->product_id) $q->where('product_id', $request->product_id);
    if ($request->type) $q->where('type', $request->type);

    return response()->json($q->orderByDesc('created_at')->paginate(20));
  }
}
