@extends('layouts.app')
@section('content')
<h2>Bài tập 08: Bài tập nâng cao</h2>

<h3>1. Sản phẩm có giá > 100000</h3>
<ul>
    @foreach($expensiveProducts as $p)
        <li>{{ $p->name }} - {{ number_format($p->price) }} đ</li>
    @endforeach
</ul>

<h3>2. Số sản phẩm mỗi danh mục</h3>
<ul>
    @foreach($categoriesWithCount as $c)
        <li>{{ $c->name }}: {{ $c->products_count }} sản phẩm</li>
    @endforeach
</ul>

<h3>3. Danh sách sinh viên kèm số lượng môn học</h3>
<ul>
    @foreach($studentsWithCourseCount as $s)
        <li>{{ $s->name }}: {{ $s->courses_count }} môn học</li>
    @endforeach
</ul>
@endsection