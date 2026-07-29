<?php

use App\Http\Controllers\TinTucController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Lab 10: Website Tin Tức
|--------------------------------------------------------------------------
*/

// Trang chủ & Danh sách tin tức (Bài 2, 4, 7)
Route::get('/', [TinTucController::class, 'index'])->name('tin.index');

// Lọc tin tức theo danh mục (Bài 5)
Route::get('/danhmuc/{slug}', [TinTucController::class, 'category'])->name('tin.category');

// Chi tiết tin tức (Bài 3)
Route::get('/tin/{id}', [TinTucController::class, 'show'])->name('tin.show');

// Trang quản trị Admin cho CRUD tin tức (Bài 6)
Route::prefix('admin')->group(function () {
    Route::get('/tin-tuc', [TinTucController::class, 'adminIndex'])->name('admin.tintuc.index');
    Route::get('/tin-tuc/create', [TinTucController::class, 'create'])->name('admin.tintuc.create');
    Route::post('/tin-tuc', [TinTucController::class, 'store'])->name('admin.tintuc.store');
    Route::get('/tin-tuc/{id}/edit', [TinTucController::class, 'edit'])->name('admin.tintuc.edit');
    Route::put('/tin-tuc/{id}', [TinTucController::class, 'update'])->name('admin.tintuc.update');
    Route::delete('/tin-tuc/{id}', [TinTucController::class, 'destroy'])->name('admin.tintuc.destroy');
});
