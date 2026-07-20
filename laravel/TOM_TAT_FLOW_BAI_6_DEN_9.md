# HƯỚNG DẪN GIẢI THÍCH FULL LUỒNG HOẠT ĐỘNG (FLOW) TỪ BÀI 06 ĐẾN BÀI 09
**Môn:** Lập Trình Mã Nguồn Mở | **Framework:** Laravel 12  
**Học viên:** Nguyễn Anh Quân - STT: 2001230717  

---

## 1. SƠ ĐỒ LUỒNG TƯƠNG TÁC GIAO DIỆN NGUYÊN BẢN (DIRECT UI INTERACTION FLOW)

Sơ đồ dưới đây mô tả toàn bộ hành trình tương tác của người dùng trên giao diện web đối với 4 tính năng chính từ Bài 06 đến Bài 09:

```mermaid
flowchart TD
    IndexPage[Trang Danh Sách Bài Viết: /articles] -->|Click nút 'Xem'| ShowPage[Trang Chi Tiết Bài Viết: /articles/{id}]
    IndexPage -->|Click nút 'Xoá'| DeleteAction[Hành Động Xoá Bài Viết An Toàn]
    IndexPage -->|Click 'Tạo bài viết' / 'Sửa'| FormPage[Trang Form Bài Viết: Create / Edit]

    %% BÀI 06: ROUTE MODEL BINDING
    subgraph B6 [Bài 06: Route Model Binding]
        ShowPage --> ShowUI[Tự động Inject Model Article + Breadcrumb: Chi tiết bài viết]
        ShowUI -->|Click 'Quay lại'| IndexPage
    end

    %% BÀI 07: FORM XOÁ AN TOÀN
    subgraph B7 [Bài 07: Form Xoá An Toàn]
        DeleteAction --> ConfirmJS{Bật Popup JS confirm: Xác nhận xoá?}
        ConfirmJS -- Chọn Cancel --> CancelDel[Hủy thao tác - Giữ nguyên giao diện]
        ConfirmJS -- Chọn OK --> ExecDel[Submit Form POST với _method=DELETE + Xoá khỏi Session + Redirect /articles]
        ExecDel --> FlashDel[Hiển thị Flash Session thành công màu xanh + Bảng mất dòng đã xoá]
    end

    %% BÀI 08: NÂNG CẤP UI COMPONENT & STYLES
    subgraph B8 [Bài 08: Nâng Cấp UI]
        FormPage --> UIComp[Render nút bấm bằng Component x-button variant=primary/danger/secondary]
        UIComp --> UIStyle[Đẩy CSS riêng của Form qua @push 'styles' vào @stack 'styles' ở Head]
    end

    %% BÀI 09: BREADCRUMB & NAMED ROUTES
    subgraph B9 [Bài 09: Named Routes & Breadcrumb Helper]
        IndexPage & ShowPage & FormPage --> RouteNav[Dùng hàm route 'articles.*' thay vì URL cứng]
        RouteNav --> BreadcrumbUI[Breadcrumb nhận Route::currentRouteName để tự động hiển thị cấp vị trí]
    end
```

---

## 2. GIẢI THÍCH CHI TIẾT TỪNG BÀI (FULL CODE, CƠ CHẾ VÀ WORKFLOW)

---

### BÀI 06: ROUTE MODEL BINDING (IMPLICIT BINDING)

