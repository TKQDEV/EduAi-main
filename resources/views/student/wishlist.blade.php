{{-- Student wishlist (/wishlist). --}}
@php
    $wishlistSubtitle = $courses->total()
        ? __('wishlist.subtitle_count', ['count' => number_format($courses->total())])
        : __('wishlist.subtitle_empty');
    $wishlistBreadcrumb = [__('wishlist.breadcrumb') => null];
@endphp

<x-app-layout :title="__('wishlist.title')">
    <x-page-header
        :title="__('wishlist.title')"
        icon="heart"
        :breadcrumb="$wishlistBreadcrumb"
        :subtitle="$wishlistSubtitle"
    />

    <div class="container-app py-8 lg:py-10" x-data="{ remaining: {{ $courses->total() }} }"
         @wishlist-updated="remaining += $event.detail.wishlisted ? 1 : -1">
        @if ($courses->isEmpty())
            <div class="card">
                <x-empty-state
                    icon="heart"
                    :title="__('wishlist.empty.title')"
                    :description="__('wishlist.empty.description')"
                    :action="__('wishlist.empty.action')"
                    href="{{ route('courses.index') }}"
                />
            </div>
        @else
            <div x-show="remaining === 0" x-cloak class="card">
                <x-empty-state
                    icon="heart"
                    :title="__('wishlist.empty.removed_title')"
                    :action="__('wishlist.empty.action')"
                    href="{{ route('courses.index') }}"
                />
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($courses as $course)
                    {{-- Removing a course hides its card without a page reload. --}}
                    <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms
                         @wishlist-updated="show = $event.detail.wishlisted" class="flex flex-col">
                        <x-course-card :course="$course" :wishlisted="true" :popup="false" class="flex-1" />

                        @if (in_array($course->id, $cartIds))
                            <x-button href="{{ route('cart.index') }}" variant="outline" size="sm" block icon="shopping-cart" class="mt-3">
                                {{ __('wishlist.actions.in_cart') }}
                            </x-button>
                        @elseif ($course->is_free)
                            <form method="POST" action="{{ route('courses.enroll', $course) }}" class="mt-3">
                                @csrf
                                <x-button variant="secondary" size="sm" block icon="academic-cap">
                                    {{ __('wishlist.actions.enroll_free') }}
                                </x-button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('cart.store') }}" class="mt-3">
                                @csrf
                                <input type="hidden" name="course_id" value="{{ $course->id }}">
                                <x-button variant="secondary" size="sm" block icon="shopping-cart">
                                    {{ __('wishlist.actions.add_to_cart') }}
                                </x-button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-10">{{ $courses->links() }}</div>
        @endif
    </div>
</x-app-layout>
