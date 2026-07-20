{{-- 
  BÀI 4 & BÀI 5: BLADE COMPONENT INPUT HỖ TRỢ FORM & VALIDATION
  - @props: Khai báo name, label, type, value mặc định.
  - old($name, $value): Giữ lại giá trị người dùng đã nhập nếu form bị lỗi validation (Bài 5).
  - @error($name): Hiển thị thông báo lỗi tương ứng với trường dữ liệu này (Bài 5).
--}}
@props(['name', 'label' => null, 'type' => 'text', 'value' => ''])

<label style="display:block;margin:8px 0 4px">{{ $label ?? ucfirst($name) }}</label>
<input type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}"
       style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px">

@error($name)
    <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
@enderror