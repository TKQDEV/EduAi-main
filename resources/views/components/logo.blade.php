{{-- Logo EduVerse. <x-logo /> hoặc <x-logo :text="false" /> (chỉ biểu tượng), light: chữ trắng trên nền tối --}}
@props(['text' => true, 'light' => false])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <svg viewBox="0 0 40 40" class="h-9 w-9 shrink-0" aria-hidden="true">
        <defs>
            <linearGradient id="logo-grad" x1="0" x2="1" y1="0" y2="1">
                <stop offset="0" stop-color="#4F46E5" />
                <stop offset="1" stop-color="#7C3AED" />
            </linearGradient>
        </defs>
        <rect width="40" height="40" rx="12" fill="url(#logo-grad)" />
        <path d="M11 15.5 20 11l9 4.5-9 4.5-9-4.5Z" fill="#fff" />
        <path d="M14.5 18v5.2c0 1.6 2.5 3.3 5.5 3.3s5.5-1.7 5.5-3.3V18L20 20.8 14.5 18Z" fill="#fff" fill-opacity=".75" />
        <circle cx="29" cy="25" r="2" fill="#F59E0B" />
    </svg>
    @if ($text)
        <span class="text-xl font-bold tracking-tight {{ $light ? 'text-white' : 'text-ink dark:text-white' }}">Edu<span class="{{ $light ? 'text-primary-200' : 'text-gradient' }}">Verse</span></span>
    @endif
</span>
