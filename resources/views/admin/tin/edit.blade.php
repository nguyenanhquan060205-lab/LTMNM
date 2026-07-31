@extends('admin.layouts.main')

@section('title', 'Sửa bài viết')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tổng quan</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.tin.index') }}">Tin tức</a></li>
    <li class="breadcrumb-item active">Sửa bài viết #{{ $tin->id }}</li>
@endsection

@section('content')
<h1 class="h4 mb-3">Sửa bài viết #{{ $tin->id }}</h1>

<form class="card card-body shadow-sm" method="post" action="{{ route('admin.tin.update', $tin) }}" enctype="multipart/form-data">
    @csrf @method('put')
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="mb-3">
                <label class="form-label fw-semibold">Tiêu đề <span class="text-danger">*</span></label>
                <input name="tieude" value="{{ old('tieude', $tin->tieude) }}" class="form-control @error('tieude') is-invalid @enderror" required>
                @error('tieude')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Slug (Đường dẫn tĩnh)</label>
                <input name="slug" value="{{ old('slug', $tin->slug) }}" class="form-control @error('slug') is-invalid @enderror" placeholder="Để trống sẽ tự động tạo từ tiêu đề">
                @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tóm tắt</label>
                <textarea name="tomtat" rows="3" class="form-control @error('tomtat') is-invalid @enderror">{{ old('tomtat', $tin->tomtat) }}</textarea>
                @error('tomtat')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nội dung <span class="text-danger">*</span></label>
                <textarea name="noidung" rows="8" class="form-control @error('noidung') is-invalid @enderror" required>{{ old('noidung', $tin->noidung) }}</textarea>
                @error('noidung')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="col-lg-4">
            <div class="mb-3">
                <label class="form-label fw-semibold">Danh mục</label>
                <select name="danhmuc_id" class="form-select @error('danhmuc_id') is-invalid @enderror">
                    <option value="">-- Không chọn --</option>
                    @foreach($dm as $c)
                        <option value="{{ $c->id }}" @selected(old('danhmuc_id', $tin->danhmuc_id) == $c->id)>{{ $c->ten }}</option>
                    @endforeach
                </select>
                @error('danhmuc_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Trạng thái bài viết (BT05)</label>
                <select name="trang_thai" class="form-select @error('trang_thai') is-invalid @enderror">
                    <option value="draft" @selected(old('trang_thai', $tin->trang_thai ?? 'draft') == 'draft')>Nháp (Draft)</option>
                    <option value="published" @selected(old('trang_thai', $tin->trang_thai) == 'published')>Xuất bản (Published)</option>
                </select>
                @error('trang_thai')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Ngày đăng</label>
                <input type="date" name="ngaydang" value="{{ old('ngaydang', optional($tin->ngaydang)->toDateString()) }}" class="form-control @error('ngaydang') is-invalid @enderror">
                @error('ngaydang')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Thay đổi ảnh đại diện</label>
                <input type="file" name="hinhanh_up" class="form-control @error('hinhanh_up') is-invalid @enderror">
                <div class="mt-2">
                    <span class="small text-muted d-block mb-1">Ảnh đại diện hiện tại:</span>
                    <img src="{{ $tin->thumb_url }}" class="rounded border shadow-sm" style="width:180px;height:120px;object-fit:cover">
                </div>
                @error('hinhanh_up')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Gallery Upload (BT07) --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Thêm ảnh phụ vào bộ sưu tập</label>
                <input type="file" name="gallery_up[]" class="form-control @error('gallery_up.*') is-invalid @enderror" multiple>
                @error('gallery_up.*')<div class="invalid-feedback">{{ $message }}</div>@enderror

                @if($tin->hinhAnhs->count() > 0)
                <div class="mt-3">
                    <span class="small text-muted d-block mb-2">Các ảnh phụ hiện có:</span>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($tin->hinhAnhs as $img)
                        <div class="position-relative border rounded p-1 text-center bg-light" style="width:100px">
                            <img src="{{ asset('storage/' . $img->duongdan) }}" class="rounded mb-1" style="width:100%;height:70px;object-fit:cover">
                            <button type="submit" form="del-img-{{ $img->id }}" class="btn btn-sm btn-danger py-0 px-1 w-100" style="font-size:0.75rem">
                                <i class="bi bi-trash"></i> Xóa ảnh
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2 border-top pt-3">
        <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Cập nhật bài viết</button>
        <a class="btn btn-secondary" href="{{ route('admin.tin.index') }}">Quay lại</a>
    </div>
</form>

{{-- Separate forms for deleting individual gallery images --}}
@foreach($tin->hinhAnhs as $img)
<form id="del-img-{{ $img->id }}" method="post" action="{{ route('admin.tin.gallery.delete', $img->id) }}" class="d-none" onsubmit="return confirm('Xóa ảnh này khỏi bộ sưu tập?')">
    @csrf @method('delete')
</form>
@endforeach
@endsection
