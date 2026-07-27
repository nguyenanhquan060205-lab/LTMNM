@extends('layouts.app')
@section('content')
<h2>Sửa sản phẩm</h2>
<form action="/lab8/products/{{ $product->id }}" method="POST">
    @csrf
    @method('PUT')
    <div><label>Tên SP:</label><input type="text" name="name" value="{{ $product->name }}" required></div>
    <div><label>Giá:</label><input type="number" name="price" value="{{ $product->price }}" required></div>
    <div>
        <label>Danh mục:</label>
        <select name="category_id">
            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ $c->id == $product->category_id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div><label>Tồn kho:</label><input type="number" name="stock" value="{{ $product->stock }}" required></div>
    <button type="submit">Cập nhật</button>
</form>
@endsection