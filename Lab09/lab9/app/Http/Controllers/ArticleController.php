<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Article;
class ArticleController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $articles = Article::with("user")->latest()->paginate(10);
        return view("articles.index", compact("articles"));
    }
    public function create()
    {
        $this->authorize("create", Article::class);
        return view("articles.create");
    }
    public function store(StoreArticleRequest $request)
    {
        $this->authorize("create", Article::class);
        $data = $request->validated();
        $data["user_id"] = auth()->id();
        if ($request->hasFile("image")) {
            $path = $request->file("image")->store("articles", "public");
            $data["image_path"] = $path;
        }
        Article::create($data);
        return redirect()->route("articles.index")->with("success", "Tạo bài viết thành công.");
    }
    public function show($id)
    {
        $article = Article::findOrFail($id);
        return view("articles.show", compact("article"));
    }
    public function edit(Request $request, Article $article)
    {
        $this->authorize("update", $article);
        return view("articles.edit", compact("article"));
    }
    public function update(UpdateArticleRequest $request, Article $article)
    {
        $this->authorize("update", $article);
        $data = $request->validated();
        if ($request->hasFile("image")) {
            if (!empty($article->image_path) && Storage::disk("public")->exists($article->image_path)) {
                Storage::disk("public")->delete($article->image_path);
            }
            $data["image_path"] = $request->file("image")->store("articles", "public");
        }
        $article->update($data);
        return redirect()->route("articles.show", $article)->with("success", "Cập nhật bài viết thành công.");
    }
    public function destroy(Article $article)
    {
        $this->authorize("delete", $article);
        if (!empty($article->image_path) && Storage::disk("public")->exists($article->image_path)) {
            Storage::disk("public")->delete($article->image_path);
        }
        $article->delete();
        return redirect()->route("articles.index")->with("success", "Đã xóa bài viết.");
    }
}