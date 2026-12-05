{{-- Tương thích Breeze; nên dùng <x-button variant="outline"> cho trang mới --}}
<x-button variant="outline" {{ $attributes->merge(['type' => 'button']) }}>{{ $slot }}</x-button>
