<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\PageController;

Route::get('/', function () {
    return view('welcome');
});

// --- BÀI TẬP 02: Route cơ bản & gợi nhớ PHP ---
// Route trả về chuỗi trực tiếp
Route::get('/hello', function () {
    return 'Xin chào Laravel 12!';
});

// Route trả về thời gian hiện tại
Route::get('/time', function () {
    // Dùng Carbon (thông qua helper now()) để định dạng thời gian H:i:s d/m/Y
    return now()->format('H:i:s d/m/Y');
});

// Route tính tổng 2 tham số trên URL
Route::get('/sum/{a}/{b}', function ($a, $b) {
    // Kiểm tra tham số phải là số, nếu không trả về lỗi 400
    if (!is_numeric($a) || !is_numeric($b)) {
        return response('Tham số phải là số nguyên', 400);
    }
    return (int)$a + (int)$b;
});

// --- BÀI TẬP 03: Controller & Blade (Danh sách sinh viên mảng tĩnh) ---
Route::get('/students', [StudentController::class, 'index']);

// --- BÀI TẬP 04: Model, Migration & Eloquent (Danh sách DB & Phân trang) ---
// --- BÀI TẬP 06: Mở rộng Blade directive (Lọc giới tính) ---
Route::get('/students/db', [StudentController::class, 'indexDb']);

// --- BÀI TẬP 05: Tích hợp so sánh dữ liệu tĩnh và DB (Dùng chung 1 View) ---
Route::get('/students/combined', [StudentController::class, 'combined']);

// --- BÀI TẬP 07: Trang “Giới thiệu khóa học” (Blade Layout & PageController) ---
Route::get('/about', [PageController::class, 'about']);

// --- BÀI TẬP 08: Form tạo sinh viên mới (Route hiển thị Form và Route xử lý POST) ---
Route::get('/students/create', [StudentController::class, 'create'])->name('students.create'); // Trả về giao diện form
Route::post('/students', [StudentController::class, 'store'])->name('students.store'); // Nhận dữ liệu POST để lưu DB
