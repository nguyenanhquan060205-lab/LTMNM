{{--
    Component này tạo một box card với tiêu đề và nội dung.
    - $title: Biến cho tiêu đề của card.
    - $slot: Vị trí để chèn nội dung từ bên ngoài vào.
--}}
<div class="card" style="margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px;">
    <div class="card-header" style="background: #f5f5f5; padding: 10px; font-weight: bold;">
        {{ $title }}
    </div>
    <div class="card-body" style="padding: 15px;">
        {{ $slot }}
    </div>
</div>