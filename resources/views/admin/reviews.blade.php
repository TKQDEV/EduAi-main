{{-- Kiểm duyệt đánh giá --}}
<x-dashboard-layout area="admin" title="Đánh giá" subtitle="Ẩn đánh giá vi phạm (spam, ngôn từ không phù hợp). Đánh giá bị ẩn không tính vào điểm trung bình.">
    <div class="card overflow-hidden">
        <div class="flex flex-col gap-4 border-b border-line p-5 dark:border-line-dark lg:flex-row lg:items-center lg:justify-between">
            <x-filter-tabs param="visibility" :active="$visibility" :tabs="['' => ['Tất cả'], 'visible' => ['Đang hiển thị'], 'hidden' => ['Đã ẩn', $hiddenCount]]" />
            <form method="GET" class="flex gap-2" data-no-loading>
                <input type="hidden" name="visibility" value="{{ $visibility }}">
                <select name="rating" class="form-control py-2 pr-10" aria-label="Lọc số sao" onchange="this.form.submit()">
                    <option value="">Mọi số sao</option>
                    @for ($s = 5; $s >= 1; $s--) <option value="{{ $s }}" @selected($rating === $s)>{{ $s }} sao</option> @endfor
                </select>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Nội dung, khoá học, người viết..." aria-label="Tìm đánh giá" class="form-control py-2 lg:w-72">
            </form>
        </div>

        <div class="divide-y divide-line dark:divide-line-dark">
            @forelse ($reviews as $review)
                <article @class(['flex gap-4 p-5', 'bg-rose-50/50 dark:bg-rose-500/5' => $review->is_hidden])>
                    <x-avatar :src="$review->user?->avatar_url" :name="$review->user?->name ?? '?'" />
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <p class="font-semibold">{{ $review->user?->name ?? 'Người dùng đã xoá' }}</p>
                            <x-rating-stars :rating="$review->rating" :show-value="false" />
                            <span class="text-xs text-muted">{{ $review->created_at->format('d/m/Y H:i') }}</span>
                            @if ($review->is_hidden) <x-badge color="rose" size="xs">Đã ẩn</x-badge> @endif
                            @if ($review->sentiment)
                                @php [$sentimentLabel, $sentimentColor] = ['positive' => ['Tích cực', 'emerald'], 'neutral' => ['Trung lập', 'gray'], 'negative' => ['Tiêu cực', 'rose']][$review->sentiment] ?? ['?', 'gray']; @endphp
                                <x-badge :color="$sentimentColor" size="xs" title="Cảm xúc do AI phân tích">AI · {{ $sentimentLabel }}</x-badge>
                            @endif
                            @if ($review->is_flagged) <x-badge color="amber" size="xs" :title="$review->flag_reason">AI đánh dấu vi phạm</x-badge> @endif
                        </div>
                        <a href="{{ $review->course ? route('courses.show', $review->course) : '#' }}" target="_blank" class="text-xs text-violet-600 hover:underline">{{ $review->course?->title }}</a>
                        <p class="mt-2 whitespace-pre-line text-sm">{{ $review->comment ?: '(Không có nhận xét)' }}</p>
                    </div>
                    <div class="flex shrink-0 items-start gap-1">
                        <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
                            @csrf @method('PATCH')
                            <x-button size="sm" :variant="$review->is_hidden ? 'success' : 'outline'" :icon="$review->is_hidden ? 'eye' : 'x-circle'">{{ $review->is_hidden ? 'Hiện lại' : 'Ẩn' }}</x-button>
                        </form>
                        <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10" aria-label="Xoá đánh giá"
                                x-data x-on:click="$dispatch('confirm', { url: @js(route('admin.reviews.destroy', $review)), method: 'DELETE', title: 'Xoá vĩnh viễn đánh giá?', message: 'Học viên sẽ có thể viết lại đánh giá mới. Nên dùng “Ẩn” nếu chỉ muốn tạm ẩn.', confirmText: 'Xoá' })">
                            <x-icon name="trash" class="h-4 w-4" />
                        </button>
                    </div>
                </article>
            @empty
                <x-empty-state compact icon="star" title="Không có đánh giá phù hợp" />
            @endforelse
        </div>
        @if ($reviews->hasPages())
            <div class="border-t border-line p-5 dark:border-line-dark">{{ $reviews->links() }}</div>
        @endif
    </div>
</x-dashboard-layout>
