# Hướng Dẫn & Báo Cáo Thực Hành Lab 08

## 1. Thông tin chung
- **Họ tên SV:** Nguyễn Anh Quân
- **Mã SV:** 2001230717
- **Project:** `lab8` (Chứa mã nguồn bài thực hành Lab 08)
- **Công nghệ sử dụng:** Laravel 11.x, MySQL (Laragon), TailwindCSS, Alpine.js.

## 2. Tổng quan các bài tập đã hoàn thành (1-8)
Lab 08 tập trung vào **Eloquent ORM**, Migration, Seeder và các kỹ thuật truy vấn dữ liệu từ cơ bản đến nâng cao trong Laravel.

* **Bài 1-3 & 6-7 (Quản lý Sản Phẩm):** 
  - Tạo bảng `categories`, `products`.
  - Thiết lập quan hệ One-to-Many (`Category` có nhiều `Product`).
  - Viết giao diện CRUD (Thêm, Xem, Sửa, Xóa) cho Sản Phẩm (Sử dụng Model Binding, Mass Assignment, SoftDeletes - Tuỳ chọn).
  - Tích hợp Factory & Seeder để phát sinh dữ liệu mẫu.

* **Bài 4 (Quản lý Sinh Viên & Khóa Học):**
  - Thiết lập quan hệ Many-to-Many giữa `Student` và `Course` thông qua bảng trung gian `course_student`.
  - Liệt kê danh sách sinh viên cùng với các khóa học mà họ đã đăng ký.

* **Bài 5 (Hồ sơ Sinh Viên):**
  - Thiết lập quan hệ One-to-One giữa `Student` và `Profile`.

* **Bài 8 (Truy Vấn Nâng Cao - Advanced Eloquent Query):**
  - Áp dụng các phương thức như `whereHas`, `withCount`, `avg`, Chunking (xử lý dữ liệu lớn) và Scope.

## 3. Workflow & Cách chạy dự án

### Yêu cầu hệ thống:
- PHP >= 8.2 (Sử dụng Laragon)
- MySQL (Laragon)
- Composer

### Các bước thiết lập:
1. **Khởi động Laragon:** Mở Laragon và Start All (Apache/Nginx & MySQL). Đảm bảo database `lab8` đã được tạo trong MySQL.
2. **Mở Terminal:** Di chuyển vào thư mục `Lab08/lab8`.
3. **Cài đặt thư viện (nếu cần):** Chạy `composer install`.
4. **Cấu hình .env:** File `.env` đã được cấu hình kết nối tới MySQL với `DB_DATABASE=lab8`, `DB_USERNAME=root`.
5. **Chạy Migration & Seeder:**
   ```bash
   php artisan migrate:fresh --seed
   ```
   Lệnh này sẽ làm mới toàn bộ database và tự động insert dữ liệu giả (Factory) cho danh mục, sản phẩm, sinh viên, khóa học.
6. **Khởi động Server:**
   ```bash
   php artisan serve --port=8000
   ```

### Truy cập các chức năng (UI):
- **Trang Sản phẩm:** `http://localhost:8000/lab8/products` (Hoặc nhấn vào tab trên menu điều hướng).
- **Trang Sinh viên:** `http://localhost:8000/lab8/students`
- **Trang Truy vấn Nâng cao:** `http://localhost:8000/lab8/advanced`

## 4. Điểm nhấn UI/UX
- Giao diện được code tay lại sử dụng **Tailwind CSS** chuẩn Premium.
- Tông màu Ocean Blue hiện đại, kết hợp Glassmorphism.
- Responsive toàn diện.