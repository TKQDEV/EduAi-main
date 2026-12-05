{{--
    Ảnh đại diện; không có ảnh thì hiện chữ viết tắt trên nền gradient.
    <x-avatar :src="$user->avatar_url" :name="$user->name" size="md" />
--}}
@props(['src' => null, 'name' => '', 'size' => 'md'])

@php
    $sizes = [
        'xs' => 'h-6 w-6 text-[10px]',
        'sm' => 'h-8 w-8 text-xs',
        'md' => 'h-10 w-10 text-sm',
        'lg' => 'h-14 w-14 text-lg',
        'xl' => 'h-24 w-24 text-2xl',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

@if ($src)
    <img src="{{ $src }}" alt="{{ $name }}" loading="lazy"
         {{ $attributes->merge(['class' => "{$sizeClass} shrink-0 rounded-full object-cover ring-2 ring-white dark:ring-slate-800"]) }}>
@else
    <span role="img" aria-label="{{ $name }}"
          {{ $attributes->merge(['class' => "{$sizeClass} inline-flex shrink-0 items-center justify-center rounded-full bg-brand-gradient font-semibold text-white ring-2 ring-white dark:ring-slate-800"]) }}>
        {{ initials($name) }}
    </span>
@endif
