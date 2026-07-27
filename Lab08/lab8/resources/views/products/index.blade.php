@extends('layouts.app')
@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
    <h2>Danh sách sản phẩm</h2>
    <a href="/lab8/products/create" style="background: var(--primary); color: white; padding: 0.75rem 1.25rem; border-radius: 8px; text-decoration: none; font-weight: 600;">+ Thêm mới</a>
</div>
<table>
    <tr><th>Tên</th><th>Giá</th><th>Danh mục</th><th>Tồn kho</th><th style="width: 150px; text-align: center;">Thao tác</th></tr>
    @foreach($products as $p)
    <tr>
        <td style="font-weight: 500;">{{ $p->name }}</td>
        <td style="color: #059669; font-weight: 600;">{{ number_format($p->price) }} đ</td>
        <td><span style="background: #e2e8f0; padding: 0.25rem 0.5rem; border-radius: 6px; font-size: 0.85rem; font-weight: 500;">{{ $p->category->name }}</span></td>
        <td>{{ $p->stock }}</td>
        <td style="display: flex; gap: 0.5rem; justify-content: center;">
            <a href="/lab8/products/{{ $p->id }}/edit" style="background: #eab308; color: white; padding: 0.4rem 0.75rem; border-radius: 6px; text-decoration: none; font-size: 0.85rem; font-weight: 600;">Sửa</a>
            <form action="/lab8/products/{{ $p->id }}" method="POST" style="padding: 0; margin: 0; min-width: 0; background: none; border: none; max-width: none;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Bạn có chắc muốn xóa?')" style="background: #ef4444; padding: 0.4rem 0.75rem; border-radius: 6px; font-size: 0.85rem; margin: 0;">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
<div style="margin-top: 2rem;">
{{ $products->links() }}
</div>
@endsection