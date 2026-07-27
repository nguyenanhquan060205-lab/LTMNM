<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use App\Models\Student;
use Illuminate\Http\Request;
class AdvancedController extends Controller {
    public function index() {
        // Tìm t?t c? s?n ph?m có giá > 100000
        $expensiveProducts = Product::where("price", ">", 100000)->get();

        // Ð?m s? s?n ph?m m?i danh m?c (withCount)
        $categoriesWithCount = Category::withCount("products")->get();

        // L?y danh sách sinh viên kèm s? lu?ng môn h?c dã dang ký
        $studentsWithCourseCount = Student::withCount("courses")->get();

        return view("advanced.index", compact("expensiveProducts", "categoriesWithCount", "studentsWithCourseCount"));
    }
}
