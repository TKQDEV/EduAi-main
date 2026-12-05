{{--
    Nhãn nhận diện tính năng AI: biểu tượng lấp lánh + chữ "AI" trên nền gradient tím → hồng.
    <x-ai-badge />  ·  <x-ai-badge size="md">Trợ lý AI</x-ai-badge>
--}}
@props(['size' => 'sm'])

@php
    $sizeClass = match ($size) {
        'xs' => 'gap-0.5 px-1.5 py-0.5 text-[10px]',
        'md' => 'gap-1.5 px-3 py-1 text-sm',
        default => 'gap-1 px-2 py-0.5 text-[11px]',
    };
    $iconClass = $size === 'md' ? 'h-4 w-4' : 'h-3 w-3';
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center whitespace-nowrap rounded-full bg-ai-gradient font-bold text-white shadow-sm {$sizeClass}"]) }}>
    <x-icon name="sparkles" class="{{ $iconClass }}" />
    {{ $slot->isEmpty() ? 'AI' : $slot }}
</span>
