{{-- 
  BÀI 08: ANONYMOUS COMPONENT BUTTON (<x-button>)
  - @props: Nhận thuộc tính variant ('primary' | 'danger' | 'secondary') và type ('submit' | 'button').
  - $attributes->merge(): Cho phép truyền thêm attribute tuỳ ý (VD: onclick, class, id, ...).
--}}
@props(['variant' => 'primary', 'type' => 'submit'])

@php
    $styles = [
        'primary'   => 'background-color: #2563eb; color: #ffffff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 500; display: inline-block;',
        'danger'    => 'background-color: #dc2626; color: #ffffff; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-weight: 500; display: inline-block;',
        'secondary' => 'background-color: #4b5563; color: #ffffff; border: none; padding: 8px 16px; border-radius: 6px; cursor: pointer; font-weight: 500; display: inline-block;',
    ];
    $baseStyle = $styles[$variant] ?? $styles['primary'];
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['style' => $baseStyle]) }}>
    {{ $slot }}
</button>
