@extends('layouts.app')
@section('content')
<h2>Thêm sản phẩm mới</h2>
<form action="/lab8/products" method="POST">
    @csrf
    <div><label>Tên SP:</label><input type="text" name="name" required></div>
    <div><label>Giá:</label><input type="number" name="price" required></div>
    <div>
        <label>Danh mục:</label>
        <select name="category_id">
            @foreach($categories as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div><label>Tồn kho:</label><input type="number" name="stock" value="0" required></div>
    <button type="submit">Lưu</button>
</form>
@endsection