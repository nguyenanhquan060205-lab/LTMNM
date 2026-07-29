<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Bảng điều khiển (Dashboard)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900 mb-2">Xin chào, {{ Auth::user()->name }}! 👋</h3>
                <p class="text-sm text-gray-600 mb-6">Bạn đã đăng nhập thành công vào hệ thống Laravel Lab 09.</p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <a href="{{ route('articles.index') }}" class="p-4 bg-sky-50 border border-sky-200 rounded-xl hover:bg-sky-100 transition-colors block">
                        <h4 class="font-bold text-sky-900 text-base">📚 Danh sách Bài viết</h4>
                        <p class="text-xs text-sky-700 mt-1">Xem tất cả các bài viết trong CSDL.</p>
                    </a>

                    <a href="{{ route('articles.create') }}" class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl hover:bg-emerald-100 transition-colors block">
                        <h4 class="font-bold text-emerald-900 text-base">✍️ Tạo bài viết mới</h4>
                        <p class="text-xs text-emerald-700 mt-1">Đăng bài viết mới kèm ảnh minh hoạ.</p>
                    </a>

                    @can('admin')
                        <a href="{{ route('admin.dashboard') }}" class="p-4 bg-amber-50 border border-amber-200 rounded-xl hover:bg-amber-100 transition-colors block">
                            <h4 class="font-bold text-amber-900 text-base">⚡ Quản trị Admin</h4>
                            <p class="text-xs text-amber-700 mt-1">Khu vực dành riêng cho Quản trị viên.</p>
                        </a>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
