<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::apiResource('categories', CategoryController::class)->middlewareFor(['store', 'update', 'destroy'], 'auth:sanctum');
Route::apiResource('products', ProductController::class)->middlewareFor(['store', 'update', 'destroy'], 'auth:sanctum');
Route::apiResource('orders', OrderController::class)->except(['update', 'destroy'])->middlewareFor(['index', 'show'], 'auth:sanctum');
