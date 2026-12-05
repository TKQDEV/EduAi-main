{{-- Đánh giá của học viên cho các khoá học của giảng viên --}}
<x-dashboard-layout area="instructor" title="Đánh giá" subtitle="Học viên nói gì về khoá học của bạn">
    <div class="grid gap-6 lg:grid-cols-3">
        <aside class="card h-fit p-6">
            <p class="text-5xl font-bold">{{ number_format($average, 1, ',', '.') }}</p>
            <x-rating-stars :rating="$average" class="mt-2" />
            <p class="mt-1 text-sm text-muted">{{ number_format($total, 0, ',', '.') }} đánh giá</p>
            <ul class="mt-6 space-y-2">
                @for ($star = 5; $star >= 1; $star--)
                    @php $count = $distribution[$star] ?? 0; $pct = $total ? round($count * 100 / $total) : 0; @endphp
                    <li>
                        <a href="{{ route('instructor.reviews', array_filter(['rating' => $rating === $star ? null : $star, 'course' => $courseId ?: null])) }}"
                           @class(['flex items-center gap-3 rounded-lg px-2 py-1 text-sm hover:bg-slate-50 dark:hover:bg-slate-800/40', 'bg-primary-50 dark:bg-primary-500/10' => $rating === $star])>
                            <span class="w-8 whitespace-nowrap">{{ $star }} ★</span>
                            <span class="h-2 flex-1 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800"><span class="block h-full rounded-full bg-amber-400" style="width: {{ $pct }}%"></span></span>
                            <span class="w-10 text-right text-muted">{{ $pct }}%</span>
                        </a>
                    </li>
                @endfor
            </ul>
            <form method="GET" class="mt-6" data-no-loading>
                @if ($rating) <input type="hidden" name="rating" value="{{ $rating }}"> @endif
                <label for="review-course" class="form-label">Khoá học</label>
                <select id="review-course" name="course" class="form-control pr-10" onchange="this.form.submit()">
                    <option value="">Tất cả khoá học</option>
                    @foreach ($courses as $id => $title)
                        <option value="{{ $id }}" @selected($courseId === $id)>{{ \Illuminate\Support\Str::limit($title, 45) }}</option>
                    @endforeach
                </select>
            </form>
        </aside>

        <div class="space-y-4 lg:col-span-2">
            @if ($rating)
                <p class="flex items-center gap-2 text-sm">Đang lọc: <x-badge color="amber">{{ $rating }} sao</x-badge>
                    <a href="{{ route('instructor.reviews', array_filter(['course' => $courseId ?: null])) }}" class="text-primary-600 hover:underline">Bỏ lọc</a></p>
            @endif
            @forelse ($reviews as $review)
                <article class="card p-5">
                    <div class="flex items-start gap-3">
                        <x-avatar :src="$review->user?->avatar_url" :name="$review->user?->name ?? '?'" />
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="font-semibold">{{ $review->user?->name ?? 'Người dùng đã xoá' }}</p>
                                <span class="text-xs text-muted">{{ $review->created_at->format('d/m/Y') }}</span>
                            </div>
                            <x-rating-stars :rating="$review->rating" size="sm" />
                            <p class="mt-0.5 truncate text-xs text-muted">{{ $review->course?->title }}</p>
                            @if ($review->comment)
                                <p class="mt-3 whitespace-pre-line text-sm">{{ $review->comment }}</p>
                            @else
                                <p class="mt-3 text-sm italic text-muted">Học viên không để lại nhận xét.</p>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="card">
                    <x-empty-state icon="star" title="Chưa có đánh giá" description="Đánh giá sẽ xuất hiện khi học viên chấm điểm khoá học của bạn." />
                </div>
            @endforelse
            @if ($reviews->hasPages())
                <div>{{ $reviews->links() }}</div>
            @endif
        </div>
    </div>
</x-dashboard-layout>
