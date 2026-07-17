<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // --- BÀI TẬP 07: Trang "Giới thiệu khóa học" (Controller) ---
    public function about()
    {
        // Trả về view 'about.blade.php'
        return view('about');
    }
}
