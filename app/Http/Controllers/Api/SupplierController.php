<?php

// app/Http/Controllers/Api/SupplierController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
  public function index(Request $request)
  {
    $q = Supplier::query();

    if ($request->keyword) {
      $q->where('name', 'like', "%{$request->keyword}%")
        ->orWhere('phone', 'like', "%{$request->keyword}%")
        ->orWhere('email', 'like', "%{$request->keyword}%");
    }

    return response()->json($q->orderByDesc('created_at')->paginate(20));
  }

  public function store(Request $request)
  {
    $data = $request->validate([
      'name' => 'required',
      'phone' => 'nullable',
      'email' => 'nullable|email',
      'address' => 'nullable',
    ]);

    return response()->json(Supplier::create($data), 201);
  }

  public function show($id)
  {
    return response()->json(Supplier::findOrFail($id));
  }

  public function update(Request $request, $id)
  {
    $supplier = Supplier::findOrFail($id);

    $data = $request->validate([
      'name' => 'required',
      'phone' => 'nullable',
      'email' => 'nullable|email',
      'address' => 'nullable',
    ]);

    $supplier->update($data);

    return response()->json($supplier);
  }

  public function destroy($id)
  {
    Supplier::findOrFail($id)->delete();
    return response()->json(['message' => 'Deleted successfully']);
  }
}
