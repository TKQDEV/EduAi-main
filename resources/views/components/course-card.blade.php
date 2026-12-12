{{--
    Thẻ khoá học. Nhận model Course (hoặc mảng cùng khoá) qua :course.
    <x-course-card :course="$course" :wishlisted="in_array($course->id, $wishlistIds)" />

    Các trường đọc: id, slug, title, thumbnail_url, short_description, what_you_learn, level,
    instructor.name, rating_avg, reviews_count, total_duration (giây), lessons_count,
    price, sale_price, is_bestseller, is_new.
--}}
@props(['course', 'wishlisted' => false, 'popup' => true])

@php
    $get = fn ($key, $default = null) => data_get($course, $key, $default);

    $url = route('courses.show', $get('slug'));
    $thumbnail = $get('thumbnail_url') ?: 'https://picsum.photos/seed/'.$get('slug', 'eduverse').'/640/360';
    $levels = config('eduverse.levels');

    $level = $get('level');
    $levelKey = 'course.levels.'.$level;
    $levelLabel = __($levelKey);

// Giữ giá trị dự phòng nếu gặp cấp độ chưa có translation key.
    if ($levelLabel === $levelKey) {
    $levelLabel = $levels[$level] ?? __('course.levels.all');
}
    $learn = array_slice((array) $get('what_you_learn', []), 0, 3);
@endphp

<article
    x-data="wishlist(
        {{ (int) $get('id') }},
        @js((bool) $wishlisted),
        @js([
            'added' => __('course.wishlist.added'),
            'removed' => __('course.wishlist.removed'),
            'error' => __('course.wishlist.error'),
            'toggleUrl' => route('wishlist.toggle', $get('id')),
            'loginUrl' => route('login'),
        ])
    )"
    @mouseenter="hover = true"
    @mouseleave="hover = false"
    {{ $attributes->merge(['class' => 'group relative']) }}
>
    <div class="card card-hover flex h-full flex-col overflow-hidden">
        {{-- Ảnh 16:9 + nhãn --}}
        <a href="{{ $url }}" class="relative block aspect-video overflow-hidden bg-slate-100 dark:bg-slate-800">
            <img
            src="{{ $thumbnail }}"
            alt="{{ __('course.cover_alt', ['title' => $get('title')]) }}"
            loading="lazy"
                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
            <div class="absolute left-3 top-3 flex gap-1.5">
                @if ($get('is_bestseller'))
                <span class="rounded-lg bg-accent px-2 py-1 text-[11px] font-bold uppercase tracking-wide text-amber-950 shadow">
                {{ __('course.badges.bestseller') }}
                </span>
                @endif

@if ($get('is_new'))
    <span class="rounded-lg bg-success px-2 py-1 text-[11px] font-bold uppercase tracking-wide text-white shadow">
        {{ __('course.badges.new') }}
    </span>
@endif
            </div>
        </a>

        {{-- Nút yêu thích --}}
        <button type="button"
                @click.prevent="toggle()"
                class="absolute right-3 top-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 shadow backdrop-blur transition hover:scale-110 dark:bg-slate-900/80"
                :class="wish ? 'text-danger' : 'text-slate-500 hover:text-danger'"
                :aria-pressed="wish.toString()"
                aria-label="{{ __('course.wishlist.toggle', ['title' => $get('title')]) }}">
            <svg viewBox="0 0 24 24" class="h-5 w-5" stroke="currentColor" stroke-width="1.8" :fill="wish ? 'currentColor' : 'none'" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
            </svg>
        </button>

        {{-- Nội dung --}}
        <div class="flex flex-1 flex-col p-4">
            <h3 class="line-clamp-2 min-h-[2.75rem] font-semibold leading-snug">
                <a href="{{ $url }}" class="hover:text-primary-600 dark:hover:text-primary-400">{{ $get('title') }}</a>
            </h3>
            <p class="mt-1 truncate text-sm text-muted">{{ $get('instructor.name') }}</p>

            <x-rating-stars :rating="$get('rating_avg', 0)" :count="$get('reviews_count', 0)" class="mt-2" />

            <div class="mt-2 flex items-center gap-3 text-xs text-muted">
                <span class="flex items-center gap-1"><x-icon name="clock" class="h-4 w-4" /> {{ format_duration($get('total_duration', 0)) }}</span>
                <span class="flex items-center gap-1"><x-icon name="play-circle" class="h-4 w-4" /> {{ __('course.lessons_count', [
                'count' => $get('lessons_count', 0)
                ]) }}</span>
            </div>

            <div class="mt-auto pt-3">
                <x-price :price="$get('price', 0)" :sale="$get('sale_price')" />
            </div>
        </div>
    </div>

    {{-- Popup tóm tắt khi rê chuột (chỉ màn hình lớn) --}}
    @if ($popup)
        <div x-show="hover" x-cloak
             x-transition:enter="transition ease-out duration-200 delay-300" x-transition:enter-start="opacity-0 translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="pointer-events-none absolute left-full top-4 z-30 ml-3 hidden w-72 lg:group-[:not(:nth-child(4n))]:block">
            <div class="card p-5 shadow-2xl">
                <h4 class="font-semibold leading-snug">{{ $get('title') }}</h4>
                <div class="mt-2 flex items-center gap-2">
                    <x-badge color="indigo" size="xs">{{ $levelLabel }}</x-badge>
                    <span class="text-xs text-muted">{{ format_duration($get('total_duration', 0)) }}</span>
                </div>
                @if ($get('short_description'))
                    <p class="mt-3 line-clamp-3 text-sm text-muted">{{ $get('short_description') }}</p>
                @endif
                @if ($learn)
                    <ul class="mt-3 space-y-1.5">
                        @foreach ($learn as $item)
                            <li class="flex gap-2 text-sm">
                                <x-icon name="check" class="mt-0.5 h-4 w-4 text-success" />
                                <span class="line-clamp-2">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    @endif
</article>
