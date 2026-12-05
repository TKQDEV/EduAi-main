{{-- Tương thích Breeze; nên dùng <x-button variant="danger"> cho trang mới --}}
<x-button variant="danger" {{ $attributes->merge(['type' => 'submit']) }}>{{ $slot }}</x-button>
