<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BillController;

Route::apiResource('bills', BillController::class);
