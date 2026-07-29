<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel 12 Lab')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background-color: #ffffff; color: #111827; margin: 0; }
    </style>
</head>
<body class="bg-white min-h-screen flex flex-col">
    @include('partials.nav')

    <div class="container mx-auto px-4 py-6 max-w-4xl flex-1">
        @if(session('success'))
            <div style="background:#d1fae5; color:#065f46; border:1px solid #a7f3d0; padding:12px 16px; border-radius:6px; margin-bottom:16px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background:#fee2e2; color:#991b1b; border:1px solid #fca5a5; padding:12px 16px; border-radius:6px; margin-bottom:16px;">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>

    <footer style="text-align:center; padding:16px; font-size:0.875rem; color:#6b7280; border-top:1px solid #e5e7eb; background:#ffffff; margin-top:24px;">
        © HUIT – Khoa CNTT. Laravel 12 Lab.
    </footer>
</body>
</html>
