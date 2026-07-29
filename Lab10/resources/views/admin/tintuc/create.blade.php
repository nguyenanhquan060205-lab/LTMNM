@extends('layout')

@section('title', 'Thêm Tin Tức Mới')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white fw-bold py-3">
                ➕ Thêm Tin Tức Mới
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.tintuc.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tiêu đề (*)</label>
                        <input type="text" name="tieude" value="{{ old('tieude') }}" class="form-control @error('tieude') is-invalid @enderror" placeholder="Nhập tiêu đề tin tức...">
                        @error('tieude')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Danh mục tin</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Chọn danh mục --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tóm tắt ngắn</label>
                        <textarea name="tomtat" rows="2" class="form-control @error('tomtat') is-invalid @enderror" placeholder="Nhập tóm tắt bài viết...">{{ old('tomtat') }}</textarea>
                        @error('tomtat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nội dung chi tiết (*)</label>
                        <textarea name="noidung" rows="8" class="form-control @error('noidung') is-invalid @enderror" placeholder="Nhập nội dung đầy đủ bài viết...">{{ old('noidung') }}</textarea>
                        @error('noidung')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Hình ảnh minh hoạ (tuỳ chọn)</label>
                        <input type="file" name="hinhanh" class="form-control @error('hinhanh') is-invalid @enderror" accept=".jpg,.jpeg,.png">
                        <small class="text-muted">Định dạng chấp nhận: .jpg, .jpeg, .png (tối đa 2MB)</small>
                        @error('hinhanh')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.tintuc.index') }}" class="btn btn-secondary">Quay lại</a>
                        <button type="submit" class="btn btn-success px-4">Lưu tin tức</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
