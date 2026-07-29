<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Lab 09 (Laravel 12)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('articles.index');
});

// Bài viết CRUD routes
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create')->middleware(['auth', 'verified']);
Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store')->middleware(['auth', 'verified']);
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/articles/{article}/edit', [ArticleController::class, 'edit'])->name('articles.edit')->middleware(['auth', 'verified']);
Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('articles.update')->middleware(['auth', 'verified']);
Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy')->middleware(['auth', 'verified']);

// Route quản trị sử dụng Middleware 'admin' (Bài 3 & Bài 9)
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/articles', [ArticleController::class, 'index'])->name('admin.articles');
});

// Route ngoại lệ CSRF (Bài 8 - Đã cấu hình ngoại lệ trong bootstrap/app.php)
// Hỗ trợ cả GET (xem demo trên trình duyệt) và POST (gửi dữ liệu webhook không cản CSRF)
Route::match(['get', 'post'], '/webhook/test', function (\Illuminate\Http\Request $request) {
    if ($request->isMethod('get')) {
        return response()->json([
            'status' => 'info',
            'message' => 'Bạn đang xem Endpoint Webhook (Bài 8). Endpoint này hỗ trợ phương thức POST không cần CSRF token.',
            'test_instruction' => 'Gửi request POST tới URL này mà không cần token CSRF _token.',
            'csrf_except_configured' => true
        ]);
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Khu vực Webhook tiếp nhận phương thức POST thành công mà không bị cản bởi CSRF token!',
        'payload' => $request->all(),
        'timestamp' => now()->toIso8601String(),
        'risk_note' => 'Lưu ý bảo mật: Loại trừ CSRF cho phép các request ngoài gửi tới. Cần xác thực signature (HMAC) hoặc API key để tránh bị tấn công CSRF / replay attack.'
    ]);
});

// Route minh họa Throttle (Bài 3 - Giới hạn 5 lần/phút)
Route::middleware(['throttle:5,1'])->get('/throttle-demo', function () {
    return response()->json([
        'status' => 'ok',
        'message' => 'Bạn đã gửi request thành công. Thử gọi lại > 5 lần/phút để thấy lỗi 429 Too Many Requests.'
    ]);
});

// User Profile routes từ Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
