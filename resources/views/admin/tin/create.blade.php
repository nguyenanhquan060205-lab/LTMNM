@extends('admin.layouts.main')

@section('title', 'Thêm bài viết')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tổng quan</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.tin.index') }}">Tin tức</a></li>
    <li class="breadcrumb-item active">Thêm bài viết</li>
@endsection

@section('content')
<h1 class="h4 mb-3">Thêm bài viết mới</h1>

<form class="card card-body shadow-sm" method="post" action="{{ route('admin.tin.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="mb-3">
                <label class="form-label fw-semibold">Tiêu đề <span class="text-danger">*</span></label>
                <input name="tieude" value="{{ old('tieude') }}" class="form-control @error('tieude') is-invalid @enderror" required placeholder="Nhập tiêu đề bài viết">
                @error('tieude')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Slug (Đường dẫn tĩnh)</label>
                <input name="slug" value="{{ old('slug') }}" class="form-control @error('slug') is-invalid @enderror" placeholder="Để trống sẽ tự động tạo từ tiêu đề">
                @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tóm tắt</label>
                <textarea name="tomtat" rows="3" class="form-control @error('tomtat') is-invalid @enderror" placeholder="Mô tả ngắn gọn nội dung bài viết">{{ old('tomtat') }}</textarea>
                @error('tomtat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nội dung <span class="text-danger">*</span></label>
                <textarea name="noidung" rows="8" class="form-control @error('noidung') is-invalid @enderror" required placeholder="Nội dung chi tiết bài viết">{{ old('noidung') }}</textarea>
                @error('noidung')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="col-lg-4">
            <div class="mb-3">
                <label class="form-label fw-semibold">Danh mục</label>
                <select name="danhmuc_id" class="form-select @error('danhmuc_id') is-invalid @enderror">
                    <option value="">-- Không chọn --</option>
                    @foreach($dm as $c)
                        <option value="{{ $c->id }}" @selected(old('danhmuc_id') == $c->id)>{{ $c->ten }}</option>
                    @endforeach
                </select>
                @error('danhmuc_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Trạng thái bài viết (BT05)</label>
                <select name="trang_thai" class="form-select @error('trang_thai') is-invalid @enderror">
                    <option value="draft" @selected(old('trang_thai', 'draft') == 'draft')>Nháp (Draft)</option>
                    <option value="published" @selected(old('trang_thai') == 'published')>Xuất bản (Published)</option>
                </select>
                @error('trang_thai')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Ngày đăng</label>
                <input type="date" name="ngaydang" value="{{ old('ngaydang', now()->toDateString()) }}" class="form-control @error('ngaydang') is-invalid @enderror">
                @error('ngaydang')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Ảnh đại diện chính</label>
                <input type="file" name="hinhanh_up" class="form-control @error('hinhanh_up') is-invalid @enderror">
                <div class="form-text">Cho phép: jpg, jpeg, png, webp (tối đa 2MB)</div>
                @error('hinhanh_up')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Gallery Upload (BT07) --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Bộ sưu tập ảnh phụ (Gallery)</label>
                <input type="file" name="gallery_up[]" class="form-control @error('gallery_up.*') is-invalid @enderror" multiple>
                <div class="form-text">Có thể chọn nhiều ảnh cùng lúc</div>
                @error('gallery_up.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2 border-top pt-3">
        <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Lưu bài viết</button>
        <a class="btn btn-secondary" href="{{ route('admin.tin.index') }}">Hủy</a>
    </div>
</form>
@endsection
