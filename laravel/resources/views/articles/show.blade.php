{{-- 
  BÀI 06 & BÀI 09: TRANG CHI TIẾT BÀI VIẾT (Show View với Route Model Binding)
  - Biến $article được inject tự động thông qua Route Model Binding từ Controller.
--}}
@extends('layouts.app')

@section('title', 'Chi tiết bài viết: ' . $article->title)

@section('content')
    <div style="background: #ffffff; padding: 20px; border-radius: 8px; border: 1px solid #e5e7eb;">
        <h2>{{ $article->title }}</h2>
        <p style="color: #6b7280; font-size: 14px;">Mã bài viết: #{{ $article->id }}</p>
        <hr style="border: 0; border-top: 1px solid #e5e7eb; margin: 15px 0;">
        <div style="font-size: 16px; line-height: 1.6; color: #374151;">
            {{ $article->body }}
        </div>
        
        <div style="margin-top: 20px;">
            {{-- [Bài 08 & Bài 09] Nút quay lại sử dụng Component Button và Named Route --}}
            <a href="{{ route('articles.index') }}" style="text-decoration: none;">
                <x-button variant="secondary">Quay lại danh sách</x-button>
            </a>
            <a href="{{ route('articles.edit', $article->id) }}" style="text-decoration: none; margin-left: 8px;">
                <x-button variant="primary">Chỉnh sửa</x-button>
            </a>
        </div>
    </div>
@endsection
