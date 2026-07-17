@extends('layouts.app')

@section('title', 'Tạo sinh viên mới')

@section('content')
    <h2>Thêm sinh viên mới</h2>
    
    <form method="POST" action="{{ url('/students') }}">
        @csrf
        <div style="margin-bottom: 10px;">
            <label>Họ tên:</label><br>
            <input type="text" name="name" value="{{ old('name') }}">
            @error('name') <span style="color:red">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 10px;">
            <label>Email:</label><br>
            <input type="email" name="email" value="{{ old('email') }}">
            @error('email') <span style="color:red">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 10px;">
            <label>Tuổi:</label><br>
            <input type="number" name="age" value="{{ old('age') }}">
            @error('age') <span style="color:red">{{ $message }}</span> @enderror
        </div>

        <div style="margin-bottom: 10px;">
            <label>Giới tính:</label><br>
            <input type="radio" name="gender" value="male" @checked(old('gender') === 'male')> Nam
            <input type="radio" name="gender" value="female" @checked(old('gender') === 'female')> Nữ
            @error('gender') <span style="color:red">{{ $message }}</span> @enderror
        </div>

        <button type="submit">Lưu</button>
    </form>
@endsection
