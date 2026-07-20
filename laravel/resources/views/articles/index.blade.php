{{-- 
  BÀI 3, 7, 8, 9: TRANG DANH SÁCH BÀI VIẾT (Index View)
  - [Bài 03] Kế thừa Master Layout (app.blade.php) & @push('scripts')
  - [Bài 07] Form xoá an toàn kết hợp confirm() JS và Method Spoofing @method('DELETE')
  - [Bài 08] Sử dụng Anonymous Component <x-button variant="danger">
  - [Bài 09] Tối ưu sử dụng Named Routes route(...) thay vì hardcode URL
--}}
@extends('layouts.app')

@section('title', 'Danh sách bài viết')

@section('content')
    <h2>Danh sách bài viết</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Tiêu đề</th><th>Hành động</th></tr>
        </thead>
        <tbody>
            {{-- Vòng lặp @forelse hiển thị danh sách bài viết từ Controller --}}
            @forelse($articles as $a)
                <tr>
                    <td>{{ $a['id'] }}</td>
                    <td>{{ $a['title'] }}</td>
                    <td>
                        {{-- [Bài 09] Sử dụng Named Routes route() thay vì hardcode --}}
                        <a href="{{ route('articles.show', $a['id']) }}" style="color: #2563eb; text-decoration: none;">Xem</a> |
                        <a href="{{ route('articles.edit', $a['id']) }}" style="color: #2563eb; text-decoration: none;">Sửa</a> |
                        
                        {{-- [Bài 07 & 08] Form xóa an toàn sử dụng @csrf, @method('DELETE'), confirm() JS và <x-button variant="danger"> --}}
                        <form action="{{ route('articles.destroy', $a['id']) }}" method="post" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <x-button variant="danger" type="submit" onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết #{{ $a['id'] }} này không?')">
                                Xoá
                            </x-button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3">Chưa có bài viết.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- @push('scripts'): Đẩy đoạn mã JS vào vùng @stack('scripts') của Master Layout --}}
    @push('scripts')
    <script>
        console.log('Articles index loaded');
    </script>
    @endpush
@endsection