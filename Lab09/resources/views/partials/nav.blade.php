<nav style="padding:12px 24px; background:#111827; color:white; display:flex; justify-content:space-between; align-items:center;">
    <div style="display:flex; gap:20px; align-items:center;">
        <a href="{{ url('/') }}" style="color:#ffffff; text-decoration:none; font-weight:600;">Trang chủ</a>
        <a href="{{ route('articles.index') }}" style="color:#ffffff; text-decoration:none; font-weight:600;">Articles</a>
        @auth
            <a href="{{ route('articles.create') }}" style="color:#ffffff; text-decoration:none; font-weight:600;">Tạo bài viết</a>
        @endauth
        @can('admin')
            <a href="{{ route('admin.dashboard') }}" style="color:#ffffff; text-decoration:none; font-weight:600;">Quản trị Admin</a>
        @endcan
    </div>

    <div style="display:flex; gap:16px; align-items:center;">
        @auth
            <span style="color:#9ca3af; font-size:0.9rem;">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" style="background:none; border:none; color:#ffffff; cursor:pointer; text-decoration:underline;">Đăng xuất</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}" style="color:#ffffff; text-decoration:none;">Đăng nhập</a>
            <a href="{{ route('register') }}" style="color:#ffffff; text-decoration:none;">Đăng ký</a>
        @endguest
    </div>
</nav>
