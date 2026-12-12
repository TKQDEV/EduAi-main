{{--
    Giá khoá học: giá bán + giá gạch + % giảm. Giá 0 hiển thị "Miễn phí".
    <x-price :price="1299000" :sale="499000" size="lg" />
--}}
@props(['price' => 0, 'sale' => null, 'size' => 'md', 'showPercent' => false])

@php
    $price = (int) $price;
    $hasSale = ! is_null($sale) && (int) $sale < $price;
    $final = $hasSale ? (int) $sale : $price;
    $percent = $hasSale && $price > 0 ? round(100 - $final / $price * 100) : 0;

    $mainSize = ['sm' => 'text-sm', 'md' => 'text-base', 'lg' => 'text-2xl', 'xl' => 'text-3xl'][$size] ?? 'text-base';
    $oldSize = in_array($size, ['lg', 'xl']) ? 'text-base' : 'text-sm';
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-baseline gap-x-2 gap-y-1']) }}>
    @if ($final === 0)
        <span class="{{ $mainSize }} font-bold text-success">
    {{ __('course.free') }}
        </span>
    @else
        <span class="{{ $mainSize }} font-bold text-ink dark:text-white">{{ vnd($final) }}</span>
    @endif

    @if ($hasSale)
        <span class="{{ $oldSize }} text-muted line-through">{{ vnd($price) }}</span>
        @if ($showPercent && $percent > 0)
            <span class="rounded-md bg-danger-light px-1.5 py-0.5 text-xs font-bold text-rose-700 dark:bg-rose-500/15 dark:text-rose-300">-{{ $percent }}%</span>
        @endif
    @endif
</div>
