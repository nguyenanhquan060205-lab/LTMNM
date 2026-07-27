<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center relative z-10">
            <h2 class="font-extrabold text-3xl text-slate-900 tracking-tight flex items-center gap-3">
                <span class="bg-gradient-to-r from-blue-600 to-blue-400 text-transparent bg-clip-text">Quản Lý</span> Bài Viết
            </h2>
            @auth
                <a href="{{ route('articles.create') }}" class="group relative inline-flex items-center px-6 py-3 overflow-hidden text-white bg-blue-600 rounded-full shadow-lg hover:shadow-blue-500/50 transition-all duration-300 transform hover:-translate-y-1">
                    <span class="absolute inset-0 w-full h-full -mt-1 rounded-full opacity-30 bg-gradient-to-b from-transparent via-transparent to-black"></span>
                    <span class="relative font-bold text-sm uppercase tracking-wider flex items-center gap-2">
                        <svg class="w-5 h-5 transition-transform group-hover:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Viết Bài Mới
                    </span>
                </a>
            @endauth
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen relative overflow-hidden">
        <!-- Background Decoration -->
        <div class="absolute top-0 left-0 w-full h-96 bg-gradient-to-b from-blue-100/50 to-transparent pointer-events-none"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 pointer-events-none animate-pulse"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 relative z-10">
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.500ms class="mb-8 backdrop-blur-md bg-white/80 border border-green-200 shadow-sm rounded-2xl p-5 flex justify-between items-center relative overflow-hidden">
                    <div class="absolute left-0 top-0 h-full w-1.5 bg-green-500"></div>
                    <div class="flex items-center gap-4">
                        <div class="flex-shrink-0 w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <p class="font-semibold text-slate-800 text-lg">{{ session('success') }}</p>
                    </div>
                    <button @click="show = false" class="text-slate-400 hover:text-slate-700 transition-colors bg-slate-100 hover:bg-slate-200 p-2 rounded-full">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            @endif
            
            <div class="bg-white/90 backdrop-blur-xl overflow-hidden shadow-2xl shadow-slate-200/50 sm:rounded-3xl border border-slate-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-900 text-white">
                                <th class="px-8 py-5 text-sm font-bold uppercase tracking-widest border-b border-slate-800">
                                    Thông tin Bài Viết
                                </th>
                                <th class="px-8 py-5 text-sm font-bold uppercase tracking-widest border-b border-slate-800 w-1/4">
                                    Tác giả
                                </th>
                                <th class="px-8 py-5 text-center text-sm font-bold uppercase tracking-widest border-b border-slate-800 w-1/4">
                                    Hành động
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($articles as $article)
                            <tr class="group hover:bg-blue-50/50 transition-all duration-300 ease-out">
                                <td class="px-8 py-6">
                                    <div class="flex items-center">
                                        @if($article->image_path)
                                            <div class="flex-shrink-0 h-16 w-16 mr-4 overflow-hidden rounded-xl border border-slate-200 shadow-sm group-hover:shadow-md transition-shadow">
                                                <img src="{{ asset('storage/' . $article->image_path) }}" class="h-full w-full object-cover">
                                            </div>
                                        @else
                                            <div class="flex-shrink-0 h-16 w-16 mr-4 rounded-xl bg-slate-100 flex items-center justify-center border border-slate-200 group-hover:bg-blue-100 transition-colors">
                                                <svg class="w-8 h-8 text-slate-300 group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                        @endif
                                        <div>
                                            <h3 class="text-slate-900 font-extrabold text-xl group-hover:text-blue-600 transition-colors line-clamp-1">
                                                {{ $article->title }}
                                            </h3>
                                            <div class="flex items-center gap-3 mt-1.5">
                                                <span class="inline-flex items-center gap-1 text-sm text-slate-500 bg-slate-100 px-2.5 py-0.5 rounded-full font-medium">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                    {{ $article->created_at->diffForHumans() }}
                                                </span>
                                                @if($article->tags)
                                                    <span class="inline-flex items-center gap-1 text-sm text-blue-600 bg-blue-50 px-2.5 py-0.5 rounded-full font-bold">
                                                        #{{ $article->tags }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white font-bold shadow-inner">
                                            {{ substr($article->user->name ?? 'A', 0, 1) }}
                                        </div>
                                        <span class="font-bold text-slate-700 group-hover:text-slate-900">{{ $article->user->name ?? 'Ẩn danh' }}</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-center">
                                    <div class="flex items-center justify-center gap-2 opacity-80 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('articles.show', $article) }}" class="p-2.5 text-blue-600 bg-blue-50 hover:bg-blue-600 hover:text-white rounded-xl transition-all duration-200 tooltip" title="Xem chi tiết">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                        </a>
                                        @can('update', $article)
                                            <a href="{{ route('articles.edit', $article) }}" class="p-2.5 text-slate-600 bg-slate-100 hover:bg-slate-800 hover:text-white rounded-xl transition-all duration-200" title="Chỉnh sửa">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            </a>
                                        @endcan
                                        @can('delete', $article)
                                            <form action="{{ route('articles.destroy', $article) }}" method="POST" class="inline" onsubmit="return confirm('Hành động này không thể hoàn tác. Xác nhận xóa?');">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2.5 text-red-500 bg-red-50 hover:bg-red-600 hover:text-white rounded-xl transition-all duration-200" title="Xóa">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center text-slate-400">
                                        <svg class="w-20 h-20 mb-4 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        <p class="text-xl font-medium text-slate-500">Kho lưu trữ trống</p>
                                        <p class="mt-2 text-sm">Chưa có bài viết nào được đăng tải.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-8 py-5 bg-white border-t border-slate-100">
                    {{ $articles->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>