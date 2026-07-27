<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
class ProductController extends Controller {
    public function index() {
        $products = Product::with("category")->paginate(10);
        return view("products.index", compact("products"));
    }

    public function create() {
        $categories = Category::all();
        return view("products.create", compact("categories"));
    }

    public function store(Request $request) {
        $request->validate([
            "name" => "required|string|max:255",
            "price" => "required|numeric|min:0",
            "category_id" => "required|exists:categories,id",
            "stock" => "required|integer|min:0"
        ]);
        Product::create($request->all());
        return redirect("/lab8/products")->with("success", "S?n ph?m du?c t?o thành công.");
    }

    public function edit($id) {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view("products.edit", compact("product", "categories"));
    }

    public function update(Request $request, $id) {
        $request->validate([
            "name" => "required|string|max:255",
            "price" => "required|numeric|min:0",
            "category_id" => "required|exists:categories,id",
            "stock" => "required|integer|min:0"
        ]);
        $product = Product::findOrFail($id);
        $product->update($request->all());
        return redirect("/lab8/products")->with("success", "C?p nh?t thành công.");
    }

    public function destroy($id) {
        Product::destroy($id);
        return redirect("/lab8/products")->with("success", "Xóa thành công.");
    }
}
