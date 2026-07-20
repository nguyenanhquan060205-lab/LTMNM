<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route; 

// Route Trang chủ (Chuyển hướng về trang danh sách bài viết)
Route::get('/', function () {
    return redirect()->route('articles.index');
});

/*
|--------------------------------------------------------------------------
| BÀI 1: ROUTE ĐỊNH TUYẾN NÂNG CAO (Routing)
|--------------------------------------------------------------------------
*/

// 1. Route có tham số động + Điều kiện ràng buộc kiểu số (whereNumber)
Route::get('/articles/page/{page}', function ($page) { 
    return "Trang bài viết số: " . (int)$page; 
})->whereNumber('page')->name('articles.page'); 
 
// 2. Tham số tuỳ chọn ({slug?}) + Ràng buộc Regex (chỉ cho phép chữ thường, số, dấu gạch ngang)
Route::get('/articles/slug/{slug?}', function ($slug = 'khong-co-slug') { 
    return "Slug: " . $slug; 
})->where('slug', '[a-z0-9-]+'); 
 
// 3. Route Group với Prefix (Gom nhóm các tuyến đường có tiền tố đường dẫn '/admin')
Route::prefix('admin')->group(function () { 
    Route::get('/articles', fn() => 'Quản trị bài viết') 
         ->name('admin.articles.index'); 
});

/*
|--------------------------------------------------------------------------
| BÀI 2, 6, 7, 9: RESOURCE CONTROLLER ROUTE & ROUTE MODEL BINDING
|--------------------------------------------------------------------------
| Khai báo 1 dòng duy nhất để tự động tạo 7 route RESTful tương ứng với 7 action trong ArticleController:
| - GET    /articles              -> articles.index   (Bài 2, 3, 7, 8, 9)
| - GET    /articles/create       -> articles.create  (Bài 2, 4, 5, 8, 9)
| - POST   /articles              -> articles.store   (Bài 2, 5, 8, 9)
| - GET    /articles/{article}    -> articles.show    (Bài 2, 6: Route Model Binding)
| - GET    /articles/{article}/edit -> articles.edit  (Bài 2, 5, 8, 9)
| - PUT    /articles/{article}    -> articles.update  (Bài 2, 5, 8, 9)
| - DELETE /articles/{article}    -> articles.destroy (Bài 2, 7: Confirm & Method Spoofing)
*/
Route::resource('articles', ArticleController::class);