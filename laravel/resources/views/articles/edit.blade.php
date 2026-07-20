{{-- 
  BÀI 4, 5, 8, 9: TRANG CHỈNH SỬA BÀI VIẾT (Edit View)
  - [Bài 04] Blade Component: <x-input>
  - [Bài 05] Form Handling: @csrf, @method('PUT'), old()
  - [Bài 08] Anonymous Component <x-button> và @push('styles') chèn CSS riêng
  - [Bài 09] Tối ưu Named Routes: route('articles.update', ...), route('articles.index')
--}}
@extends('layouts.app')

@section('title', 'Sửa bài viết')

{{-- [Bài 08] Dùng @push('styles') chèn CSS nhỏ dành riêng cho trang chỉnh sửa bài viết --}}
@push('styles')
<style>
    .edit-article-form {
        background: #ffffff;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }
    .form-group-textarea {
        margin-top: 12px;
    }
</style>
@endpush

@section('content')
    <h2>Sửa bài viết #{{ $article['id'] }}</h2>

    <div class="edit-article-form">
        {{-- [Bài 09] Sử dụng Named Route 'articles.update' --}}
        <form action="{{ route('articles.update', $article['id']) }}" method="post">
            {{-- @csrf: Bảo vệ form chống tấn công CSRF (Bài 05) --}}
            @csrf
            
            {{-- @method('PUT'): Giả lập phương thức HTTP PUT (Bài 05) --}}
            @method('PUT')

            {{-- Component Input hiển thị giá trị cũ hoặc giá trị từ $article['title'] (Bài 04 & 05) --}}
            <x-input name="title" label="Tiêu đề bài viết" :value="$article['title']" />

            <div class="form-group-textarea">
                <label style="display:block;margin:8px 0 4px;font-weight:500;">Nội dung bài viết</label>
                {{-- old('body', $article['body']): Giữ lại giá trị cũ người dùng nhập hoặc giá trị trong DB --}}
                <textarea name="body" rows="6" style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px;box-sizing:border-box;">{{ old('body', $article['body']) }}</textarea>
                
                @error('body')
                    <div style="color:#991B1B;margin-top:4px;font-size:14px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 16px;">
                {{-- [Bài 08] Sử dụng Component <x-button> biến thể primary --}}
                <x-button variant="primary" type="submit">Cập nhật bài viết</x-button>
                <a href="{{ route('articles.index') }}" style="margin-left: 8px; text-decoration: none;">
                    <x-button variant="secondary" type="button">Hủy bỏ</x-button>
                </a>
            </div>
        </form>
    </div>
@endsection