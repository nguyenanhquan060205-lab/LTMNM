<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-4">
            <a href="{{ route('articles.index') }}" class="group flex items-center justify-center w-10 h-10 bg-white rounded-full shadow-sm hover:shadow-md transition-all border border-slate-200">
                <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <h2 class="font-extrabold text-3xl text-slate-900 tracking-tight">
                {{ isset($article) ? 'Cập Nhật Tác Phẩm' : 'Sáng Tác Mới' }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen relative overflow-hidden">
        <!-- Abstract Shapes -->
        <div class="absolute top-20 right-0 w-72 h-72 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-10 pointer-events-none"></div>
        <div class="absolute -bottom-10 left-10 w-96 h-96 bg-slate-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 pointer-events-none"></div>

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white/80 backdrop-blur-2xl shadow-2xl shadow-blue-900/5 sm:rounded-[2rem] overflow-hidden border border-white">
                <div class="p-8 sm:p-12">
                    <form action="{{ isset($article) ? route('articles.update', $article) : route('articles.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if(isset($article)) @method('PUT') @endif
                        
                        <div class="space-y-8">
                            <!-- Title Input -->
                            <div class="relative group">
                                <label class="block text-sm font-bold text-slate-900 mb-2 uppercase tracking-widest">Tiêu đề bài viết <span class="text-blue-600">*</span></label>
                                <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" 
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 text-xl font-bold py-4 px-5" 
                                    placeholder="Một tiêu đề thật ấn tượng...">
                                @error('title') 
                                    <div class="absolute -bottom-7 left-0 flex items-center text-red-500 text-sm font-semibold animate-pulse">
                                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                        {{ $message }}
                                    </div> 
                                @enderror
                            </div>

                            <!-- Body Input -->
                            <div class="relative group mt-10">
                                <label class="block text-sm font-bold text-slate-900 mb-2 uppercase tracking-widest">Nội dung <span class="text-blue-600">*</span></label>
                                <textarea name="body" rows="12" 
                                    class="block w-full rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 text-lg leading-relaxed py-4 px-5 resize-y" 
                                    placeholder="Nội dung truyền cảm hứng của bạn bắt đầu từ đây...">{{ old('body', $article->body ?? '') }}</textarea>
                                @error('body') 
                                    <div class="absolute -bottom-7 left-0 flex items-center text-red-500 text-sm font-semibold animate-pulse">
                                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                        {{ $message }}
                                    </div> 
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-6">
                                <!-- Tags Input -->
                                <div class="relative">
                                    <label class="block text-sm font-bold text-slate-900 mb-2 uppercase tracking-widest">Nhãn (Tags)</label>
                                    <div class="relative flex items-center">
                                        <div class="absolute left-4 text-slate-400 font-bold">#</div>
                                        <input type="text" name="tags" value="{{ old('tags', $article->tags ?? '') }}" 
                                            class="block w-full pl-9 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 py-3 font-medium" 
                                            placeholder="congnghe, doisong...">
                                    </div>
                                    @error('tags') <p class="text-red-500 text-sm mt-2 font-semibold">{{ $message }}</p> @enderror
                                </div>

                                <!-- Image Upload -->
                                <div>
                                    <label class="block text-sm font-bold text-slate-900 mb-2 uppercase tracking-widest">Ảnh Cover</label>
                                    <div class="flex items-center gap-4 bg-slate-50/50 border border-slate-200 p-3 rounded-xl hover:bg-white transition-colors duration-300">
                                        @if(isset($article) && $article->image_path)
                                            <div class="shrink-0 group relative overflow-hidden rounded-lg">
                                                <img src="{{ asset('storage/' . $article->image_path) }}" class="h-14 w-20 object-cover">
                                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                </div>
                                            </div>
                                        @else
                                            <div class="shrink-0 h-14 w-20 bg-slate-200 rounded-lg flex items-center justify-center border-2 border-dashed border-slate-300">
                                                <svg class="w-6 h-6 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                        @endif
                                        <div class="flex-1 w-full">
                                            <input type="file" name="image" accept=".jpg,.jpeg,.png"
                                                class="block w-full text-sm text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white hover:file:bg-blue-600 transition-all cursor-pointer">
                                        </div>
                                    </div>
                                    @error('image') <p class="text-red-500 text-sm mt-2 font-semibold">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-12 pt-8 border-t border-slate-100 flex items-center justify-between">
                            <a href="{{ route('articles.index') }}" class="text-slate-400 hover:text-slate-800 font-bold tracking-wide transition-colors flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                                Quay lại
                            </a>
                            <button type="submit" class="group inline-flex items-center px-8 py-3.5 bg-blue-600 text-white rounded-full font-black uppercase tracking-widest hover:bg-slate-900 focus:outline-none focus:ring-4 focus:ring-slate-200 transition-all duration-300 shadow-xl shadow-blue-600/30 hover:shadow-slate-900/30 transform hover:-translate-y-1">
                                {{ isset($article) ? 'Cập nhật nội dung' : 'Xuất bản bài viết' }}
                                <svg class="w-5 h-5 ml-3 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>