#### A. Khái niệm & Cơ chế kỹ thuật:
* **Khái niệm:** Thông thường, Controller nhận tham số đường dẫn dưới dạng một chuỗi hoặc số nguyên (ví dụ: `public function show($id)`). Sau đó ta phải tự gọi database để tìm kiếm bài viết có ID đó. Route Model Binding cho phép Laravel **tự động truy vấn và tiêm (inject) thẳng đối tượng Model `Article`** vào hàm trong Controller.
* **Cơ chế:** Khi URL là `/articles/1`, Laravel thấy tham số `{article}` trong Route khớp tên biến `$article` kiểu `Article` trong Controller. Laravel tự động kích hoạt phương thức `resolveRouteBinding($value)` trong Model [`Article.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/app/Models/Article.php).

#### B. Sơ đồ Workflow Bài 06:

```mermaid
flowchart TD
    A[Người dùng click Xem URL: /articles/1] --> B[routes/web.php khớp Route: GET /articles/{article}]
    B --> C[Laravel tự động gọi Article::resolveRouteBinding với ID = 1]
    C --> D{Có tìm thấy ID = 1 trong CSDL / Session không?}
    D -- Tìm thấy --> E[Tự động tạo instance Article $article và truyền vào Controller show]
    D -- Không thấy --> F[Laravel tự động ném lỗi 404 Not Found]
    E --> G[ArticleController::show nạp View articles.show]
    G --> H[Hiển thị giao diện chi tiết tiêu đề & nội dung bài viết]
```

#### C. Các tệp mã nguồn liên quan:
1. **Model [`app/Models/Article.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/app/Models/Article.php):**
   ```php
   public function resolveRouteBinding($value, $field = null)
   {
       $articles = session('articles', []);
       $articleData = collect($articles)->firstWhere('id', (int)$value);
       if (!$articleData) abort(404, "Không tìm thấy bài viết #{$value}");

       $article = new static();
       $article->id = $articleData['id'];
       $article->title = $articleData['title'];
       $article->body = $articleData['body'];
       return $article;
   }
   ```
2. **Controller [`ArticleController.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/app/Http/Controllers/ArticleController.php#L69-L73):**
   ```php
   public function show(Article $article)
   {
       return view('articles.show', compact('article'));
   }
   ```
3. **View Chi Tiết [`resources/views/articles/show.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/articles/show.blade.php):** Truy cập dữ liệu trực tiếp qua thuộc tính đối tượng `$article->title` và `$article->body`.

---

### BÀI 07: FORM XOÁ AN TOÀN (CONFIRM JS & METHOD SPOOFING)

#### A. Khái niệm & Cơ chế kỹ thuật:
* **Tại sao phải dùng Form riêng cho nút Xoá?** Trong chuẩn HTML, thẻ `<a>` chỉ gửi được request `GET`. Nếu dùng thẻ `<a>` để xoá dữ liệu, kẻ gian có thể gửi link độc hại để xoá dữ liệu người dùng. Vì vậy hành động xoá **bắt buộc phải dùng Form gửi request DELETE**.
* **Method Spoofing (`@method('DELETE')`):** Trình duyệt HTML mặc định chỉ hỗ trợ `method="POST"` hoặc `"GET"`. Thẻ `@method('DELETE')` sẽ tạo ra một input ẩn `<input type="hidden" name="_method" value="DELETE">`. Laravel đọc trường ẩn này để gọi đúng phương thức `destroy()` trong Controller.
* **Bảo mật CSRF (`@csrf`):** Tạo ra token ngẫu nhiên bảo vệ ứng dụng chống tấn công giả mạo yêu cầu.
* **Xác nhận người dùng (`confirm()` JS):** Ngăn chặn việc bấm nhầm nút xoá.

#### B. Sơ đồ Workflow Bài 07:

```mermaid
flowchart TD
    A[Người dùng bấm nút Xoá tại dòng bài viết ở trang /articles] --> B[Sự kiện onclick=confirm kích hoạt Popup Javascript]
    B --> C{Người dùng chọn OK hay Cancel?}
    C -- Chọn Cancel --> D[Hủy hành động Submit Form - Không làm gì]
    C -- Chọn OK --> E[Submit Form POST với trường ẩn _method=DELETE và _token=CSRF]
    E --> F[routes/web.php nhận request và gọi ArticleController::destroy]
    F --> G[Controller lọc loại bỏ bài viết khỏi Session]
    G --> H[Chuyển hướng redirect về /articles kèm Flash Session success]
    H --> I[Giao diện hiển thị thông báo màu xanh: Đã xoá thành công]
```

