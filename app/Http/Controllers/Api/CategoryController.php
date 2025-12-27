<?php

// app/Http/Controllers/Api/CategoryController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
  public function index(Request $request)
  {
    $q = Category::query();

    if ($request->keyword) {
      $q->where('name', 'like', "%{$request->keyword}%")
        ->orWhere('code', 'like', "%{$request->keyword}%");
    }

    if ($request->type) {
      $q->where('type', $request->type);
    }

    return response()->json($q->orderByDesc('created_at')->paginate(20));
  }

  public function store(Request $request)
  {
    $data = $request->validate([
      'code' => 'required|unique:categories,code',
      'name' => 'required',
      'type' => 'required|in:combo,thuong,imei,dich_vu',
    ]);

    return response()->json(Category::create($data), 201);
  }

  public function show($id)
  {
    return response()->json(Category::findOrFail($id));
  }

  public function update(Request $request, $id)
  {
    $category = Category::findOrFail($id);

    $data = $request->validate([
      'name' => 'required',
      'type' => 'required|in:combo,thuong,imei,dich_vu',
    ]);

    $category->update($data);

    return response()->json($category);
  }

  public function destroy($id)
  {
    Category::findOrFail($id)->delete();
    return response()->json(['message' => 'Deleted successfully']);
  }
}
