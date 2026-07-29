@extends('layouts.layout')

@section('title', 'Chi tiết bài viết #' . $article->id)

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="p-6 bg-white shadow sm:rounded-lg">
            <h3 class="text-xl font-bold mb-2">{{ $article->title }}</h3>
            <div class="mb-4 text-gray-700">{{ $article->body }}</div>

            @if($article->image_path)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $article->image_path) }}" alt="Ảnh minh hoạ" class="max-w-full h-auto rounded">
                </div>
            @endif

            <div class="text-sm text-gray-500 mb-4">
                Tác giả: {{ $article->user->name ?? 'Vô danh' }} | Ngày tạo: {{ $article->created_at ? $article->created_at->format('d/m/Y H:i') : '' }}
            </div>

            <div style="margin-top:12px;">
                @can('update', $article)
                    <a href="{{ route('articles.edit', $article) }}" style="color:#2563eb; text-decoration:none; margin-right:8px;">Sửa</a>
                @endcan

                @can('delete', $article)
                    <form action="{{ route('articles.destroy', $article) }}" method="post" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Xóa bài viết này?')" style="color:#2563eb; background:none; border:none; cursor:pointer; padding:0;">Xóa</button>
                    </form>
                @endcan
            </div>

            @cannot('update', $article)
                <div class="mt-4 p-4 bg-blue-100 border border-blue-300 rounded">
                    <p class="text-blue-700">Bạn không phải tác giả.</p>
                </div>
            @endcannot
        </div>
    </div>
</div>
@endsection
