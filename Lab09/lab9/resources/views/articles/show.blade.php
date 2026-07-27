<x-app-layout>
    <div class="py-8 bg-slate-50 min-h-screen relative">
        <div class="absolute top-0 left-0 w-full h-80 bg-slate-900 pointer-events-none"></div>

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 relative z-10">
            <div class="mb-8 flex items-center justify-between">
                <a href="{{ route('articles.index') }}" class="group flex items-center text-slate-300 hover:text-white transition-colors">
                    <div class="bg-white/10 p-2 rounded-full mr-3 group-hover:bg-white/20 backdrop-blur-sm transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    </div>
                    <span class="font-semibold tracking-wide">Trở Về</span>
                </a>
            </div>

            @if(session('success'))
                <div class="mb-8 bg-green-500 text-white p-4 rounded-xl shadow-lg flex items-center font-medium">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('success') }}
                </div>
            @endif

            <article class="bg-white shadow-2xl shadow-blue-900/5 sm:rounded-[2rem] overflow-hidden border border-slate-100">
                <!-- Cover Image (if exists) -->
                @if($article->image_path)
                    <div class="w-full h-80 md:h-[26rem] relative">
                        <div class="absolute inset-0 bg-slate-900/20 mix-blend-multiply z-10"></div>
                        <img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                        
                        <!-- Badges Overlay -->
                        <div class="absolute top-6 left-6 z-20 flex gap-2">
                            @if($article->tags)
                                <span class="bg-blue-600/90 backdrop-blur-md text-white text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-widest shadow-lg">
                                    {{ $article->tags }}
                                </span>
                            @endif
                            @can('admin')
                                <span class="bg-slate-900/90 backdrop-blur-md text-white text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-widest flex items-center shadow-lg border border-slate-700">
                                    <svg class="w-3 h-3 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Admin
                                </span>
                            @endcan
                        </div>
                    </div>
                @endif

                <div class="p-8 md:p-12">
                    <!-- Title without cover image -->
                    @if(!$article->image_path)
                        <div class="flex items-center gap-2 mb-6">
                            @if($article->tags)
                                <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-widest">
                                    {{ $article->tags }}
                                </span>
                            @endif
                            @can('admin')
                                <span class="bg-slate-900 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-widest">Admin</span>
                            @endcan
                        </div>
                    @endif

                    <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tight mb-8 leading-tight">
                        {{ $article->title }}
                    </h1>
                    
                    <!-- Author & Date Info -->
                    <div class="flex items-center gap-6 py-6 border-y border-slate-100 mb-10">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-slate-900 flex items-center justify-center text-white font-bold text-lg shadow-md">
                                {{ substr($article->user->name ?? 'A', 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm text-slate-500 font-medium">Viết bởi</p>
                                <p class="font-bold text-slate-900">{{ $article->user->name ?? 'Ẩn danh' }}</p>
                            </div>
                        </div>
                        <div class="h-10 w-px bg-slate-200"></div>
                        <div>
                            <p class="text-sm text-slate-500 font-medium">Ngày xuất bản</p>
                            <p class="font-bold text-slate-900 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                {{ $article->created_at->format('d M, Y') }}
                            </p>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="prose prose-lg prose-slate max-w-none text-slate-700 leading-loose">
                        <div class="whitespace-pre-line text-[1.1rem]">{!! nl2br(e($article->body)) !!}</div>
                    </div>
                </div>

                <!-- Footer / Actions -->
                <div class="px-8 md:px-12 py-6 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                    <div>
                        @can('update', $article)
                            <a href="{{ route('articles.edit', $article) }}" class="inline-flex items-center px-6 py-3 bg-slate-900 text-white rounded-xl font-bold tracking-wide hover:bg-blue-600 focus:ring-4 focus:ring-blue-100 transition-all duration-300 shadow-lg shadow-slate-900/20">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                Chỉnh sửa Bài Viết
                            </a>
                        @endcan
                    </div>
                    <div>
                        @cannot('update', $article)
                            @auth
                                <div class="flex items-center gap-2 px-4 py-2 bg-white rounded-lg border border-slate-200 text-slate-500 text-sm font-medium shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                    Chế độ chỉ xem
                                </div>
                            @endauth
                        @endcannot
                    </div>
                </div>
            </article>
        </div>
    </div>
</x-app-layout>