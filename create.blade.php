@extends('layouts.app')

@section('title', 'Tạo sinh viên mới')

@section('content')
    <h1>Tạo sinh viên mới</h1>

    {{-- Form để gửi dữ liệu, action trỏ đến route 'students.store' --}}
    <form action="{{ route('students.store') }}" method="POST">
        @csrf {{-- Token bảo vệ chống tấn công CSRF --}}

        <div class="form-group">
            <label for="name">Họ tên:</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}">
            @error('name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}">
            @error('email')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="age">Tuổi:</label>
            <input type="number" id="age" name="age" class="form-control" value="{{ old('age') }}">
            @error('age')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="gender">Giới tính:</label>
            <select id="gender" name="gender" class="form-control">
                <option value="">-- Chọn giới tính --</option>
                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Nam</option>
                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Nữ</option>
            </select>
            @error('gender')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        {{-- Thêm trường class_name cho Bài 9 --}}
        <div class="form-group">
            <label for="class_name">Lớp:</label>
            <input type="text" id="class_name" name="class_name" class="form-control" value="{{ old('class_name') }}">
            @error('class_name')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Lưu</button>
    </form>
@endsection