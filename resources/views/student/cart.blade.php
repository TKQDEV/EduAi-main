{{-- Giỏ hàng (/cart) --}}
<x-app-layout title="Giỏ hàng">
    <x-page-header title="Giỏ hàng" icon="shopping-cart" :breadcrumb="['Giỏ hàng' => null]"
                   :subtitle="$items->isEmpty() ? 'Chưa có khoá học nào trong giỏ' : $items->count().' khoá học trong giỏ'" />

    <div class="container-app py-8 lg:py-10">
        @if ($items->isEmpty())
            <div class="card">
                <x-empty-state icon="shopping-cart" title="Giỏ hàng của bạn đang trống"
                               description="Hãy tiếp tục khám phá và chọn khoá học phù hợp với mục tiêu của bạn."
                               action="Khám phá khoá học" :href="route('courses.index')" />
            </div>
        @else
            <div class="grid gap-8 lg:grid-cols-[1fr_380px]">
                {{-- Danh sách khoá học --}}
                <section aria-label="Khoá học trong giỏ">
                    <ul class="card divide-y divide-line overflow-hidden dark:divide-line-dark">
                        @foreach ($items as $course)
                            <li class="flex flex-col gap-4 p-4 sm:flex-row sm:p-5">
                                <a href="{{ route('courses.show', $course) }}" class="block aspect-video w-full shrink-0 overflow-hidden rounded-xl bg-slate-100 sm:w-44 dark:bg-slate-800">
                                    <img src="{{ $course->thumbnail_url }}" alt="Ảnh bìa khoá học {{ $course->title }}" loading="lazy" class="h-full w-full object-cover">
                                </a>

                                <div class="min-w-0 flex-1">
                                    <h3 class="line-clamp-2 font-semibold leading-snug">
                                        <a href="{{ route('courses.show', $course) }}" class="hover:text-primary-600 dark:hover:text-primary-400">{{ $course->title }}</a>
                                    </h3>
                                    <p class="mt-1 text-sm text-muted">Giảng viên: {{ $course->instructor->name }}</p>
                                    <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-muted">
                                        <x-rating-stars :rating="$course->rating_avg" :count="$course->reviews_count" />
                                        <span>{{ format_duration($course->total_duration) }}</span>
                                        <span>{{ $course->lessons_count }} bài</span>
                                        <span>{{ $course->level_label }}</span>
                                    </div>

                                    <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-sm">
                                        <form method="POST" action="{{ route('cart.destroy', $course) }}">
                                            @csrf @method('DELETE')
                                            <button class="flex items-center gap-1 font-medium text-rose-600 hover:underline">
                                                <x-icon name="trash" class="h-4 w-4" /> Xoá
                                            </button>
                                        </form>
                                        @unless (in_array($course->id, $wishlistIds))
                                            <form method="POST" action="{{ route('cart.move-to-wishlist', $course) }}">
                                                @csrf
                                                <button class="flex items-center gap-1 font-medium text-primary-600 hover:underline dark:text-primary-400">
                                                    <x-icon name="heart" class="h-4 w-4" /> Để dành mua sau
                                                </button>
                                            </form>
                                        @endunless
                                    </div>
                                </div>

                                <x-price :price="$course->price" :sale="$course->is_on_sale ? $course->sale_price : null"
                                         class="shrink-0 sm:flex-col sm:items-end" />
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('courses.index') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-medium text-primary-600 hover:underline dark:text-primary-400">
                        <x-icon name="arrow-left" class="h-4 w-4" /> Tiếp tục mua sắm
                    </a>
                </section>

                {{-- Tóm tắt --}}
                <aside class="lg:sticky lg:top-24 lg:self-start">
                    <x-order-summary :items="$items" :original="$original" :subtotal="$subtotal" :coupon="$coupon" :discount="$discount" :total="$total">
                        <x-button :href="route('checkout.index')" size="lg" block icon-right="arrow-right">Tiến hành thanh toán</x-button>
                        <p class="mt-3 flex items-center justify-center gap-1.5 text-xs text-muted">
                            <x-icon name="lock-closed" class="h-4 w-4" /> Thanh toán bảo mật qua VNPay
                        </p>
                    </x-order-summary>

                    <ul class="mt-4 space-y-2 px-1 text-sm text-muted">
                        <li class="flex items-center gap-2"><x-icon name="check-circle" class="h-4 w-4 text-success" /> Truy cập trọn đời</li>
                        <li class="flex items-center gap-2"><x-icon name="check-circle" class="h-4 w-4 text-success" /> Học trên mọi thiết bị</li>
                        <li class="flex items-center gap-2"><x-icon name="check-circle" class="h-4 w-4 text-success" /> Chứng chỉ khi hoàn thành</li>
                    </ul>
                </aside>
            </div>
        @endif
    </div>
</x-app-layout>
