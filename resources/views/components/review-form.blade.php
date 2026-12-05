{{--
    Form đánh giá khoá học (tạo mới / sửa). Chỉ hiển thị cho học viên đã ghi danh.
    <x-review-form :course="$course" :review="$myReview" />
--}}
@props(['course', 'review' => null])

@php
    $labels = [1 => 'Rất tệ', 2 => 'Chưa tốt', 3 => 'Bình thường', 4 => 'Tốt', 5 => 'Tuyệt vời'];
    $initial = (int) old('rating', $review?->rating ?? 0);
@endphp

<div x-data="{ editing: @js(! $review || $errors->has('rating') || $errors->has('comment')), rating: {{ $initial }}, hover: 0 }" {{ $attributes }}>
    <div class="flex items-center justify-between gap-3">
        <h3 class="font-semibold">{{ $review ? 'Đánh giá của bạn' : 'Bạn thấy khoá học thế nào?' }}</h3>
        @if ($review)
            <button type="button" x-show="!editing" @click="editing = true" class="flex items-center gap-1 text-sm font-medium text-primary-600 hover:underline dark:text-primary-400">
                <x-icon name="pencil" class="h-4 w-4" /> Sửa
            </button>
        @endif
    </div>

    @if ($review)
        <div x-show="!editing" class="mt-3">
            <div class="flex items-center gap-2">
                <x-rating-stars :rating="$review->rating" :show-value="false" />
                <span class="text-sm text-muted">{{ $labels[$review->rating] }} · {{ $review->updated_at->diffForHumans() }}</span>
                @if ($review->is_hidden) <x-badge color="rose" size="xs">Đã bị ẩn</x-badge> @endif
            </div>
            @if ($review->comment)
                <p class="mt-2 whitespace-pre-line text-sm text-slate-700 dark:text-slate-300">{{ $review->comment }}</p>
            @endif
        </div>
    @endif

    <form x-show="editing" @if ($review) x-cloak @endif method="POST" action="{{ route('reviews.store', $course) }}" class="mt-3 space-y-4">
        @csrf
        <fieldset>
            <legend class="sr-only">Số sao</legend>
            <div class="flex items-center gap-3">
                <div class="flex" @mouseleave="hover = 0">
                    @foreach ($labels as $star => $label)
                        <label class="cursor-pointer p-0.5" @mouseenter="hover = {{ $star }}">
                            <input type="radio" name="rating" value="{{ $star }}" x-model.number="rating" class="peer sr-only">
                            <svg viewBox="0 0 24 24" class="h-8 w-8 transition peer-focus-visible:scale-110 peer-focus-visible:drop-shadow"
                                 :class="(hover || rating) >= {{ $star }} ? 'text-accent' : 'text-slate-300 dark:text-slate-600'" fill="currentColor" aria-hidden="true">
                                <path d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" />
                            </svg>
                            <span class="sr-only">{{ $star }} sao - {{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                <span class="text-sm font-medium text-muted" x-text="@js($labels)[hover || rating] ?? 'Chọn số sao'"></span>
            </div>
            @error('rating') <p class="mt-1 text-sm text-danger">{{ $message }}</p> @enderror
        </fieldset>

        <x-textarea name="comment" rows="3" :value="$review?->comment" placeholder="Chia sẻ trải nghiệm của bạn về nội dung, giảng viên... (không bắt buộc)" />

        <div class="flex flex-wrap items-center gap-2">
            <x-button size="sm" ::disabled="!rating">{{ $review ? 'Cập nhật đánh giá' : 'Gửi đánh giá' }}</x-button>
            @if ($review)
                <x-button type="button" variant="ghost" size="sm" @click="editing = false">Huỷ</x-button>
            @endif
        </div>
    </form>

    @if ($review)
        <form x-show="editing" x-cloak method="POST" action="{{ route('reviews.destroy', $course) }}" class="mt-2"
              onsubmit="return confirm('Xoá đánh giá của bạn?')">
            @csrf @method('DELETE')
            <button class="text-sm text-rose-600 hover:underline">Xoá đánh giá</button>
        </form>
    @endif
</div>
