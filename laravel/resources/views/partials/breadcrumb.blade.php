{{-- 
  BÀI 09: HELPER BREADCRUMB
  Tự động hiển thị thanh điều hướng theo ngữ cảnh (Breadcrumb) bằng cách kiểm tra
  Route::currentRouteName() và sử dụng hàm route() thay vì hardcode URL.
--}}
@php
    $currentRoute = Route::currentRouteName();
@endphp

<nav style="margin: 12px 0 20px 0; font-size: 14px; color: #6b7280; background: #f9fafb; padding: 8px 14px; border-radius: 6px; border: 1px solid #f3f4f6;">
    <a href="{{ url('/') }}" style="color: #2563eb; text-decoration: none;">Trang chủ</a>
    
    @if(str_starts_with($currentRoute, 'articles.'))
        <span style="margin: 0 6px;">&rsaquo;</span>
        <a href="{{ route('articles.index') }}" style="color: #2563eb; text-decoration: none;">Danh sách Bài viết</a>
        
        @if($currentRoute === 'articles.create')
            <span style="margin: 0 6px;">&rsaquo;</span>
            <span style="color: #374151; font-weight: 600;">Tạo bài viết mới</span>
        @elseif($currentRoute === 'articles.edit')
            <span style="margin: 0 6px;">&rsaquo;</span>
            <span style="color: #374151; font-weight: 600;">Chỉnh sửa bài viết</span>
        @elseif($currentRoute === 'articles.show')
            <span style="margin: 0 6px;">&rsaquo;</span>
            <span style="color: #374151; font-weight: 600;">Chi tiết bài viết</span>
        @endif
    @endif
</nav>
