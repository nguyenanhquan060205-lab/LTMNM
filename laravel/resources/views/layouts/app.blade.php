{{-- 
  BÀI 3: BLADE LAYOUT & INHERITANCE (Layout khung chính / Master Layout)
  File này đóng vai trò làm khung giao diện chung cho toàn bộ trang web.
--}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    {{-- @yield('title'): Vùng giữ chỗ cho tiêu đề trang, nếu view con không định nghĩa thì dùng giá trị mặc định là 'Articles' --}}
    <title>@yield('title', 'Articles')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
        .container { max-width: 960px; margin: 24px auto; }
        .flash { padding: 10px; margin-bottom: 12px; background: #ECFDF5; color:#065F46; border-radius:8px; }
        nav a { margin-right: 8px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #e5e7eb; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
    {{-- @stack('styles'): Vùng nhận các đoạn CSS bổ sung được push từ các view con --}}
    @stack('styles')
</head>
<body>
    {{-- @include('partials.nav'): Nhúng partial view thanh điều hướng Navbar vào layout --}}
    @include('partials.nav')

    <div class="container">
        {{-- Kiểm tra và hiển thị thông báo Flash Session thành công (nếu có) --}}
        @if(session('success'))
            <div class="flash">{{ session('success') }}</div>
        @endif

        {{-- [Bài 09] Helper Breadcrumb tự động hiển thị vị trí đường dẫn theo route hiện tại --}}
        @include('partials.breadcrumb')

        {{-- @yield('content'): Vùng giữ chỗ cho nội dung chính của từng trang --}}
        @yield('content')
    </div>

    {{-- @include('partials.footer'): Nhúng partial view chân trang Footer vào layout --}}
    @include('partials.footer')

    {{-- @stack('scripts'): Vùng nhận các đoạn mã JavaScript bổ sung được push từ các view con --}}
    @stack('scripts')
</body>
</html>