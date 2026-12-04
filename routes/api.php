<?php

use App\Http\Controllers\API;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes – LAB 9
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResource('products', API\ProductController::class);
Route::apiResource('categories', API\CategoryController::class);
Route::apiResource('clients', API\ClientController::class);
Route::apiResource('orders', API\OrderController::class);
