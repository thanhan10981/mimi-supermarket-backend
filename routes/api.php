<?php

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\SupplierController;
use App\Http\Controllers\Api\ProductImageController;
use App\Http\Controllers\Api\InventoryController;
use Illuminate\Support\Facades\Route;

// lấy Mã hàng kế tiếp 
Route::get('/products/next-code', [ProductController::class, 'nextCode']);

// CRUD chuẩn
Route::apiResource('products', ProductController::class);
Route::apiResource('categories', CategoryController::class);
Route::apiResource('suppliers', SupplierController::class);

// Upload ảnh sản phẩm
Route::post('products/{id}/images', [ProductImageController::class, 'store']);

// Lịch sử tồn kho
Route::get('inventory-logs', [InventoryController::class, 'index']);
Route::post('inventory-logs', [InventoryController::class, 'store']);
// check tồn kho
Route::post('/products/check-and-reserve', [ProductController::class, 'checkAndReserve']);