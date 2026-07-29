@extends('layout')

@section('title', 'Quản lý Tin Tức (Admin)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <h1 class="h3 mb-0 text-dark font-weight-bold">⚡ Trang Quản Lý Tin Tức (Admin CRUD)</h1>
    <a href="{{ route('admin.tintuc.create') }}" class="btn btn-success fw-bold">
        + Thêm tin tức mới
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-3">
        <form action="{{ route('admin.tintuc.index') }}" method="GET" class="row g-2">
            <div class="col-md-9">
                <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Nhập tiêu đề tin tức để tìm...">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 60px;">ID</th>
                    <th style="width: 100px;">Hình ảnh</th>
                    <th>Tiêu đề</th>
                    <th>Danh mục</th>
                    <th style="width: 140px;">Ngày đăng</th>
                    <th style="width: 160px;" class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dsTin as $tin)
                    <tr>
                        <td class="fw-bold">{{ $tin->id }}</td>
                        <td>
                            <img src="{{ asset('images/news/' . ($tin->hinhanh ?? 'no-image.jpg')) }}" class="rounded object-cover" style="width: 80px; height: 50px;" alt="{{ $tin->tieude }}" onerror="this.src='{{ asset('images/news/no-image.jpg') }}'">
                        </td>
                        <td>
                            <a href="{{ route('tin.show', $tin->id) }}" class="text-decoration-none text-dark fw-bold" target="_blank">
                                {{ $tin->tieude }}
                            </a>
                            @if($tin->tomtat)
                                <div class="small text-muted text-truncate" style="max-width: 400px;">{{ $tin->tomtat }}</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-info text-dark">{{ $tin->category->name ?? 'Không xác định' }}</span>
                        </td>
                        <td class="small text-muted">
                            {{ \Illuminate\Support\Carbon::parse($tin->ngaydang)->format('d/m/Y') }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.tintuc.edit', $tin->id) }}" class="btn btn-sm btn-outline-warning me-1">Sửa</a>
                            <form action="{{ route('admin.tintuc.destroy', $tin->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa tin tức này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Chưa có bài viết nào trong CSDL.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4 d-flex justify-content-center">
    {{ $dsTin->links() }}
</div>
@endsection
