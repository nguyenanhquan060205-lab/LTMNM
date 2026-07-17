<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // --- Bài tập 03: Controller & Blade: danh sách sinh viên (ôn mảng tĩnh) ---
    public function index()
    {
        // Khai báo mảng tĩnh để ôn tập PHP mảng cơ bản
        $students = [
            ['name' => 'Nguyễn An', 'age' => 19, 'email' => 'an@huit.edu.vn'],
            ['name' => 'Trần Bình', 'age' => 18, 'email' => 'binh@huit.edu.vn'],
            ['name' => 'Lê Chi', 'age' => 17, 'email' => 'chi@huit.edu.vn'],
            ['name' => 'Phạm Dũng', 'age' => 20, 'email' => 'dung@huit.edu.vn'],
            ['name' => 'Đỗ Em', 'age' => 21, 'email' => 'em@huit.edu.vn'],
        ];

        // Truyền biến $students sang view 'students.index' bằng hàm compact
        return view('students.index', compact('students'));
    }

    // --- Bài tập 04: Model, Migration & Eloquent (Truy xuất từ Database) ---
    // --- Bài tập 06: Mở rộng Blade directive (Xử lý lọc theo gender) ---
    public function indexDb()
    {
        // Lấy giá trị 'gender' từ URL (GET Request). Giá trị có thể là 'male', 'female', hoặc null
        $gender = request('gender'); 
        
        // Tạo query Eloquent từ Model Student, sắp xếp ID giảm dần (mới nhất lên đầu)
        $query = \App\Models\Student::query()->orderBy('id', 'desc');
        
        // (Bài 06) Nếu người dùng có chọn filter giới tính thì thêm điều kiện WHERE vào câu query
        if ($gender) {
            $query->where('gender', $gender);
        }
        
        // Thực hiện phân trang 5 dòng/trang. 
        // Lệnh appends() giúp giữ lại tham số '?gender=...' trên thanh URL khi chuyển trang
        $students = $query->paginate(5)->appends(compact('gender'));
        
        return view('students.index_db', compact('students', 'gender'));
    }

    // --- Bài tập 05: Bài tập tích hợp - So sánh mảng tĩnh vs CSDL Eloquent ---
    public function combined()
    {
        // Nguồn dữ liệu 1: Mảng tĩnh
        $static = [
            ['name' => 'Nguyễn An', 'age' => 19, 'email' => 'an@huit.edu.vn', 'gender' => 'male'],
            ['name' => 'Trần Bình', 'age' => 18, 'email' => 'binh@huit.edu.vn', 'gender' => 'male'],
            ['name' => 'Lê Chi', 'age' => 17, 'email' => 'chi@huit.edu.vn', 'gender' => 'female'],
        ];

        // Nguồn dữ liệu 2: CSDL Database qua Eloquent (phân trang)
        $db = \App\Models\Student::orderBy('id', 'desc')->paginate(5);
        
        // Lấy tham số 'source' từ URL để biết người dùng đang chọn tab nào. Mặc định là 'db'
        $source = request('source', 'db');

        return view('students.combined', compact('static', 'db', 'source'));
    }

    // --- Bài tập 08: Form tạo sinh viên mới (Hiển thị Form) ---
    public function create()
    {
        return view('students.create');
    }

    // --- Bài tập 08: Form tạo sinh viên mới (Xử lý Lưu dữ liệu POST + Validate) ---
    public function store(Request $request)
    {
        // 1. Validate dữ liệu người dùng gửi lên. Trả về thông báo lỗi nếu không hợp lệ
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email', // unique: kiểm tra không được trùng email trong bảng students
            'age' => 'nullable|integer|min:16',
            'gender' => 'nullable|in:male,female'
        ]);

        // 2. Nếu validate qua thì insert vào Database bằng Eloquent Mass Assignment
        Student::create($request->all());

        // 3. Redirect về danh sách sinh viên kèm theo một Flash Session (thông báo thành công)
        return redirect('/students/db')->with('success', 'Tạo mới thành công');
    }
}
