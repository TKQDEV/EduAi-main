{{-- Danh sách yêu thích (/wishlist) --}}
<x-app-layout title="Khoá học yêu thích">
    <x-page-header title="Khoá học yêu thích" icon="heart" :breadcrumb="['Yêu thích' => null]"
                   :subtitle="$courses->total() ? $courses->total().' khoá học bạn đã lưu' : 'Lưu lại những khoá học bạn quan tâm'" />

    <div class="container-app py-8 lg:py-10" x-data="{ remaining: {{ $courses->total() }} }"
         @wishlist-updated="remaining += $event.detail.wishlisted ? 1 : -1">
        @if ($courses->isEmpty())
            <div class="card">
                <x-empty-state icon="heart" title="Chưa có khoá học yêu thích"
                               description="Bấm biểu tượng trái tim trên thẻ khoá học để lưu lại và xem sau."
                               action="Khám phá khoá học" :href="route('courses.index')" />
            </div>
        @else
            <div x-show="remaining === 0" x-cloak class="card">
                <x-empty-state icon="heart" title="Bạn đã bỏ hết khoá học yêu thích" action="Khám phá khoá học" :href="route('courses.index')" />
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($courses as $course)
                    {{-- Bỏ tim -> ẩn thẻ khỏi danh sách --}}
                    <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms
                         @wishlist-updated="show = $event.detail.wishlisted" class="flex flex-col">
                        <x-course-card :course="$course" :wishlisted="true" :popup="false" class="flex-1" />

                        @if (in_array($course->id, $cartIds))
                            <x-button :href="route('cart.index')" variant="outline" size="sm" block icon="shopping-cart" class="mt-3">Đã có trong giỏ</x-button>
                        @elseif ($course->is_free)
                            <form method="POST" action="{{ route('courses.enroll', $course) }}" class="mt-3">
                                @csrf
                                <x-button variant="secondary" size="sm" block icon="academic-cap">Đăng ký học miễn phí</x-button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('cart.store') }}" class="mt-3">
                                @csrf
                                <input type="hidden" name="course_id" value="{{ $course->id }}">
                                <x-button variant="secondary" size="sm" block icon="shopping-cart">Thêm vào giỏ</x-button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-10">{{ $courses->links() }}</div>
        @endif
    </div>
</x-app-layout>
