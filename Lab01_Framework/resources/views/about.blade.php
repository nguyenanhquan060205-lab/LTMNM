@extends('layouts.app')

@section('title', 'Giới thiệu khóa học')

@section('content')
    <h2>Mục tiêu học phần</h2>
    <p>Khóa học này cung cấp kiến thức nền tảng và chuyên sâu về phát triển ứng dụng web sử dụng Laravel Framework.</p>
    
    <h2>Chuẩn đầu ra mong đợi</h2>
    <ul>
        <li>Hiểu và áp dụng kiến trúc MVC.</li>
        <li>Sử dụng thành thạo Routing, Controller, Blade, Eloquent ORM.</li>
        <li>Thực hiện Validate dữ liệu và xử lý Form.</li>
        <li>Bảo mật cơ bản (CSRF, Authentication).</li>
    </ul>

    <h2>Lịch trình 7 buổi Lab</h2>
    <ol>
        <li>Lab 1: Giới thiệu Laravel & Cấu trúc dự án</li>
        <li>Lab 2: Routing, Controller và Blade View</li>
        <li>Lab 3: Database, Migration, Factory, Seeder & Eloquent ORM</li>
        <li>Lab 4: Form & Validation</li>
        <li>Lab 5: Authentication & Authorization</li>
        <li>Lab 6: Middleware & RESTful API cơ bản</li>
        <li>Lab 7: Ôn tập và kiểm tra cuối kỳ</li>
    </ol>
@endsection
