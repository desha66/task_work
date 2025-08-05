<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\OrderController;

Route::apiResource('products', ProductController::class)->only([
    'index', 'store', 'update', 'destroy'
]);

Route::post('/orders', [OrderController::class, 'store']);
Route::get('/orders/{id}', [OrderController::class, 'show']);
Route::put('/orders/{id}', [OrderController::class, 'update']);
Route::delete('/orders/{id}', [OrderController::class, 'destroy']);
Route::post('/orders/{id}/restore', [OrderController::class, 'restore']);
