@extends('layouts.layout')

@section('title', 'Tạo bài viết')

@section('content')
<div style="background:white; padding:24px; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
    <h2 style="font-size:1.5rem; font-weight:bold; margin-top:0; margin-bottom:16px; color:#111827;">Tạo bài viết</h2>

    <div style="background:#eff6ff; color:#1e40af; border:1px solid #bfdbfe; padding:12px 16px; border-radius:6px; margin-bottom:20px; font-size:0.9rem;">
        <strong>Lưu ý:</strong> Bài viết mới sẽ được kiểm tra Validation và lưu vào CSDL MySQL.
    </div>

    <form action="{{ route('articles.store') }}" method="post" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom:16px;">
            <label style="display:block; font-weight:600; margin-bottom:4px; color:#374151;">Tiêu đề</label>
            <input type="text" name="title" value="{{ old('title') }}" style="width:100%; max-width:400px; padding:8px; border:1px solid #d1d5db; border-radius:4px; box-sizing:border-box;">
            @error('title')
                <div style="color:#dc2626; margin-top:4px; font-size:0.875rem;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom:16px;">
            <label style="display:block; font-weight:600; margin-bottom:4px; color:#374151;">Nội dung</label>
            <textarea name="body" rows="6" style="width:100%; max-width:400px; padding:8px; border:1px solid #d1d5db; border-radius:4px; box-sizing:border-box;">{{ old('body') }}</textarea>
            @error('body')
                <div style="color:#dc2626; margin-top:4px; font-size:0.875rem;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block; font-weight:600; margin-bottom:4px; color:#374151;">Ảnh minh hoạ (tuỳ chọn - chỉ chấp nhận: .jpg, .jpeg, .png, tối đa 2MB)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png">
            @error('image')
                <div style="color:#dc2626; margin-top:4px; font-size:0.875rem;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" style="background:#2563eb; color:white; border:none; padding:8px 18px; border-radius:4px; cursor:pointer; font-weight:500;">Lưu bài viết</button>
    </form>
</div>
@endsection