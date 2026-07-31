<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm py-2">
    <div class="container">
        <a class="navbar-brand fw-semibold text-warning" href="{{ route('tin.index') }}">
            📰 Lab11 News
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="mainNav" class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('tin.index') && !request('category') && !request('q') ? 'active fw-bold' : '' }}"
                        href="{{ route('tin.index') }}">
                        Trang chủ
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ isset($currentCategory) ? 'active fw-bold text-info' : '' }}"
                        href="#" id="catDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        📂 Danh mục tin
                    </a>
                    <ul class="dropdown-menu shadow" aria-labelledby="catDropdown">
                        <li><a class="dropdown-header">Chọn chuyên mục</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        @php
                            $navCategories = \App\Models\DanhMuc::all();
                        @endphp
                        @foreach($navCategories as $cat)
                            <li>
                                <a class="dropdown-item {{ (isset($currentCategory) && $currentCategory->id == $cat->id) ? 'active fw-bold' : '' }}"
                                    href="{{ route('tin.category', $cat->slug) }}">
                                    {{ $cat->ten }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>
            </ul>

            <!-- Ô tìm kiếm -->
            <form action="{{ route('tin.index') }}" method="GET" class="d-flex me-3">
                <input class="form-control form-control-sm me-2" type="search" name="q" value="{{ request('q') }}"
                    placeholder="Tìm kiếm tin tức..." aria-label="Search">
                <button class="btn btn-sm btn-outline-light" type="submit">Tìm</button>
            </form>

            <div class="d-flex align-items-center">
                @auth
                    @if(in_array(auth()->user()->role, ['admin', 'editor']))
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-warning fw-bold me-2">
                            ⚡ Quản trị Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light me-2">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-primary">Đăng ký</a>
                @endauth
            </div>
        </div>
    </div>
</nav>