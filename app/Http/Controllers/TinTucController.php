<?php

namespace App\Http\Controllers;

use App\Models\DanhMuc;
use App\Models\TinTuc;
use Illuminate\Http\Request;

class TinTucController extends Controller
{
    /**
     * Display a listing of news (Danh sách tin tức công khai).
     */
    public function index(Request $request)
    {
        $query = TinTuc::with('danhMuc')->where('trang_thai', 1)->orderByDesc('ngaydang')->orderByDesc('id');

        // Tìm kiếm theo tiêu đề hoặc tóm tắt
        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('tieude', 'like', "%{$search}%")
                  ->orWhere('tomtat', 'like', "%{$search}%");
            });
        }

        $dsTin = $query->paginate(9)->withQueryString();
        $categories = DanhMuc::all();
        $currentCategory = null;

        return view('tintuc.index', compact('dsTin', 'categories', 'currentCategory', 'search'));
    }

    /**
     * Filter news by category slug.
     */
    public function category($slug)
    {
        $category = DanhMuc::where('slug', $slug)->firstOrFail();
        
        $dsTin = TinTuc::with('danhMuc')
            ->where('trang_thai', 1)
            ->where('danhmuc_id', $category->id)
            ->orderByDesc('ngaydang')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();
            
        $categories = DanhMuc::all();
        $currentCategory = $category;
        $search = null;

        return view('tintuc.index', compact('dsTin', 'categories', 'currentCategory', 'search'));
    }

    /**
     * Display the specified news article.
     */
    public function show($slug)
    {
        $tin = TinTuc::with(['danhMuc', 'hinhAnhs'])
            ->where('trang_thai', 1)
            ->where(function($q) use ($slug) {
                $q->where('slug', $slug)->orWhere('id', $slug);
            })
            ->firstOrFail();

        $tinLienQuan = TinTuc::where('id', '!=', $tin->id)
            ->where('trang_thai', 1)
            ->where('danhmuc_id', $tin->danhmuc_id)
            ->orderByDesc('ngaydang')
            ->take(3)
            ->get();

        return view('tintuc.chitiet', compact('tin', 'tinLienQuan'));
    }
}
