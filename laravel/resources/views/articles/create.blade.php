{{-- 
  BÀI 4, 5, 8, 9: TRANG TẠO BÀI VIẾT MỚI (Create View)
  - [Bài 04] Blade Components: <x-alert>, <x-input>
  - [Bài 05] Form Handling & Validation: @csrf, old(), @error
  - [Bài 08] Anonymous Component <x-button> và @push('styles') chèn CSS riêng
  - [Bài 09] Tối ưu Named Routes: route('articles.store'), route('articles.index')
--}}
@extends('layouts.app')

@section('title', 'Tạo bài viết')

{{-- [Bài 08] Dùng @push('styles') chèn CSS nhỏ dành riêng cho trang tạo bài viết --}}
@push('styles')
<style>
    .create-article-form {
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
    <h2>Tạo bài viết mới</h2>

    {{-- Sử dụng Blade Component Alert (Bài 04) --}}
    <x-alert type="success" title="Thông báo">Bài viết sau khi tạo sẽ được lưu trực tiếp vào hệ thống và hiển thị ngay trên danh sách!</x-alert>

    <div class="create-article-form">
        {{-- [Bài 09] Sử dụng Named Route 'articles.store' --}}
        <form action="{{ route('articles.store') }}" method="post">
            {{-- @csrf: Directive bảo vệ form chống tấn công CSRF (Bài 05) --}}
            @csrf
            
            {{-- Sử dụng Blade Component Input (Bài 04 & 05) --}}
            <x-input name="title" label="Tiêu đề bài viết" />

            <div class="form-group-textarea">
                <label style="display:block;margin:8px 0 4px;font-weight:500;">Nội dung bài viết</label>
                {{-- old('body'): Giữ lại giá trị cũ khi có lỗi validation (Bài 05) --}}
                <textarea name="body" rows="6" style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px;box-sizing:border-box;">{{ old('body') }}</textarea>
                
                {{-- @error('body'): Hiển thị thông báo lỗi validation riêng cho trường 'body' (Bài 05) --}}
                @error('body')
                    <div style="color:#991B1B;margin-top:4px;font-size:14px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 16px;">
                {{-- [Bài 08] Sử dụng Component <x-button> biến thể primary --}}
                <x-button variant="primary" type="submit">Lưu bài viết</x-button>
                <a href="{{ route('articles.index') }}" style="margin-left: 8px; text-decoration: none;">
                    <x-button variant="secondary" type="button">Hủy bỏ</x-button>
                </a>
            </div>
        </form>
    </div>
@endsection