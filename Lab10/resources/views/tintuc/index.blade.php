@extends('layout')

@section('title', isset($currentCategory) ? 'Danh mục: ' . $currentCategory->name : ($search ? 'Kết quả tìm kiếm: ' . $search : 'Danh sách tin tức'))

@section('content')
<!-- Khối lọc Danh mục dạng Pill Bar hiện đại ngay trên trang tin -->
<div class="card shadow-sm border-0 mb-4 bg-white">
    <div class="card-body p-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="fw-bold text-dark me-2">📂 Chuyên mục:</span>
            <a href="{{ route('tin.index') }}" class="btn btn-sm {{ (!request('category') && !isset($currentCategory) && !request()->routeIs('tin.category')) ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">
                Tất cả tin
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('tin.category', $cat->slug) }}" class="btn btn-sm {{ (isset($currentCategory) && $currentCategory->id == $cat->id) ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
    <h1 class="h3 mb-0 text-primary font-weight-bold">
        @if(isset($currentCategory))
            📂 Danh mục: {{ $currentCategory->name }}
        @elseif($search)
            🔍 Kết quả tìm kiếm cho: "{{ $search }}"
        @else
            📰 Danh sách tin tức mới nhất
        @endif
    </h1>
    @if(isset($currentCategory) || $search)
        <a href="{{ route('tin.index') }}" class="btn btn-sm btn-outline-secondary">
            Xem tất cả tin tức
        </a>
    @endif
</div>

@if($dsTin->isEmpty())
    <div class="alert alert-warning text-center py-4">
        <h5>Không tìm thấy bài viết nào!</h5>
        <p class="mb-0 text-muted">Vui lòng thử lại với từ khóa hoặc danh mục khác.</p>
    </div>
@else
    <div class="row g-4">
        @foreach($dsTin as $tin)
            <div class="col-md-6 col-lg-4">
                <x-news.card :tin="$tin" />
            </div>
        @endforeach
    </div>

    <!-- Phân trang Bootstrap 5 (Bài 4, Bài 7) -->
    <div class="mt-5 d-flex justify-content-center">
        {{ $dsTin->links() }}
    </div>
@endif
@endsection
