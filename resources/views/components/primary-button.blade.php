{{-- Tương thích Breeze; nên dùng <x-button> cho trang mới --}}
<x-button {{ $attributes->merge(['type' => 'submit']) }}>{{ $slot }}</x-button>
