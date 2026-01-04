<?php


use App\Http\Controllers\ProductUiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/products', [ProductUiController::class, 'index']);
