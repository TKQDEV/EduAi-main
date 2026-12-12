{{-- Shopping cart (/cart) --}}
<x-app-layout :title="__('cart.title')">
    <x-page-header
        :title="__('cart.title')"
        icon="shopping-cart"
        :breadcrumb="[__('cart.title') => null]"
        :subtitle="$items->isEmpty()
            ? __('cart.empty_count')
            : __('cart.item_count', ['count' => $items->count()])"
    />

    <div class="container-app py-8 lg:py-10">
        @if ($items->isEmpty())
            <div class="card">
                <x-empty-state
                    icon="shopping-cart"
                    :title="__('cart.empty.title')"
                    :description="__('cart.empty.description')"
                    :action="__('cart.empty.action')"
                    :href="route('courses.index')"
                />
            </div>
        @else
            <div class="grid gap-8 lg:grid-cols-[1fr_380px]">

                {{-- Course list --}}
                <section aria-label="{{ __('cart.items_label') }}">
                    <ul class="card divide-y divide-line overflow-hidden dark:divide-line-dark">
                        @foreach ($items as $course)
                            @php
                                $levelKey = 'course.levels.'.$course->level;
                                $levelLabel = __($levelKey);

                                if ($levelLabel === $levelKey) {
                                    $levelLabel = $course->level_label;
                                }
                            @endphp

                            <li class="flex flex-col gap-4 p-4 sm:flex-row sm:p-5">
                                <a
                                    href="{{ route('courses.show', $course) }}"
                                    class="block aspect-video w-full shrink-0 overflow-hidden rounded-xl bg-slate-100 sm:w-44 dark:bg-slate-800"
                                >
                                    <img
                                        src="{{ $course->thumbnail_url }}"
                                        alt="{{ __('cart.course_cover_alt', ['title' => $course->title]) }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover"
                                    >
                                </a>

                                <div class="min-w-0 flex-1">
                                    <h3 class="line-clamp-2 font-semibold leading-snug">
                                        <a
                                            href="{{ route('courses.show', $course) }}"
                                            class="hover:text-primary-600 dark:hover:text-primary-400"
                                        >
                                            {{ $course->title }}
                                        </a>
                                    </h3>

                                    <p class="mt-1 text-sm text-muted">
                                        {{ __('cart.instructor', [
                                            'name' => $course->instructor->name,
                                        ]) }}
                                    </p>

                                    <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                                        <x-rating-stars
                                            :rating="$course->rating_avg"
                                            :count="$course->reviews_count"
                                        />

                                        <span>
                                            {{ format_duration($course->total_duration) }}
                                        </span>

                                        <span>
                                            {{ __('course.lessons_count', [
                                                'count' => $course->lessons_count,
                                            ]) }}
                                        </span>

                                        <span>{{ $levelLabel }}</span>
                                    </div>

                                    <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-sm">

                                        {{-- Remove course --}}
                                        <form
                                            method="POST"
                                            action="{{ route('cart.destroy', $course) }}"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="flex items-center gap-1 font-medium text-rose-600 hover:underline"
                                                aria-label="{{ __('cart.remove') }}: {{ $course->title }}"
                                            >
                                                <x-icon name="trash" class="h-4 w-4" />
                                                {{ __('cart.remove') }}
                                            </button>
                                        </form>

                                        {{-- Move to wishlist --}}
                                        @unless (in_array($course->id, $wishlistIds))
                                            <form
                                                method="POST"
                                                action="{{ route('cart.move-to-wishlist', $course) }}"
                                            >
                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="flex items-center gap-1 font-medium text-primary-600 hover:underline dark:text-primary-400"
                                                >
                                                    <x-icon name="heart" class="h-4 w-4" />
                                                    {{ __('cart.move_to_wishlist') }}
                                                </button>
                                            </form>
                                        @endunless
                                    </div>
                                </div>

                                {{-- Current course price --}}
                                <x-price
                                    :price="$course->price"
                                    :sale="$course->is_on_sale ? $course->sale_price : null"
                                    class="shrink-0 sm:flex-col sm:items-end"
                                />
                            </li>
                        @endforeach
                    </ul>

                    <a
                        href="{{ route('courses.index') }}"
                        class="mt-6 inline-flex items-center gap-2 text-sm font-medium text-primary-600 hover:underline dark:text-primary-400"
                    >
                        <x-icon name="arrow-left" class="h-4 w-4" />
                        {{ __('cart.continue_shopping') }}
                    </a>
                </section>

                {{-- Order summary --}}
                <aside class="lg:sticky lg:top-24 lg:self-start">
                    <x-order-summary
                        :items="$items"
                        :original="$original"
                        :subtotal="$subtotal"
                        :coupon="$coupon"
                        :discount="$discount"
                        :total="$total"
                    >
                        <x-button
                            :href="route('checkout.index')"
                            size="lg"
                            block
                            icon-right="arrow-right"
                        >
                            {{ __('cart.checkout') }}
                        </x-button>

                        <p class="mt-3 flex items-center justify-center gap-1.5 text-xs text-muted">
                            <x-icon name="lock-closed" class="h-4 w-4" />
                            {{ __('cart.payment_secure') }}
                        </p>
                    </x-order-summary>

                    {{-- Course benefits --}}
                    <ul class="mt-4 space-y-2 px-1 text-sm text-muted">
                        <li class="flex items-center gap-2">
                            <x-icon name="check-circle" class="h-4 w-4 text-success" />
                            {{ __('cart.benefits.lifetime') }}
                        </li>

                        <li class="flex items-center gap-2">
                            <x-icon name="check-circle" class="h-4 w-4 text-success" />
                            {{ __('cart.benefits.devices') }}
                        </li>

                        <li class="flex items-center gap-2">
                            <x-icon name="check-circle" class="h-4 w-4 text-success" />
                            {{ __('cart.benefits.certificate') }}
                        </li>
                    </ul>
                </aside>
            </div>
        @endif
    </div>
</x-app-layout>