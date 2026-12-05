{{--
    Trạng thái rỗng có minh hoạ + nút hành động.
    <x-empty-state title="Bạn chưa có khoá học nào" description="Hãy khám phá hàng trăm khoá học chất lượng."
                   action="Khám phá ngay" :href="url('/courses')" icon="book-open" />
--}}
@props([
    'title' => 'Chưa có dữ liệu',
    'description' => null,
    'action' => null,
    'href' => null,
    'icon' => 'inbox',
    'compact' => false,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center '.($compact ? 'py-8' : 'py-16')]) }}>
    {{-- Minh hoạ: các vòng tròn đồng tâm + icon --}}
    <div class="relative mb-6 {{ $compact ? 'h-24 w-24' : 'h-36 w-36' }}">
        <svg viewBox="0 0 160 160" class="absolute inset-0 h-full w-full" aria-hidden="true">
            <defs>
                <linearGradient id="es-grad" x1="0" x2="1" y1="0" y2="1">
                    <stop offset="0" stop-color="#4F46E5" stop-opacity=".18" />
                    <stop offset="1" stop-color="#7C3AED" stop-opacity=".06" />
                </linearGradient>
            </defs>
            <circle cx="80" cy="80" r="78" fill="url(#es-grad)" />
            <circle cx="80" cy="80" r="56" fill="none" stroke="#4F46E5" stroke-opacity=".15" stroke-dasharray="4 6" />
            <circle cx="132" cy="36" r="6" fill="#F59E0B" fill-opacity=".7" />
            <circle cx="26" cy="118" r="4" fill="#10B981" fill-opacity=".7" />
            <circle cx="138" cy="120" r="3" fill="#F43F5E" fill-opacity=".6" />
        </svg>
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="flex items-center justify-center rounded-2xl bg-white shadow-card-hover dark:bg-slate-800 {{ $compact ? 'h-12 w-12' : 'h-16 w-16' }}">
                <x-icon :name="$icon" class="{{ $compact ? 'h-6 w-6' : 'h-8 w-8' }} text-primary-600 dark:text-primary-400" />
            </div>
        </div>
    </div>

    <h3 class="text-lg font-semibold">{{ $title }}</h3>
    @if ($description)
        <p class="mt-2 max-w-md text-sm text-muted">{{ $description }}</p>
    @endif

    @if ($action && $href)
        <x-button :href="$href" class="mt-6" icon-right="arrow-right">{{ $action }}</x-button>
    @endif

    {{ $slot }}
</div>
