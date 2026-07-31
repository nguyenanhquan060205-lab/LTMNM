@extends('admin.layouts.main')

@section('title', 'Tin tức')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tổng quan</a></li>
    <li class="breadcrumb-item active">Tin tức</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h1 class="h4 mb-0">Danh sách bài viết</h1>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('admin.tin.index', array_merge(request()->query(), ['trash' => request('trash') ? 0 : 1])) }}">
            <i class="bi {{ request('trash') ? 'bi-list-ul' : 'bi-trash3' }} me-1"></i>
            {{ request('trash') ? 'Xem tất cả' : 'Xem thùng rác' }}
        </a>
        <a class="btn btn-primary" href="{{ route('admin.tin.create') }}">
            <i class="bi bi-plus-lg me-1"></i> Thêm bài viết
        </a>
    </div>
</div>

{{-- Advanced Search Form (BT07) --}}
<form class="row g-2 align-items-center mb-3 bg-white p-3 border rounded shadow-sm" method="get">
    @if(request('trash'))
        <input type="hidden" name="trash" value="1">
    @endif
    <div class="col-md-3">
        <input name="kw" value="{{ request('kw') }}" class="form-control" placeholder="Từ khóa tiêu đề...">
    </div>
    <div class="col-md-2">
        <select name="danhmuc_id" class="form-select">
            <option value="">-- Danh mục --</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(request('danhmuc_id') == $c->id)>{{ $c->ten }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <select name="trang_thai" class="form-select">
            <option value="">-- Trạng thái --</option>
            <option value="published" @selected(request('trang_thai') == 'published')>Đã đăng</option>
            <option value="draft" @selected(request('trang_thai') == 'draft')>Nháp</option>
        </select>
    </div>
    <div class="col-md-2">
        <input type="date" name="from" value="{{ request('from') }}" class="form-control" title="Từ ngày">
    </div>
    <div class="col-md-2">
        <input type="date" name="to" value="{{ request('to') }}" class="form-control" title="Đến ngày">
    </div>
    <div class="col-md-1">
        <button class="btn btn-outline-primary w-100"><i class="bi bi-search"></i> Lọc</button>
    </div>
</form>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:70px">ID</th>
                    <th style="width:100px">Ảnh</th>
                    <th>Tiêu đề / Slug</th>
                    <th>Danh mục</th>
                    <th>Trạng thái</th>
                    <th style="width:110px">Ngày đăng</th>
                    <th style="width:200px">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $r)
                <tr class="{{ $r->deleted_at ? 'opacity-50' : '' }}">
                    <td>{{ $r->id }}</td>
                    <td>
                        <img src="{{ $r->thumb_url }}" class="rounded border" style="width:80px;height:55px;object-fit:cover">
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">{{ $r->tieude }}</div>
                        <div class="small text-muted"><i class="bi bi-link-45deg"></i> {{ $r->slug }}</div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border">{{ $r->danhMuc->ten ?? '-' }}</span>
                    </td>
                    <td>
                        @if(($r->trang_thai ?? 'draft') === 'published')
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Đã đăng</span>
                        @else
                            <span class="badge bg-secondary"><i class="bi bi-file-earmark-text me-1"></i>Nháp</span>
                        @endif
                    </td>
                    <td class="small">{{ optional($r->ngaydang)->format('d/m/Y') }}</td>
                    <td>
                        @if(!$r->deleted_at)
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.tin.edit', $r) }}"><i class="bi bi-pencil"></i> Sửa</a>
                            <form class="d-inline" method="post" action="{{ route('admin.tin.destroy', $r) }}" onsubmit="return confirm('Đưa bài viết này vào thùng rác?')">
                                @csrf @method('delete')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Xóa</button>
                            </form>
                        @else
                            <form class="d-inline" method="post" action="{{ route('admin.tin.restore', $r->id) }}">
                                @csrf
                                <button class="btn btn-sm btn-success"><i class="bi bi-arrow-counterclockwise"></i> Khôi phục</button>
                            </form>
                            <form class="d-inline" method="post" action="{{ route('admin.tin.force-delete', $r->id) }}" onsubmit="return confirm('Xóa vĩnh viễn bài viết này?')">
                                @csrf @method('delete')
                                <button class="btn btn-sm btn-danger"><i class="bi bi-x-circle"></i> Xóa vĩnh viễn</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">Không có bài viết nào</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rows->hasPages())
    <div class="card-footer bg-white py-2">
        {{ $rows->links() }}
    </div>
    @endif
</div>
@endsection
