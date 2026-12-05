{{--
    Thanh tiến độ.
    <x-progress-bar :value="65" />
    <x-progress-bar :value="100" label="Tiến độ" size="sm" />
--}}
@props(['value' => 0, 'label' => null, 'size' => 'md', 'showValue' => true])

@php
    $value = max(0, min(100, (int) round($value)));
    $height = ['xs' => 'h-1', 'sm' => 'h-1.5', 'md' => 'h-2', 'lg' => 'h-3'][$size] ?? 'h-2';
    $barColor = $value >= 100 ? 'bg-success' : 'bg-brand-gradient';
@endphp

<div {{ $attributes }}>
    @if ($label || $showValue)
        <div class="mb-1.5 flex items-center justify-between text-xs">
            <span class="font-medium text-muted">{{ $label }}</span>
            @if ($showValue)
                <span class="font-semibold {{ $value >= 100 ? 'text-success' : 'text-primary-600 dark:text-primary-400' }}">{{ $value }}%</span>
            @endif
        </div>
    @endif
    <div class="{{ $height }} w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700"
         role="progressbar" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $label ?? 'Tiến độ' }}">
        <div class="{{ $height }} {{ $barColor }} rounded-full transition-all duration-500" style="width: {{ $value }}%"></div>
    </div>
</div>
