<?php

// app/Http/Controllers/Api/ProductImageController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
  public function store(Request $request, $productId)
  {
    $product = Product::findOrFail($productId);

    $data = $request->validate([
      'image' => 'required|image|max:2048', // 2MB
      'is_primary' => 'nullable|boolean',
    ]);

    $path = $request->file('image')->store('products', 'public');

    if (!empty($data['is_primary'])) {
      ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
    }

    $img = ProductImage::create([
      'product_id' => $product->id,
      'path' => $path,
      'is_primary' => (bool)($data['is_primary'] ?? false),
    ]);

    return response()->json($img, 201);
  }
}
  