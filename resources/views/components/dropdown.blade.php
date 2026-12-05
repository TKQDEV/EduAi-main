{{--
    Menu thả xuống.
    <x-dropdown align="right" width="56">
        <x-slot:trigger><button>...</button></x-slot:trigger>
        <x-slot:content><x-dropdown-link href="...">...</x-dropdown-link></x-slot:content>
    </x-dropdown>
--}}
@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1.5 bg-white dark:bg-surface-dark-card'])

@php
    $alignmentClasses = match ($align) {
        'left' => 'ltr:origin-top-left rtl:origin-top-right start-0',
        'top' => 'origin-top',
        default => 'ltr:origin-top-right rtl:origin-top-left end-0',
    };

    $width = match ((string) $width) {
        '48' => 'w-48',
        '56' => 'w-56',
        '64' => 'w-64',
        '72' => 'w-72',
        default => $width,
    };
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false" @keydown.escape="open = false">
    <div @click="open = ! open">
        {{ $trigger }}
    </div>

    <div x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="absolute z-50 mt-2 {{ $width }} rounded-2xl shadow-xl {{ $alignmentClasses }}"
         @click="open = false">
        <div class="overflow-hidden rounded-2xl ring-1 ring-line dark:ring-line-dark {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
