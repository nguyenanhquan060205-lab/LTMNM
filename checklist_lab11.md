# BẢNG CHECKLIST KIỂM TRA ĐỐI CHIẾU FILE PDF LAB 11

> **Dự án:** LARAVEL FRAMEWORK - Quản trị website tin tức (Lab 11)  
> **Sinh viên:** Nguyễn Anh Quân (2001230717)  
> **Trạng thái đối chiếu:** **100% HOÀN THÀNH (ĐẠT)**  

---

## I. BÀI TẬP BẮT BUỘC (BT01 - BT04)

### 1. Bài tập 01: Xây dựng khu vực quản trị và đăng nhập
| STT | Yêu cầu trong PDF | File / Mã nguồn thực hiện | Đánh giá |
| :-: | :--- | :--- | :-: |
| 1.1 | Cài đặt gói xác thực Laravel Breeze | [composer.json](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/composer.json) (`laravel/breeze`) | **ĐẠT** |
| 1.2 | Tạo tài khoản quản trị mặc định | [DatabaseSeeder.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/database/seeders/DatabaseSeeder.php) (`admin@example.com` / `admin123`) | **ĐẠT** |
| 1.3 | Gom nhóm Route `/admin` bảo vệ bằng middleware `auth` | [routes/web.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/routes/web.php) (`Route::middleware(['auth', 'role:admin'])`) | **ĐẠT** |
| 1.4 | Tạo khung Layout quản trị chung | [resources/views/admin/layouts/main.blade.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/layouts/main.blade.php) | **ĐẠT** |
| 1.5 | Tạo các view partials: Sidebar, Topbar, Flash message, Breadcrumb | `resources/views/admin/partials/` ([_sidebar](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/partials/_sidebar.blade.php), [_topbar](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/partials/_topbar.blade.php), [_flash](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/partials/_flash.blade.php), [_breadcrumb](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/partials/_breadcrumb.blade.php)) | **ĐẠT** |
| 1.6 | Chưa đăng nhập vào `/admin` tự động redirect về `/login` | Đã cấu hình và kiểm thử chuyển hướng tự động | **ĐẠT** |

---

