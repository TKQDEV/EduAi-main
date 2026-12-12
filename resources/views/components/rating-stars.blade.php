{{--
    Hiển thị sao (hỗ trợ nửa sao).
    <x-rating-stars :rating="4.6" :count="1280" />
    <x-rating-stars :rating="5" size="lg" :show-value="false" />
--}}
@props(['rating' => 0, 'count' => null, 'size' => 'sm', 'showValue' => true])

@php
    $rating = max(0, min(5, (float) $rating));
    $starSize = ['xs' => 'h-3 w-3', 'sm' => 'h-4 w-4', 'md' => 'h-5 w-5', 'lg' => 'h-6 w-6'][$size] ?? 'h-4 w-4';
    $star = 'M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z';
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5']) }}>
    @if ($showValue)
        <span class="text-sm font-bold text-amber-600 dark:text-amber-400">{{ number_format($rating, 1, ',', '.') }}</span>
    @endif

    <div
    class="flex items-center"
    role="img"
    aria-label="{{ __('course.rating_aria', [
        'rating' => number_format(
            $rating,
            1,
            app()->getLocale() === 'vi' ? ',' : '.',
            app()->getLocale() === 'vi' ? '.' : ','
        )
    ]) }}"
>
        @for ($i = 1; $i <= 5; $i++)
            @php $fill = max(0, min(1, $rating - ($i - 1))) * 100; @endphp
            <span class="relative {{ $starSize }}">
                <svg viewBox="0 0 24 24" class="absolute inset-0 {{ $starSize }} text-slate-300 dark:text-slate-600" fill="currentColor" aria-hidden="true"><path d="{{ $star }}" /></svg>
                @if ($fill > 0)
                    <span class="absolute inset-0 overflow-hidden" style="width: {{ $fill }}%">
                        <svg viewBox="0 0 24 24" class="{{ $starSize }} text-accent" fill="currentColor" aria-hidden="true"><path d="{{ $star }}" /></svg>
                    </span>
                @endif
            </span>
        @endfor
    </div>

    @if (! is_null($count))
        <span class="text-xs text-muted">({{ number_format($count, 0, ',', '.') }})</span>
    @endif
</div>
