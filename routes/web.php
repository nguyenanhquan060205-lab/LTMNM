<?php

use App\Http\Controllers\Admin\DanhMucController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TinTucAdminController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// User front-end routes
Route::get('/', function () {
    return redirect()->route('tin.index');
});

use App\Http\Controllers\TinTucController;

Route::get('/tin-tuc', [TinTucController::class, 'index'])->name('tin.index');
Route::get('/tin-tuc/danh-muc/{slug}', [TinTucController::class, 'category'])->name('tin.category');
Route::get('/tin-tuc/{slug}', [TinTucController::class, 'show'])->name('tin.show');

// Admin area routes protected by auth and role:admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.dashboard'))->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('danhmuc', DanhMucController::class);
    Route::resource('tin', TinTucAdminController::class);

    Route::post('tin/{tin}/restore', [TinTucAdminController::class, 'restore'])->name('tin.restore');
    Route::delete('tin/{tin}/force', [TinTucAdminController::class, 'forceDelete'])->name('tin.force-delete');
    Route::delete('gallery/{id}', [TinTucAdminController::class, 'deleteGalleryImage'])->name('tin.gallery.delete');
});

// Alias for Breeze default route('dashboard')
Route::get('/dashboard', fn() => redirect()->route('admin.dashboard'))->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
