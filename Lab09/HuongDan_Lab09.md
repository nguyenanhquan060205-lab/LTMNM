# Hướng Dẫn & Báo Cáo Thực Hành Lab 09

## 1. Thông tin chung
- **Họ tên SV:** Nguyễn Anh Quân
- **Mã SV:** 2001230717
- **Project:** `lab9` (Chứa mã nguồn bài thực hành Lab 09)
- **Công nghệ sử dụng:** Laravel 11.x, MySQL, Laravel Breeze, TailwindCSS.

## 2. Tổng quan các bài tập đã hoàn thành (1-10)
Lab 09 tập trung vào **Security, Authentication (Xác thực) và Authorization (Phân quyền)**.

* **Bài 1, 2, 6 (Validation & Form Request):**
  - Xây dựng `StoreArticleRequest` và `UpdateArticleRequest`.
  - Validate Rule tùy chỉnh `NoForbiddenWords` để cấm các từ nhạy cảm trong Tiêu đề.
  - Việt hóa toàn bộ câu thông báo lỗi (folder `lang/vi`).

* **Bài 3 (Middleware & Security):**
  - Tạo Middleware `CheckAdmin` để chặn các Route quan trọng.
  - Cấu hình loại trừ bảo mật CSRF cho route `/webhook/*`.
  
* **Bài 4 (Authentication):**
  - Cài đặt hệ thống đăng nhập/đăng ký với **Laravel Breeze**.
  - Hiển thị Navigation khác nhau cho Khách (`@guest`) và Người dùng (`@auth`).

* **Bài 5, 9 (Authorization - Policy & Gate):**
  - Khai báo Gate `admin` để xác định tài khoản Quản trị.
  - Khai báo `ArticlePolicy`: Khóa chức năng Edit/Delete, chỉ cho phép "Tác giả" của bài viết thực hiện (người khác truy cập vào link edit sẽ bị lỗi 403).

* **Bài 10 (Testing):**
  - Viết `AuthTest.php` để test luồng Đăng nhập và test cơ chế chặn khách truy cập route bảo vệ (trả về 302 -> /login).

## 3. Workflow & Cách chạy dự án

### Các bước thiết lập:
1. **Khởi động Laragon:** (Apache + MySQL). Database `lab9` đã được tạo sẵn.
2. **Terminal:** Di chuyển vào thư mục `Lab09/lab9`.
3. **Chạy Migration & Seeder:**
   ```bash
   php artisan migrate:fresh --seed
   ```
   *Note: Quá trình Seeder đã tự động tạo ra 2 tài khoản mẫu và 10 bài viết mẫu.*
4. **Build giao diện CSS (Rất Quan Trọng):**
   ```bash
   npm install
   npm run build
   ```
   *(Bước này đã được thực hiện để compile Tailwind CSS).*
5. **Khởi động Server:**
   ```bash
   php artisan serve --port=8001
   ```

### Thông tin Test (Tài khoản Seed sẵn):
- **Tài khoản Admin:** `demo@huit.edu.vn` | Password: `password123`
- **Tài khoản Thường:** `student@huit.edu.vn` | Password: `password123`

### Truy cập chức năng:
- **Trang chủ (Danh sách bài viết):** `http://localhost:8001/`
- **Đăng nhập:** `http://localhost:8001/login`

## 4. Điểm nhấn UI/UX
- Áp dụng UI cao cấp (Premium UI) với hiệu ứng bóng mờ (backdrop-blur).
- Chuyển động Animation (Animated Blobs) ở màn hình Đăng nhập/Đăng ký.
- Cấu trúc Card bài viết với Grid hiện đại, có hình minh họa (Upload Image).
- UX cực tốt: Form validation có focus ring rõ ràng, thông báo mượt mà bằng Alpine.js.