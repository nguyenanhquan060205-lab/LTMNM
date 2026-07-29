@extends('layout')

@section('title', 'Sửa Tin Tức')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark fw-bold py-3">
                ✏️ Cập Nhật Tin Tức #{{ $tin->id }}
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.tintuc.update', $tin->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tiêu đề (*)</label>
                        <input type="text" name="tieude" value="{{ old('tieude', $tin->tieude) }}" class="form-control @error('tieude') is-invalid @enderror">
                        @error('tieude')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Danh mục tin</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Chọn danh mục --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $tin->category_id) == $cat->id ? 'selected' : '' }}>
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
                        <textarea name="tomtat" rows="2" class="form-control @error('tomtat') is-invalid @enderror">{{ old('tomtat', $tin->tomtat) }}</textarea>
                        @error('tomtat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nội dung chi tiết (*)</label>
                        <textarea name="noidung" rows="8" class="form-control @error('noidung') is-invalid @enderror">{{ old('noidung', $tin->noidung) }}</textarea>
                        @error('noidung')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Hình ảnh hiện tại</label>
                        @if($tin->hinhanh)
                            <div class="mb-2">
                                <img src="{{ asset('images/news/' . $tin->hinhanh) }}" class="img-thumbnail" style="max-height: 120px;" alt="{{ $tin->tieude }}">
                            </div>
                        @endif
                        <input type="file" name="hinhanh" class="form-control @error('hinhanh') is-invalid @enderror" accept=".jpg,.jpeg,.png">
                        <small class="text-muted">Đổi ảnh mới (tuỳ chọn - .jpg, .jpeg, .png tối đa 2MB)</small>
                        @error('hinhanh')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.tintuc.index') }}" class="btn btn-secondary">Hủy bỏ</a>
                        <button type="submit" class="btn btn-primary px-4">Cập nhật tin tức</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
