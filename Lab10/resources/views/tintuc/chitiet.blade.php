@extends('layout')

@section('title', $tin->tieude)

@section('content')
<article class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card shadow-sm border-0 overflow-hidden">
            @if($tin->hinhanh)
                <img src="{{ asset('images/news/' . $tin->hinhanh) }}" class="img-fluid w-100 object-cover" style="height: 380px;" alt="{{ $tin->tieude }}" onerror="this.src='{{ asset('images/news/no-image.jpg') }}'">
            @endif

            <div class="card-body p-4 p-md-5">
                <header class="mb-4">
                    @if($tin->category)
                        <div class="mb-2">
                            <a href="{{ route('tin.category', $tin->category->slug) }}" class="badge bg-primary text-decoration-none">
                                {{ $tin->category->name }}
                            </a>
                        </div>
                    @endif

                    <h1 class="h2 fw-bold text-dark mb-3">{{ $tin->tieude }}</h1>

                    <div class="text-muted small border-bottom pb-3 d-flex align-items-center gap-3">
                        <span>🗓️ Ngày đăng: {{ \Illuminate\Support\Carbon::parse($tin->ngaydang)->format('d/m/Y H:i') }}</span>
                    </div>
                </header>

                @if($tin->tomtat)
                    <div class="lead text-secondary mb-4 p-3 bg-light border-start border-4 border-primary rounded-end">
                        <strong>Tóm tắt:</strong> {{ $tin->tomtat }}
                    </div>
                @endif

                <div class="fs-5 lh-lg text-dark mb-4 text-justify">
                    {!! nl2br(e($tin->noidung)) !!}
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('tin.index') }}" class="btn btn-secondary px-4">
                        ← Quay lại danh sách
                    </a>

                    <a href="{{ route('admin.tintuc.edit', $tin->id) }}" class="btn btn-outline-warning">
                        ✏️ Sửa bài viết này
                    </a>
                </div>
            </div>
        </div>

        @if(isset($tinLienQuan) && $tinLienQuan->isNotEmpty())
            <div class="mt-5">
                <h4 class="h5 fw-bold mb-3 text-primary">📰 Tin tức liên quan cùng danh mục</h4>
                <div class="row g-3">
                    @foreach($tinLienQuan as $item)
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-body">
                                    <h6 class="card-title mb-2">
                                        <a href="{{ route('tin.show', $item->id) }}" class="text-decoration-none text-dark fw-bold">
                                            {{ $item->tieude }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">🗓️ {{ \Illuminate\Support\Carbon::parse($item->ngaydang)->format('d/m/Y') }}</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</article>
@endsection
