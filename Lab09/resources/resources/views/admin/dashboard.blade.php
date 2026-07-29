@extends('layouts.layout')

@section('title', 'Khu vực Quản trị (Admin)')

@section('content')
<div class="card">
    <h1 style="color: #dc2626; margin-top: 0;">Khu vực Quản trị Hệ thống (Admin Dashboard)</h1>
    <p>Chào mừng <strong>{{ auth()->user()->name }}</strong>! Bạn đã truy cập thành công vào trang quản trị bảo vệ bởi Middleware <code>admin</code> (CheckAdmin) và Gate <code>@can('admin')</code>.</p>

    <div style="margin-top: 20px; background: #fffbebfb; border: 1px solid #fef3c7; padding: 16px; border-radius: 6px;">
        <h3 style="margin-top: 0; color: #b45309;">Thông tin kiểm thử phân quyền:</h3>
        <ul>
            <li>Tài khoản hiện tại: {{ auth()->user()->email }}</li>
            <li>Quyền Admin (is_admin): <span style="color: green; font-weight: bold;">TRUE</span></li>
            <li>Middleware bảo vệ: <code>['auth', 'admin']</code> (Bài 3)</li>
            <li>Gate kiểm tra: <code>Gate::define('admin')</code> (Bài 9)</li>
        </ul>
    </div>

    <div style="margin-top: 20px;">
        <a href="{{ route('articles.index') }}" class="btn btn-primary">Quản lý bài viết</a>
    </div>
</div>
@endsection
