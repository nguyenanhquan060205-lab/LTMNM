<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/*
|--------------------------------------------------------------------------
| BÀI 06: MODEL ARTICLE & ROUTE MODEL BINDING (ĐỌC TỪ SESSION)
|--------------------------------------------------------------------------
| Model đại diện cho đối tượng Bài viết (Article).
| Tìm kiếm và truyền tự động đối tượng Article từ Session.
*/
class Article extends Model
{
    protected $fillable = ['id', 'title', 'body'];

    /**
     * [Bài 06] Tìm kiếm bài viết từ Session cho Route Model Binding
     */
    public function resolveRouteBinding($value, $field = null)
    {
        $articles = session('articles', [
            ['id' => 1, 'title' => 'Giới thiệu Laravel 12', 'body' => 'Nội dung bài viết 1: Tìm hiểu các tính năng mới trong Laravel 12.'],
            ['id' => 2, 'title' => 'Blade Components', 'body' => 'Nội dung bài viết 2: Hướng dẫn xây dựng và tái sử dụng Blade Components.'],
        ]);

        $articleData = collect($articles)->firstWhere('id', (int)$value);

        // Nếu không tìm thấy ID bài viết -> Ném lỗi 404
        if (!$articleData) {
            abort(404, "Không tìm thấy bài viết có ID là #{$value}");
        }

        // Tạo instance Article từ mảng dữ liệu
        $article = new static();
        $article->id = $articleData['id'];
        $article->title = $articleData['title'];
        $article->body = $articleData['body'];

        return $article;
    }
}
