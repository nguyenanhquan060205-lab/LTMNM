<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdvancedController;

Route::get('/lab8/products', [ProductController::class, 'index']);
Route::get('/lab8/products/create', [ProductController::class, 'create']);
Route::post('/lab8/products', [ProductController::class, 'store']);
Route::get('/lab8/products/{id}/edit', [ProductController::class, 'edit']);
Route::put('/lab8/products/{id}', [ProductController::class, 'update']);
Route::delete('/lab8/products/{id}', [ProductController::class, 'destroy']);

Route::get('/lab8/students', [StudentController::class, 'index']);
Route::get('/lab8/advanced', [AdvancedController::class, 'index']);
