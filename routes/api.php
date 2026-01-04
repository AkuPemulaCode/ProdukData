<?php

use App\Http\Controllers\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/products', [ProductController::class, 'index']); // Route getProduct
Route::post('/products', [ProductController::class, 'tambahProduct']); // Route tambah product
Route::get('/products/{id}', [ProductController::class, 'detailProduct']); // Route detail product
Route::post('/products/{id}', [ProductController::class, 'editProduct']);   // Route edit product
Route::delete('/products/{id}', [ProductController::class, 'hapusProduct']); // Route delete product