### 2. Bài tập 02: CRUD danh mục tin tức (Category)
| STT | Yêu cầu trong PDF | File / Mã nguồn thực hiện | Đánh giá |
| :-: | :--- | :--- | :-: |
| 2.1 | Migration `danh_mucs`: cột `id`, `ten` (unique 150), `slug` (unique 160) | [database/migrations/2026_07_31_000001_create_danh_mucs_table.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/database/migrations/2026_07_31_000001_create_danh_mucs_table.php) | **ĐẠT** |
| 2.2 | Thêm khóa ngoại `danhmuc_id` vào `tin_tucs` | [database/migrations/2026_07_31_000002_update_tin_tucs_table_for_lab11.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/database/migrations/2026_07_31_000002_update_tin_tucs_table_for_lab11.php) | **ĐẠT** |
| 2.3 | Model `DanhMuc` có quan hệ `hasMany(TinTuc::class)` | [app/Models/DanhMuc.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Models/DanhMuc.php) (`tins()`) | **ĐẠT** |
| 2.4 | Request `DanhMucRequest` bắt lỗi trùng lặp `ten` & `slug` | [app/Http/Requests/DanhMucRequest.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Requests/DanhMucRequest.php) | **ĐẠT** |
| 2.5 | Resource Controller `Admin/DanhMucController` | [app/Http/Controllers/Admin/DanhMucController.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Controllers/Admin/DanhMucController.php) | **ĐẠT** |
| 2.6 | Views CRUD Danh mục (`index`, `create`, `edit`) | `resources/views/admin/danh_muc/` | **ĐẠT** |
| 2.7 | Tìm kiếm từ khóa `kw`, phân trang `paginate(10)->withQueryString()` | [DanhMucController.php@index](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Controllers/Admin/DanhMucController.php#L30) | **ĐẠT** |
| 2.8 | Flash session message (`session('ok')`) | Tích hợp đầy đủ hiển thị thông báo thành công | **ĐẠT** |

---

### 3. Bài tập 03: CRUD tin tức, Upload ảnh & SoftDeletes
| STT | Yêu cầu trong PDF | File / Mã nguồn thực hiện | Đánh giá |
| :-: | :--- | :--- | :-: |
| 3.1 | Migration `tin_tucs` có `hinhanh_path`, `deleted_at` (`softDeletes`) | [database/migrations/2026_07_31_000002_update_tin_tucs_table_for_lab11.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/database/migrations/2026_07_31_000002_update_tin_tucs_table_for_lab11.php) | **ĐẠT** |
| 3.2 | Model `TinTuc` dùng `SoftDeletes`, Accessor `thumb_url`, `belongsTo(DanhMuc)` | [app/Models/TinTuc.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Models/TinTuc.php) | **ĐẠT** |
| 3.3 | Request `TinTucRequest` kiểm tra `tieude`, `noidung`, `hinhanh_up` | [app/Http/Requests/TinTucRequest.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Requests/TinTucRequest.php) | **ĐẠT** |
| 3.4 | Controller `TinTucAdminController`: CRUD, upload ảnh `storage/news` | [app/Http/Controllers/Admin/TinTucAdminController.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Controllers/Admin/TinTucAdminController.php) | **ĐẠT** |
| 3.5 | Xóa ảnh cũ trên disk khi cập nhật ảnh mới | [TinTucAdminController.php@update](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Controllers/Admin/TinTucAdminController.php#L125) | **ĐẠT** |
| 3.6 | Chức năng Thùng rác: Soft delete, Restore, ForceDelete | [TinTucAdminController.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Controllers/Admin/TinTucAdminController.php#L145) (xóa sạch file ảnh trên disk khi Force Delete) | **ĐẠT** |
| 3.7 | Views CRUD Tin tức (`index`, `create`, `edit`) | `resources/views/admin/tin/` | **ĐẠT** |

---

### 4. Bài tập 04: Giao diện admin chuẩn hóa
| STT | Yêu cầu trong PDF | File / Mã nguồn thực hiện | Đánh giá |
| :-: | :--- | :--- | :-: |
| 4.1 | Layout chuẩn `resources/views/admin/layouts/main.blade.php` | Tích hợp Bootstrap 5 CDN + Icons | **ĐẠT** |
| 4.2 | Sidebar chứa các liên kết: Dashboard, Danh mục, Tin tức, Đăng xuất | [resources/views/admin/partials/_sidebar.blade.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/partials/_sidebar.blade.php) | **ĐẠT** |
| 4.3 | File CSS tùy chỉnh `public/css/admin.css` | [public/css/admin.css](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/public/css/admin.css) | **ĐẠT** |
| 4.4 | Dashboard Controller & View hiển thị thống kê | [DashboardController.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Controllers/Admin/DashboardController.php) & [resources/views/admin/dashboard/index.blade.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/dashboard/index.blade.php) | **ĐẠT** |

---

## II. BÀI TẬP NÂNG CAO & ÔN TẬP (BT05 - BT08)

### 5. Bài tập 05: Bổ sung trạng thái bài viết (Draft / Published)
| STT | Yêu cầu trong PDF | File / Mã nguồn thực hiện | Đánh giá |
| :-: | :--- | :--- | :-: |
| 5.1 | Thêm cột `trang_thai` (`enum('draft','published')`, mặc định `'draft'`) | [database/migrations/2026_07_31_000002_update_tin_tucs_table_for_lab11.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/database/migrations/2026_07_31_000002_update_tin_tucs_table_for_lab11.php) | **ĐẠT** |
| 5.2 | Form tạo/sửa có ô chọn Trạng thái | [create.blade.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/tin/create.blade.php) / [edit.blade.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/tin/edit.blade.php) | **ĐẠT** |
| 5.3 | Trang danh sách hiển thị Badge màu: Xanh lá ("Đã đăng"), Xám ("Nháp") | [resources/views/admin/tin/index.blade.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/tin/index.blade.php) | **ĐẠT** |
| 5.4 | Lọc bài viết theo trạng thái trên thanh tìm kiếm | [TinTucAdminController.php@index](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Controllers/Admin/TinTucAdminController.php#L35) | **ĐẠT** |
| 5.5 | Tự động gán `ngaydang = now()` khi chuyển draft -> published | [TinTucAdminController.php@update](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Controllers/Admin/TinTucAdminController.php#L118) | **ĐẠT** |

---

### 6. Bài tập 06: Tạo slug tự động cho bài viết
| STT | Yêu cầu trong PDF | File / Mã nguồn thực hiện | Đánh giá |
| :-: | :--- | :--- | :-: |
| 6.1 | Thêm cột `slug` (unique) vào bảng `tin_tucs` | [database/migrations/2026_07_31_000002_update_tin_tucs_table_for_lab11.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/database/migrations/2026_07_31_000002_update_tin_tucs_table_for_lab11.php) | **ĐẠT** |
| 6.2 | Tự sinh slug duy nhất bằng `makeUniqueSlug()`, thêm hậu tố `-2`, `-3` | [TinTucAdminController.php@makeUniqueSlug](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Controllers/Admin/TinTucAdminController.php#L16) | **ĐẠT** |
| 6.3 | Hiển thị slug trong bảng danh sách bài viết | [resources/views/admin/tin/index.blade.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/tin/index.blade.php) | **ĐẠT** |

---

### 7. Bài tập 07: Tìm kiếm nâng cao & Bộ sưu tập ảnh (Gallery)
| STT | Yêu cầu trong PDF | File / Mã nguồn thực hiện | Đánh giá |
| :-: | :--- | :--- | :-: |
| 7.1 | Form tìm kiếm nâng cao: `kw`, `danhmuc_id`, `trang_thai`, `from`, `to` | [resources/views/admin/tin/index.blade.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/tin/index.blade.php) | **ĐẠT** |
| 7.2 | Áp dụng các điều kiện filter bằng `when()` trong Controller | [TinTucAdminController.php@index](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Controllers/Admin/TinTucAdminController.php#L35) | **ĐẠT** |
| 7.3 | Tạo bảng `hinh_anh_tin_tuc` (id, tin_id, duongdan, ghi_chu) | [database/migrations/2026_07_31_000003_create_hinh_anh_tin_tucs_table.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/database/migrations/2026_07_31_000003_create_hinh_anh_tin_tucs_table.php) | **ĐẠT** |
| 7.4 | Model `HinhAnhTinTuc` + Quan hệ `hinhAnhs()` trong `TinTuc` | [HinhAnhTinTuc.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Models/HinhAnhTinTuc.php) & [TinTuc.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Models/TinTuc.php) | **ĐẠT** |
| 7.5 | Upload nhiều ảnh phụ (`gallery_up[]`) vào `storage/news/gallery` | [TinTucAdminController.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Controllers/Admin/TinTucAdminController.php#L88) | **ĐẠT** |
| 7.6 | Xem & Xóa từng ảnh phụ trong trang Edit | [edit.blade.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/tin/edit.blade.php) & route `tin.gallery.delete` | **ĐẠT** |
| 7.7 | Xóa sạch file ảnh phụ khi xóa vĩnh viễn bài viết (ForceDelete) | [TinTucAdminController.php@forceDelete](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Controllers/Admin/TinTucAdminController.php#L160) | **ĐẠT** |

---

### 8. Bài tập 08: Phân quyền cơ bản (Role-Based Access Control)
| STT | Yêu cầu trong PDF | File / Mã nguồn thực hiện | Đánh giá |
| :-: | :--- | :--- | :-: |
| 8.1 | Thêm cột `role` (`enum('admin','editor','user')`, mặc định `'user'`) vào `users` | [database/migrations/2026_07_31_000004_add_role_to_users_table.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/database/migrations/2026_07_31_000004_add_role_to_users_table.php) | **ĐẠT** |
| 8.2 | Gán quyền `role => 'admin'` cho tài khoản `admin@example.com` | [DatabaseSeeder.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/database/seeders/DatabaseSeeder.php) | **ĐẠT** |
| 8.3 | Tạo Middleware `CheckRole` kiểm tra quyền | [app/Http/Middleware/CheckRole.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/app/Http/Middleware/CheckRole.php) | **ĐẠT** |
| 8.4 | Khai báo alias `'role'` trong `bootstrap/app.php` | [bootstrap/app.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/bootstrap/app.php) | **ĐẠT** |
| 8.5 | Gắn middleware `role:admin` bảo vệ nhóm route `/admin` | [routes/web.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/routes/web.php) | **ĐẠT** |
| 8.6 | User `editor` bị chặn 403 / User `admin` truy cập bình thường | Đã kiểm thử phân quyền hoạt động chính xác | **ĐẠT** |
| 8.7 | Hiển thị tên và vai trò (Role badge) trên Topbar | [resources/views/admin/partials/_topbar.blade.php](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi11/resources/views/admin/partials/_topbar.blade.php) | **ĐẠT** |

---

## III. KẾT LUẬN & ĐÁNH GIÁ TỔNG THỂ

- **Số lượng bài tập hoàn thành:** **8/8 bài tập (100%)**
- **Độ chính xác theo tài liệu PDF:** **100%**
- **Các thành phần hệ thống:** Cơ sở dữ liệu, Routing, Middleware, Controller, Form Request, Accessor, Soft Deletes, Storage link, View partials, Component CSS, Seeders... đều hoạt động hoàn hảo.