#### C. Các tệp mã nguồn liên quan:
1. **View Danh Sách [`resources/views/articles/index.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/articles/index.blade.php#L26-L32):**
   ```blade
   <form action="{{ route('articles.destroy', $a['id']) }}" method="post" style="display:inline">
       @csrf
       @method('DELETE')
       <x-button variant="danger" type="submit" onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết #{{ $a['id'] }} này không?')">
           Xoá
       </x-button>
   </form>
   ```
2. **Controller [`ArticleController.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/app/Http/Controllers/ArticleController.php#L121-L130):**
   ```php
   public function destroy(string $id)
   {
       $articles = $this->getArticles();
       $filtered = array_values(array_filter($articles, fn($item) => $item['id'] != $id));
       session(['articles' => $filtered]);
       return redirect()->route('articles.index')->with('success', "Đã xoá thành công bài viết #{$id}!");
   }
   ```

---

### BÀI 08: NÂNG CẤP UI (ANONYMOUS COMPONENT `<x-button>` & `@push('styles')`)

#### A. Khái niệm & Cơ chế kỹ thuật:
* **Anonymous Component:** Là thành phần Blade Component chỉ gồm 1 file `.blade.php` nằm trong thư mục `resources/views/components/` mà không cần tệp Class PHP đi kèm.
* **Directive `@props`:** Khai báo danh sách tham số đầu vào kèm giá trị mặc định cho Component.
* **Thuộc tính `$attributes->merge()`:** Giúp hợp nhất các style mặc định của Component với các attribute truyền thêm từ bên ngoài (như `onclick`, `type`, `class`).
* **Kỹ thuật Scoped CSS (`@push` và `@stack`):** Trang con truyền CSS riêng vào khối `@push('styles')`, Master Layout dùng `@stack('styles')` ở thẻ `<head>` để nhận và chèn CSS. Giúp CSS không bị trùng lặp hoặc ảnh hưởng sang các trang khác.

#### B. Sơ đồ Workflow Bài 08:

```mermaid
flowchart TD
    A[View nạp thẻ custom: <x-button variant=primary/danger/secondary>] --> B[Component button.blade.php nhận prop variant]
    B --> C[Tra bảng style lấy mã màu: Primary=Xanh, Danger=Đỏ, Secondary=Xám]
    C --> D[Attributes merge hợp nhất onclick, type và style]
    E[View create/edit chứa khối @push 'styles'] --> F[Đẩy đoạn CSS riêng vào vị trí @stack 'styles' trong thẻ head của app.blade.php]
    D --> G[Render giao diện chuẩn HTML với nút bấm thiết kế riêng và CSS dành riêng cho trang]
    F --> G
```

#### C. Các tệp mã nguồn liên quan:
1. **Component Button [`resources/views/components/button.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/components/button.blade.php):**
   ```blade
   @props(['variant' => 'primary', 'type' => 'submit'])
   @php
       $styles = [
           'primary'   => 'background-color: #2563eb; color: #ffffff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer;',
           'danger'    => 'background-color: #dc2626; color: #ffffff; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer;',
           'secondary' => 'background-color: #4b5563; color: #ffffff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer;',
       ];
       $baseStyle = $styles[$variant] ?? $styles['primary'];
   @endphp
   <button type="{{ $type }}" {{ $attributes->merge(['style' => $baseStyle]) }}>
       {{ $slot }}
   </button>
   ```
2. **Master Layout [`resources/views/layouts/app.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/layouts/app.blade.php#L18):** Chứa thẻ `@stack('styles')` trong phần `<head>`.
3. **Form View [`resources/views/articles/create.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/articles/create.blade.php#L10-L24):** Chứa đoạn mã `@push('styles')` định dạng riêng cho form.

---

### BÀI 09: NAMED ROUTES & DYNAMIC BREADCRUMB HELPER

#### A. Khái niệm & Cơ chế kỹ thuật:
* **Tối ưu Named Routes (`route('tên_route')`):** Trong `routes/web.php`, các đường dẫn được gán tên định danh (như `articles.index`, `articles.create`). Sử dụng hàm `route('articles.index')` giúp tạo URL động, nếu sau này thay đổi đường dẫn URL thực tế thì giao diện không bị hỏng.
* **Dynamic Breadcrumb Helper:** Sử dụng hàm `Route::currentRouteName()` để kiểm tra trang hiện tại của người dùng. Từ đó tự động tạo thanh điều hướng phân cấp (Breadcrumb) cho người dùng biết họ đang ở đâu.

#### B. Sơ đồ Workflow Bài 09:

```mermaid
flowchart TD
    A[Người dùng truy cập vào tuyến đường bất kỳ, VD: /articles/1/edit] --> B[web.php khớp Route có tên là articles.edit]
    B --> C[Master Layout app.blade.php nạp partial breadcrumb.blade.php]
    C --> D[Breadcrumb chạy hàm Route::currentRouteName lấy chuỗi 'articles.edit']
    D --> E{Kiểm tra điều kiện tên route}
    E -- Trùng articles.index --> F[Render: Trang chủ > Danh sách Bài viết]
    E -- Trùng articles.create --> G[Render: Trang chủ > Danh sách Bài viết > Tạo bài viết mới]
    E -- Trùng articles.edit --> H[Render: Trang chủ > Danh sách Bài viết > Chỉnh sửa bài viết]
    E -- Trùng articles.show --> I[Render: Trang chủ > Danh sách Bài viết > Chi tiết bài viết]
```

#### C. Các tệp mã nguồn liên quan:
1. **Partial Breadcrumb [`resources/views/partials/breadcrumb.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/partials/breadcrumb.blade.php):**
   ```blade
   @php $currentRoute = Route::currentRouteName(); @endphp
   <nav style="margin: 12px 0 20px 0; font-size: 14px; color: #6b7280; background: #f9fafb; padding: 8px 14px; border-radius: 6px;">
       <a href="{{ url('/') }}">Trang chủ</a>
       @if(str_starts_with($currentRoute, 'articles.'))
           &rsaquo; <a href="{{ route('articles.index') }}">Danh sách Bài viết</a>
           @if($currentRoute === 'articles.create') &rsaquo; <span>Tạo bài viết mới</span>
           @elseif($currentRoute === 'articles.edit') &rsaquo; <span>Chỉnh sửa bài viết</span>
           @elseif($currentRoute === 'articles.show') &rsaquo; <span>Chi tiết bài viết</span>
           @endif
       @endif
   </nav>
   ```
2. **Master Layout [`resources/views/layouts/app.blade.php`](file:///e:/LuuDuLieuSinhVien/NguyenAnhQuan_2001230717_Buoi7/laravel/resources/views/layouts/app.blade.php#L34):** `@include('partials.breadcrumb')` đặt ngay trên nội dung chính `@yield('content')`.

---

## 3. SƠ ĐỒ LUỒNG LƯU TRỮ VÀ ĐỌC DỮ LIỆU THỰC TẾ TRONG SESSION

```
 [Xem Chi Tiết Bài 06] ──(GET /articles/1)──> [show()] ──> Model Binding lấy $article từ Session ──> Render View show.blade.php
                                                                                                            │
 [Sửa Dữ Liệu Bài 08/09] ──(PUT /articles/1)─> [update()] ─> Cập nhật dữ liệu vào Session ─────────────────┼─> [Redirect /articles]
                                                                                                            │   Đọc Session hiển thị lên bảng danh sách
 [Xoá An Toàn Bài 07] ───(DELETE /articles/1)─> [destroy()]─> Confirm JS OK -> Lọc bỏ khỏi Session ─────────┘
```
