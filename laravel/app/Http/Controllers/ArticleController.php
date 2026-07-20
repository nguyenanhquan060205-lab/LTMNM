<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

/*
|--------------------------------------------------------------------------
| BÀI 2, 5, 6, 7: ARTICLE CONTROLLER (LƯU TRỮ THỰC TẾ QUA SESSION)
|--------------------------------------------------------------------------
| Xử lý đầy đủ các hành động CRUD (Thêm, Xem, Sửa, Xóa) cho bài viết và
| lưu trữ trực tiếp vào Session để bài viết thực sự lưu lại và hiển thị trên giao diện.
*/
class ArticleController extends Controller
{
    /**
     * Khởi tạo và lấy danh sách bài viết từ Session.
     */
    private function getArticles()
    {
        if (!session()->has('articles')) {
            $defaultArticles = [
                ['id' => 1, 'title' => 'Giới thiệu Laravel 12', 'body' => 'Nội dung bài viết 1: Tìm hiểu các tính năng mới trong Laravel 12.'],
                ['id' => 2, 'title' => 'Blade Components', 'body' => 'Nội dung bài viết 2: Hướng dẫn xây dựng và tái sử dụng Blade Components.'],
            ];
            session(['articles' => $defaultArticles]);
        }
        return session('articles', []);
    }

    /**
     * [Bài 02] Hiển thị danh sách các bài viết (GET /articles)
     */
    public function index()
    {
        $articles = $this->getArticles();
        return view('articles.index', compact('articles'));
    }

    /**
     * [Bài 02 & 05] Hiển thị form tạo mới bài viết (GET /articles/create)
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * [Bài 02, 05] Xử lý LƯU bài viết mới thực tế vào hệ thống (POST /articles)
     */
    public function store(Request $request)
    {
        // [Bài 05] Validation kiểm tra dữ liệu đầu vào
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body'  => ['required', 'string', 'min:10'],
        ]);

        $articles = $this->getArticles();

        // Tự động sinh ID mới tăng dần
        $newId = count($articles) > 0 ? max(array_column($articles, 'id')) + 1 : 1;

        $newArticle = [
            'id'    => $newId,
            'title' => $validated['title'],
            'body'  => $validated['body'],
        ];

        // Thêm bài viết mới vào mảng và lưu lại vào Session
        $articles[] = $newArticle;
        session(['articles' => $articles]);

        // Chuyển hướng về danh sách bài viết kèm thông báo thành công
        return redirect()->route('articles.index')
            ->with('success', "Tạo thành công bài viết #{$newId}: \"{$validated['title']}\"!");
    }

    /**
     * [Bài 06] Hiển thị chi tiết bài viết với Implicit Route Model Binding (GET /articles/{article})
     */
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    /**
     * [Bài 02 & 05] Hiển thị form chỉnh sửa bài viết (GET /articles/{article}/edit)
     */
    public function edit(string $id)
    {
        $articles = $this->getArticles();
        $article = collect($articles)->firstWhere('id', (int)$id);

        if (!$article) {
            abort(404, "Không tìm thấy bài viết có ID là #{$id}");
        }

        return view('articles.edit', compact('article'));
    }

    /**
     * [Bài 02, 05] Xử lý CẬP NHẬT bài viết thực tế (PUT /articles/{article})
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body'  => ['required', 'string', 'min:10'],
        ]);

        $articles = $this->getArticles();
        $found = false;

        foreach ($articles as &$item) {
            if ($item['id'] == $id) {
                $item['title'] = $validated['title'];
                $item['body']  = $validated['body'];
                $found = true;
                break;
            }
        }

        if ($found) {
            session(['articles' => $articles]);
            return redirect()->route('articles.index')
                ->with('success', "Cập nhật bài viết #{$id} thành công!");
        }

        return redirect()->route('articles.index')->with('error', "Không tìm thấy bài viết.");
    }

    /**
     * [Bài 02 & 07] Xoá bài viết thực tế khỏi hệ thống (DELETE /articles/{article})
     */
    public function destroy(string $id)
    {
        $articles = $this->getArticles();
        $filtered = array_values(array_filter($articles, fn($item) => $item['id'] != $id));

        session(['articles' => $filtered]);

        return redirect()->route('articles.index')
            ->with('success', "Đã xoá thành công bài viết #{$id}!");
    }
}