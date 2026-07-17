{{-- Kế thừa layout chính --}}
@extends('layouts.app')

{{-- Định nghĩa tiêu đề trang --}}
@section('title', 'Giới thiệu khóa học')

{{-- Định nghĩa nội dung trang --}}
@section('content')
    {{-- Sử dụng component card với tiêu đề được truyền vào --}}
    <x-card title="Giới thiệu khóa học Lập trình mã nguồn mở">
        {{-- Nội dung bên trong component --}}
        <section>
            <h2>Mục tiêu học phần</h2>
            <p>Sau khi hoàn thành bài lab này, sinh viên sẽ có khả năng xây dựng một ứng dụng web hoàn chỉnh bằng Laravel Framework, nắm vững các khái niệm cốt lõi như MVC, Routing, Controller, Model, View (Blade), Migration, Seeder, và Eloquent ORM.</p>
        </section>

        <section>
            <h2>Lịch trình 7 buổi lab</h2>
            <ul>
                <li><strong>Buổi 1:</strong> Giới thiệu Laravel, cài đặt và các khái niệm cơ bản.</li>
                <li><strong>Buổi 2-7:</strong> Thực hành các kỹ năng nâng cao và làm dự án.</li>
            </ul>
        </section>
    </x-card>
@endsection