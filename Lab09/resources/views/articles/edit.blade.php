@extends('layouts.layout')

@section('title', 'Sửa bài viết')

@section('content')
<div>
    <h2 style="font-size:1.5rem; font-weight:bold; margin-top:0; margin-bottom:16px;">Sửa bài viết #{{ $article->id }}</h2>

    <form action="{{ route('articles.update', $article) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom:16px;">
            <label style="display:block; font-weight:500; margin-bottom:4px;">Tiêu đề</label>
            <input type="text" name="title" value="{{ old('title', $article->title) }}" style="width:100%; max-width:400px; padding:6px 8px; border:1px solid #767676; border-radius:2px; box-sizing:border-box;">
            @error('title')
                <div style="color:#b91c1c; margin-top:4px; font-size:0.9rem;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom:16px;">
            <label style="display:block; font-weight:500; margin-bottom:4px;">Nội dung</label>
            <textarea name="body" rows="6" style="width:100%; max-width:400px; padding:6px 8px; border:1px solid #767676; border-radius:2px; box-sizing:border-box;">{{ old('body', $article->body) }}</textarea>
            @error('body')
                <div style="color:#b91c1c; margin-top:4px; font-size:0.9rem;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-weight:500; margin-bottom:4px;">Ảnh minh hoạ (tuỳ chọn)</label>
            @if($article->image_path)
                <div style="margin-bottom:8px;">
                    <img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->title }}" style="max-width:140px; max-height:100px;">
                </div>
            @endif
            <input type="file" name="image" accept=".jpg,.jpeg,.png">
            @error('image')
                <div style="color:#b91c1c; margin-top:4px; font-size:0.9rem;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" style="background:#e5e7eb; border:1px solid #adadad; padding:4px 16px; border-radius:3px; cursor:pointer; font-size:0.9rem;">Lưu</button>
    </form>
</div>
@endsection
