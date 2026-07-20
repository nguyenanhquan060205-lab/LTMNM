# HƯỚNG DẪN CHẠY VÀ REVIEW TỪNG BÀI TẬP (BÀI 01 ĐẾN BÀI 09)
**Môn:** Lập Trình Mã Nguồn Mở | **Framework:** Laravel 12  
**Học viên:** Nguyễn Anh Quân - STT: 2001230717  

---

## BƯỚC KHỞI ĐỘNG SERVER

Mở Terminal (CMD / PowerShell / Git Bash) tại thư mục dự án `laravel` và chạy lệnh:

```bash
php artisan serve
```

Server sẽ chạy tại địa chỉ mặc định: **`http://127.0.0.1:8000`**

---

## CHI TIẾT CÁCH TEST VÀ REVIEW TỪNG BÀI TẬP

### BÀI 01: Routing Nâng Cao cho mô-đun Bài Viết (Articles)
* **Mục tiêu:** Hiểu tham số động, tham số tùy chọn với regex, named route và route group có prefix `admin`.
* **File liên quan:** [`routes/web.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/routes/web.php#L5-L25)
* **Các bước kiểm tra trên trình duyệt:**
  1. **Route tham số động + ràng buộc kiểu số (`whereNumber`):**
     * URL: `http://127.0.0.1:8000/articles/page/5`
     * Kết quả: Trình duyệt in ra `Trang bài viết số: 5`.
     * *Thử lỗi:* Nhập `http://127.0.0.1:8000/articles/page/abc` -> Trả về **404 Not Found** (do `abc` không phải là số).
  2. **Route tham số tùy chọn + ràng buộc Regex (`[a-z0-9-]+`):**
     * URL: `http://127.0.0.1:8000/articles/slug/laravel-12-routing`
     * Kết quả: Trình duyệt in ra `Slug: laravel-12-routing`.
     * URL (không truyền slug): `http://127.0.0.1:8000/articles/slug`
     * Kết quả: Trình duyệt in ra giá trị mặc định `Slug: khong-co-slug`.
  3. **Route Group với Prefix `admin`:**
     * URL: `http://127.0.0.1:8000/admin/articles`
     * Kết quả: Trình duyệt in ra `Quản trị bài viết`.

---

### BÀI 02: Controller RESTful & Resource Routes cho Article
* **Mục tiêu:** Tạo Resource Controller chuẩn RESTful hỗ trợ 7 action CRUD.
* **File liên quan:** 
  * [`routes/web.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/routes/web.php#L27-L40) (`Route::resource('articles', ArticleController::class)`)
  * [`ArticleController.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/app/Http/Controllers/ArticleController.php)
* **Các bước kiểm tra:**
  1. **Xem danh sách Route trong Terminal:**
     ```bash
     php artisan route:list --path=articles
     ```
     * Thấy xuất hiện đủ 7 route chuẩn RESTful: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`.
  2. **Kiểm tra trên trình duyệt:**
     * URL: `http://127.0.0.1:8000/articles`
     * Trả về giao diện danh sách bài viết từ hàm `index()`.

---

### BÀI 03: Blade Layout, Partials và Stacks
* **Mục tiêu:** Kế thừa giao diện chung (Master Layout), tách Navbar/Footer thành partial views, dùng `@stack` chèn JS/CSS.
* **File liên quan:**
  * Layout chính: [`resources/views/layouts/app.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/layouts/app.blade.php)
  * Navbar Partial: [`resources/views/partials/nav.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/partials/nav.blade.php)
  * Footer Partial: [`resources/views/partials/footer.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/partials/footer.blade.php)
  * View danh sách: [`resources/views/articles/index.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/articles/index.blade.php)
* **Các bước kiểm tra:**
  1. Truy cập `http://127.0.0.1:8000/articles`.
  2. Thấy thanh điều hướng Navbar màu đen ở trên (`partials.nav`) và dòng copyright ở dưới chân trang (`partials.footer`).
  3. Mở **F12** (Developer Tools) -> Chuyển sang tab **Console** -> Thấy dòng chữ `Articles index loaded` (chứng minh `@push('scripts')` hoạt động).

---

### BÀI 04: Blade Components: `<x-alert>` và `<x-input>`
* **Mục tiêu:** Tạo các thành phần giao diện tái sử dụng (Blade Components).
* **File liên quan:**
  * Alert Component: [`resources/views/components/alert.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/components/alert.blade.php)
  * Input Component: [`resources/views/components/input.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/components/input.blade.php)
* **Các bước kiểm tra:**
  1. Truy cập `http://127.0.0.1:8000/articles/create`.
  2. Thấy khung thông báo màu xanh/vàng *"Bài viết sau khi tạo sẽ được lưu..."* được render bởi thẻ `<x-alert>`.
  3. Thấy ô nhập *"Tiêu đề bài viết"* được render bởi thẻ `<x-input>`.

---

### BÀI 05: Form cơ bản: Tạo/Sửa bài viết + CSRF + Validation inline
* **Mục tiêu:** Xây dựng Form có bảo vệ CSRF (`@csrf`), method spoofing (`@method('PUT')`), Validate dữ liệu đầu vào và giữ lại giá trị cũ `old()`.
* **File liên quan:**
  * Trang tạo mới: [`resources/views/articles/create.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/articles/create.blade.php)
  * Trang chỉnh sửa: [`resources/views/articles/edit.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/articles/edit.blade.php)
* **Các bước kiểm tra:**
  1. **Test Validation lỗi:**
     * Truy cập `http://127.0.0.1:8000/articles/create`.
     * Để trống thông tin và nhấn nút **Lưu bài viết**.
     * Hệ thống chặn lại và hiển thị thông báo lỗi bằng chữ màu đỏ dưới từng ô nhập.
  2. **Test Lưu dữ liệu thành công:**
     * Nhập Tiêu đề: `Bài viết thử nghiệm mới`
     * Nhập Nội dung: `Đây là nội dung bài viết thử nghiệm có độ dài trên 10 ký tự.`
     * Bấm **Lưu bài viết** -> Hệ thống tự động lưu bài viết mới và chuyển hướng về `/articles` kèm thông báo Flash màu xanh thành công. Bài viết mới xuất hiện ngay trên danh sách!

---

### BÀI 06: Route Model Binding (Implicit)
* **Mục tiêu:** Tự động Inject instance Model `Article` dựa trên tham số truyền vào trên URL.
* **File liên quan:**
  * Model Article: [`app/Models/Article.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/app/Models/Article.php)
  * Controller: [`ArticleController.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/app/Http/Controllers/ArticleController.php#L69-L76) (`public function show(Article $article)`)
  * View Chi tiết: [`resources/views/articles/show.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/articles/show.blade.php)
* **Các bước kiểm tra:**
  1. Tại trang danh sách `http://127.0.0.1:8000/articles`, nhấn nút **Xem** ở bài viết #1 hoặc bài viết mới tạo.
  2. Trình duyệt chuyển sang URL `http://127.0.0.1:8000/articles/1`.
  3. Laravel tự động lấy dữ liệu từ `Article Model` và hiển thị chi tiết tiêu đề & nội dung bài viết.
  4. *Thử lỗi:* Nhập URL `http://127.0.0.1:8000/articles/999` -> Trả về màn hình **404 Not Found** (do ID 999 không tồn tại).

---

### BÀI 07: Form Xoá An Toàn bằng Confirm & Method Spoofing
* **Mục tiêu:** Sử dụng `@method('DELETE')`, `@csrf` và Javascript `confirm()` để xóa bài viết an toàn.
* **File liên quan:** [`resources/views/articles/index.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/articles/index.blade.php#L26-L32)
* **Các bước kiểm tra:**
  1. Truy cập `http://127.0.0.1:8000/articles`.
  2. Nhấn nút **Xoá** ở 1 dòng bất kỳ.
  3. Hộp thoại thông báo JS xuất hiện: *"Bạn có chắc chắn muốn xóa bài viết #... này không?"*.
  4. Nhấn **Cancel** -> Không có gì thay đổi.
  5. Nhấn **OK** -> Bài viết bị xoá khỏi danh sách và hiển thị thông báo Flash *"Đã xoá thành công bài viết..."*.

---

### BÀI 08: Nâng Cấp UI (Anonymous Component `<x-button>` & `@push('styles')`)
* **Mục tiêu:** Tạo Button component với các biến thể màu sắc (`primary`, `danger`, `secondary`) và chèn CSS riêng cho từng trang.
* **File liên quan:**
  * Component Button: [`resources/views/components/button.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/components/button.blade.php)
* **Các bước kiểm tra:**
  1. Quan sát giao diện:
     * Nút **Lưu / Cập nhật** có màu xanh dương (`variant="primary"`).
     * Nút **Xoá** có màu đỏ (`variant="danger"`).
     * Nút **Hủy bỏ / Quay lại** có màu xám (`variant="secondary"`).
  2. Mở **F12** tại trang `/articles/create` -> Tab **Elements** -> Kiểm tra thẻ `<head>` sẽ thấy thẻ `<style>` riêng của trang tạo bài viết được đẩy vào nhờ `@push('styles')`.

---

### BÀI 09: Tối Ưu Named Routes trong View & Breadcrumb Helper
* **Mục tiêu:** Sử dụng `route(...)` thay vì hardcode URL và tạo Helper Breadcrumb tự động hiển thị vị trí trang hiện tại.
* **File liên quan:**
  * Partial Breadcrumb: [`resources/views/partials/breadcrumb.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/partials/breadcrumb.blade.php)
  * Master Layout: [`resources/views/layouts/app.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/layouts/app.blade.php#L34)
* **Các bước kiểm tra:**
  1. Chuyển đổi qua lại giữa các trang trong ứng dụng.
  2. Quan sát thanh Breadcrumb nằm ngay dưới thanh Menu:
     * Tại `/articles`: `Trang chủ > Danh sách Bài viết`
     * Tại `/articles/create`: `Trang chủ > Danh sách Bài viết > Tạo bài viết mới`
     * Tại `/articles/1/edit`: `Trang chủ > Danh sách Bài viết > Chỉnh sửa bài viết`
     * Tại `/articles/1`: `Trang chủ > Danh sách Bài viết > Chi tiết bài viết`
  3. Mọi đường dẫn liên kết đều hoạt động mượt mà bằng Named Routes.

---

## TÓM TẮT THỦ THUẬT KHI BÁO CÁO VỚI GIẢNG VIÊN

1. Mở file [`routes/web.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/routes/web.php) cho giảng viên xem cấu trúc khai báo Route từ Bài 1 và Bài 2.
2. Mở file [`ArticleController.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/app/Http/Controllers/ArticleController.php) giải thích 7 action CRUD, việc nạp Session lưu dữ liệu thực tế và Validation ở `store()` / `update()`.
3. Thao tác demo trực tiếp trên giao diện web: **Tạo mới 1 bài viết** -> **Chỉnh sửa bài viết** -> **Xem chi tiết** -> **Xóa bài viết** để chứng minh toàn bộ bài tập chạy 100% hoàn hảo!
