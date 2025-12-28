<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ReportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::prefix('reports')->group(function () {

    // GET reports (FE dùng)
    Route::get('/sales/monthly', [ReportController::class, 'salesMonthly']);
    Route::get('/sales/daily', [ReportController::class, 'salesDaily']);
    Route::get('/top-products', [ReportController::class, 'topProducts']);

    // POST sync (BE ↔ BE)
    Route::post('/sync/sales', [ReportController::class, 'syncSales']);
    Route::post('/sync/products', [ReportController::class, 'syncProducts']);
    Route::post('/sync/all', [ReportController::class, 'syncAll']);
    Route::post('/sync/from-bills', [ReportController::class, 'syncFromBills']);
});

