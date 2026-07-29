@props(['tin'])

<div class="card h-100 shadow-sm border-0">
    <img
        src="{{ asset('images/news/' . ($tin->hinhanh ?? 'no-image.jpg')) }}"
        class="card-img-top object-cover"
        alt="{{ $tin->tieude }}"
        onerror="this.src='{{ asset('images/news/no-image.jpg') }}'">
    
    <div class="card-body d-flex flex-column">
        @if($tin->category)
            <div class="mb-2">
                <a href="{{ route('tin.category', $tin->category->slug) }}" class="badge bg-primary text-decoration-none">
                    {{ $tin->category->name }}
                </a>
            </div>
        @endif

        <h5 class="card-title mb-2">
            <a href="{{ route('tin.show', $tin->id) }}" class="stretched-link text-decoration-none text-dark fw-bold">
                {{ $tin->tieude }}
            </a>
        </h5>

        @if($tin->tomtat)
            <p class="card-text text-muted mb-3 small">
                {{ \Illuminate\Support\Str::limit($tin->tomtat, 120) }}
            </p>
        @endif

        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
            <span class="badge bg-secondary">
                🗓️ {{ \Illuminate\Support\Carbon::parse($tin->ngaydang)->format('d/m/Y') }}
            </span>
            <small class="text-primary fw-semibold">Đọc tiếp →</small>
        </div>
    </div>
</div>
