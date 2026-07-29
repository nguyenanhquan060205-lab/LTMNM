<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\TinTuc;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TinTucController extends Controller
{
    /**
     * Display a listing of news (Danh sách tin tức - Bài 2, Bài 4, Bài 5, Bài 7).
     */
    public function index(Request $request)
    {
        $query = TinTuc::with('category')->orderByDesc('ngaydang')->orderByDesc('id');

        // Tìm kiếm theo tiêu đề hoặc tóm tắt (Bài 7)
        if ($search = $request->input('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('tieude', 'like', "%{$search}%")
                  ->orWhere('tomtat', 'like', "%{$search}%");
            });
        }

        // Lọc theo danh mục (Bài 5)
        if ($catSlug = $request->input('category')) {
            $category = Category::where('slug', $catSlug)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }

        $dsTin = $query->paginate(9)->withQueryString();
        $categories = Category::all();
        $currentCategory = $catSlug ? Category::where('slug', $catSlug)->first() : null;

        return view('tintuc.index', compact('dsTin', 'categories', 'currentCategory', 'search'));
    }

    /**
     * Filter news by category slug (Bài 5).
     */
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $dsTin = TinTuc::with('category')
            ->where('category_id', $category->id)
            ->orderByDesc('ngaydang')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();
            
        $categories = Category::all();
        $currentCategory = $category;
        $search = null;

        return view('tintuc.index', compact('dsTin', 'categories', 'currentCategory', 'search'));
    }

    /**
     * Display the specified news article (Chi tiết tin tức - Bài 3).
     */
    public function show($id)
    {
        $tin = TinTuc::with('category')->findOrFail($id);
        $tinLienQuan = TinTuc::where('id', '!=', $tin->id)
            ->where('category_id', $tin->category_id)
            ->orderByDesc('ngaydang')
            ->take(3)
            ->get();

        return view('tintuc.chitiet', compact('tin', 'tinLienQuan'));
    }

    /**
     * Admin Index - Manage news articles (Bài 6).
     */
    public function adminIndex(Request $request)
    {
        $query = TinTuc::with('category')->orderByDesc('id');

        if ($search = $request->input('q')) {
            $query->where('tieude', 'like', "%{$search}%");
        }

        $dsTin = $query->paginate(10)->withQueryString();

        return view('admin.tintuc.index', compact('dsTin', 'search'));
    }

    /**
     * Admin Create - Form adding new article (Bài 6).
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.tintuc.create', compact('categories'));
    }

    /**
     * Admin Store - Save new article (Bài 6).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tieude' => 'required|string|max:200',
            'tomtat' => 'nullable|string|max:300',
            'noidung' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'hinhanh' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'tieude.required' => 'Tiêu đề không được để trống.',
            'tieude.max' => 'Tiêu đề tối đa 200 ký tự.',
            'noidung.required' => 'Nội dung không được để trống.',
            'hinhanh.image' => 'File tải lên phải là hình ảnh.',
            'hinhanh.mimes' => 'Hình ảnh phải có định dạng jpg, jpeg hoặc png.',
            'hinhanh.max' => 'Dung lượng ảnh tối đa là 2048 KB.',
        ]);

        if ($request->hasFile('hinhanh')) {
            $file = $request->file('hinhanh');
            $filename = time() . '_' . Str::slug($request->tieude) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/news'), $filename);
            $validated['hinhanh'] = $filename;
        } else {
            $validated['hinhanh'] = '1.jpg';
        }

        $validated['ngaydang'] = now();

        TinTuc::create($validated);

        return redirect()->route('admin.tintuc.index')
            ->with('success', 'Thêm bài viết mới thành công!');
    }

    /**
     * Admin Edit - Form editing article (Bài 6).
     */
    public function edit($id)
    {
        $tin = TinTuc::findOrFail($id);
        $categories = Category::all();
        return view('admin.tintuc.edit', compact('tin', 'categories'));
    }

    /**
     * Admin Update - Update article (Bài 6).
     */
    public function update(Request $request, $id)
    {
        $tin = TinTuc::findOrFail($id);

        $validated = $request->validate([
            'tieude' => 'required|string|max:200',
            'tomtat' => 'nullable|string|max:300',
            'noidung' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'hinhanh' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'tieude.required' => 'Tiêu đề không được để trống.',
            'tieude.max' => 'Tiêu đề tối đa 200 ký tự.',
            'noidung.required' => 'Nội dung không được để trống.',
            'hinhanh.image' => 'File tải lên phải là hình ảnh.',
            'hinhanh.mimes' => 'Hình ảnh phải có định dạng jpg, jpeg hoặc png.',
            'hinhanh.max' => 'Dung lượng ảnh tối đa là 2048 KB.',
        ]);

        if ($request->hasFile('hinhanh')) {
            $file = $request->file('hinhanh');
            $filename = time() . '_' . Str::slug($request->tieude) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/news'), $filename);
            $validated['hinhanh'] = $filename;
        }

        $tin->update($validated);

        return redirect()->route('admin.tintuc.index')
            ->with('success', 'Cập nhật bài viết thành công!');
    }

    /**
     * Admin Destroy - Delete article (Bài 6).
     */
    public function destroy($id)
    {
        $tin = TinTuc::findOrFail($id);
        $tin->delete();

        return redirect()->route('admin.tintuc.index')
            ->with('success', 'Đã xóa bài viết thành công!');
    }
}
