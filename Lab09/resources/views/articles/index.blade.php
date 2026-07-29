@extends('layouts.layout')

@section('title', 'Danh sách bài viết')

@section('content')
<div>
    <h2 style="font-size:1.5rem; font-weight:bold; margin-top:0; margin-bottom:20px;">Danh sách bài viết</h2>

    @if($articles->isEmpty())
        <p style="color:#6b7280; font-style:italic;">Chưa có bài viết nào.</p>
    @else
        <table style="width:100%; border-collapse:collapse; border:1px solid #e5e7eb;">
            <thead>
                <tr style="background:#f9fafb; border-bottom:1px solid #e5e7eb;">
                    <th style="padding:10px 12px; border:1px solid #e5e7eb; text-align:left; width:60px;">ID</th>
                    <th style="padding:10px 12px; border:1px solid #e5e7eb; text-align:left;">Tiêu đề</th>
                    <th style="padding:10px 12px; border:1px solid #e5e7eb; text-align:left;">Hình ảnh</th>
                    <th style="padding:10px 12px; border:1px solid #e5e7eb; text-align:left; width:160px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($articles as $article)
                    <tr>
                        <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $article->id }}</td>
                        <td style="padding:10px 12px; border:1px solid #e5e7eb;">{{ $article->title }}</td>
                        <td style="padding:10px 12px; border:1px solid #e5e7eb;">
                            @if($article->image_path)
                                <img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->title }}" style="max-width:140px; max-height:100px;">
                            @endif
                        </td>
                        <td style="padding:10px 12px; border:1px solid #e5e7eb;">
                            <a href="{{ route('articles.show', $article) }}" style="color:#2563eb; text-decoration:underline;">Xem</a> |
                            @can('update', $article)
                                <a href="{{ route('articles.edit', $article) }}" style="color:#2563eb; text-decoration:underline;">Sửa</a> |
                            @endcan
                            @can('delete', $article)
                                <form action="{{ route('articles.destroy', $article) }}" method="post" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Xóa bài viết này?')" style="color:#2563eb; text-decoration:underline; background:none; border:none; padding:0; cursor:pointer; font-family:inherit;">Xoá</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
