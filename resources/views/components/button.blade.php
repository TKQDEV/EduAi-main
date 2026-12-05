{{--
    Nút bấm dùng chung.
    <x-button>Lưu</x-button>
    <x-button variant="outline" size="sm" icon="plus" href="/courses">Thêm</x-button>
    <x-button variant="danger" :loading="true">Đang xoá</x-button>
    Nút submit trong form tự hiện vòng xoay khi gửi form (xem resources/js/app.js).
--}}
@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'submit',
    'icon' => null,
    'iconRight' => null,
    'loading' => false,
    'block' => false,
])

@php
    $variants = [
        'primary' => 'bg-brand-gradient text-white shadow-sm hover:shadow-card-hover hover:brightness-110',
        'secondary' => 'bg-primary-50 text-primary-700 hover:bg-primary-100 dark:bg-primary-500/15 dark:text-primary-300 dark:hover:bg-primary-500/25',
        'outline' => 'border border-line bg-white text-ink hover:border-primary-300 hover:text-primary-700 dark:border-line-dark dark:bg-transparent dark:text-slate-200 dark:hover:border-primary-400 dark:hover:text-primary-300',
        'danger' => 'bg-danger text-white hover:bg-rose-600',
        'success' => 'bg-success text-white hover:bg-emerald-600',
        'ghost' => 'text-ink-muted hover:bg-slate-100 hover:text-ink dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-white',
        'white' => 'bg-white text-primary-700 shadow-sm hover:bg-primary-50',
    ];

    $sizes = [
        'sm' => 'gap-1.5 px-3 py-1.5 text-sm',
        'md' => 'gap-2 px-5 py-2.5 text-sm',
        'lg' => 'gap-2 px-6 py-3.5 text-base',
    ];

    $iconSize = $size === 'lg' ? 'h-5 w-5' : 'h-4 w-4';

    $classes = 'group inline-flex items-center justify-center rounded-xl font-semibold transition duration-200 '
        .'focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2 '
        .'disabled:pointer-events-none disabled:opacity-60 [&.is-loading]:pointer-events-none [&.is-loading]:opacity-80 '
        .($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md'])
        .($block ? ' w-full' : '')
        .($loading ? ' is-loading' : '');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon) <x-icon :name="$icon" :class="$iconSize" /> @endif
        {{ $slot }}
        @if ($iconRight) <x-icon :name="$iconRight" :class="$iconSize" /> @endif
    </a>
@else
    <button type="{{ $type }}" @if ($loading) disabled @endif
            {{ $attributes->merge(['class' => $classes]) }}>
        {{-- Vòng xoay hiện khi nút có class is-loading --}}
        <svg class="{{ $iconSize }} hidden animate-spin group-[.is-loading]:inline-block" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4z"></path>
        </svg>
        @if ($icon) <x-icon :name="$icon" :class="$iconSize.' group-[.is-loading]:hidden'" /> @endif
        {{ $slot }}
        @if ($iconRight) <x-icon :name="$iconRight" :class="$iconSize" /> @endif
    </button>
@endif
