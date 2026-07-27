<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('articles.index');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Articles CRUD (yêu cầu đăng nhập, trừ index và show)
    Route::resource('articles', ArticleController::class)->except(['index', 'show']);
});

// Articles công khai
Route::resource('articles', ArticleController::class)->only(['index', 'show']);

// Nhóm route cho admin
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    // Có thể thêm route admin ở đây
    Route::get('/articles', [ArticleController::class, 'index'])->name('admin.articles');
});

require __DIR__.'/auth.php';