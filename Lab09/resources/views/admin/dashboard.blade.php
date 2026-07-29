@extends('layouts.layout')

@section('title', 'Khu vực Quản trị (Admin)')

@section('content')
<div style="background:white; padding:24px; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
    <h2 style="font-size:1.5rem; font-weight:bold; color:#111827; margin-top:0; margin-bottom:16px;">Khu vực Quản trị (Admin Dashboard)</h2>
    <p style="color:#374151;">Chào mừng <strong>{{ auth()->user()->name }}</strong>! Bạn đã truy cập thành công vào trang quản trị bảo vệ bởi Middleware CheckAdmin và Gate Admin.</p>

    <div style="margin-top:20px; background:#f9fafb; border:1px solid #e5e7eb; padding:16px; border-radius:6px; color:#374151;">
        <h3 style="margin-top:0; color:#111827; font-size:1.1rem; font-weight:600;">Thông tin kiểm thử:</h3>
        <ul style="margin-top:8px; margin-bottom:0; padding-left:20px; line-height:1.6;">
            <li>Tài khoản: <strong>{{ auth()->user()->email }}</strong></li>
            <li>Quyền Admin (is_admin): <strong>TRUE (1)</strong></li>
            <li>Middleware bảo vệ: <code>['auth', 'admin']</code> (Bài 3)</li>
            <li>Gate kiểm tra: <code>Gate::define('admin')</code> (Bài 9)</li>
        </ul>
    </div>

    <div style="margin-top:20px;">
        <a href="{{ route('articles.index') }}" style="color:#2563eb; font-weight:600; text-decoration:none;">← Quay lại Quản lý bài viết</a>
    </div>
</div>
@endsection
