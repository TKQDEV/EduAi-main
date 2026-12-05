{{--
    Thẻ thống kê cho dashboard, có % tăng/giảm so với kỳ trước.
    <x-stat-card label="Doanh thu" :value="vnd(125000000)" icon="currency" color="indigo" :change="12.5" />
--}}
@props([
    'label',
    'value',
    'icon' => 'chart-bar',
    'color' => 'indigo',
    'change' => null,
    'hint' => 'so với tháng trước',
])

@php
    $iconBg = [
        'indigo' => 'bg-primary-50 text-primary-600 dark:bg-primary-500/15 dark:text-primary-300',
        'violet' => 'bg-violet-50 text-violet-600 dark:bg-violet-500/15 dark:text-violet-300',
        'amber' => 'bg-amber-50 text-amber-600 dark:bg-amber-500/15 dark:text-amber-300',
        'emerald' => 'bg-emerald-50 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-300',
        'rose' => 'bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-300',
        'sky' => 'bg-sky-50 text-sky-600 dark:bg-sky-500/15 dark:text-sky-300',
    ][$color] ?? '';
    $up = ! is_null($change) && $change >= 0;
@endphp

<div {{ $attributes->merge(['class' => 'card p-5 transition duration-200 hover:shadow-card-hover']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-sm font-medium text-muted">{{ $label }}</p>
            <p class="mt-2 truncate text-2xl font-bold tracking-tight">{{ $value }}</p>
        </div>
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $iconBg }}">
            <x-icon :name="$icon" class="h-6 w-6" />
        </div>
    </div>

    @if (! is_null($change))
        <div class="mt-4 flex items-center gap-2 text-sm">
            <span class="inline-flex items-center gap-1 rounded-md px-1.5 py-0.5 font-semibold
                         {{ $up ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' : 'bg-rose-50 text-rose-700 dark:bg-rose-500/15 dark:text-rose-300' }}">
                <x-icon :name="$up ? 'arrow-trending-up' : 'arrow-trending-down'" class="h-4 w-4" />
                {{ $up ? '+' : '' }}{{ number_format($change, 1, ',', '.') }}%
            </span>
            <span class="text-muted">{{ $hint }}</span>
        </div>
    @endif
</div>
