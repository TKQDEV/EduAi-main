{{-- AI & kiểm duyệt: thống kê lượt dùng AI, cảm xúc đánh giá, nội dung bị AI đánh dấu --}}
@php
    $totalCalls = $usage->sum('calls');
    $totalTokens = $usage->sum('tokens');
    $totalFailures = $usage->sum('failures');
    $sentimentTotal = array_sum($sentiments);
    $sentimentMeta = ['positive' => ['Tích cực', 'emerald'], 'neutral' => ['Trung lập', 'gray'], 'negative' => ['Tiêu cực', 'rose']];
@endphp

<x-dashboard-layout area="admin" title="AI & kiểm duyệt" subtitle="Lượt sử dụng tính năng AI trong 30 ngày và nội dung cần xem xét">
    <x-slot:actions>
        <x-ai-badge size="md">Gemini · Laravel AI SDK</x-ai-badge>
    </x-slot:actions>

    @unless ($enabled)
        <div class="mb-6 flex gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200">
            <x-icon name="information-circle" class="h-5 w-5 shrink-0" />
            <p>Tính năng AI đang tắt. Thêm <code class="font-mono">GEMINI_API_KEY</code> vào file <code class="font-mono">.env</code> (lấy miễn phí tại Google AI Studio) rồi khởi động lại container.</p>
        </div>
    @endunless

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Lượt gọi AI (30 ngày)" :value="number_format($totalCalls, 0, ',', '.')" icon="sparkles" color="violet" />
        <x-stat-card label="Token đã dùng" :value="number_format($totalTokens, 0, ',', '.')" icon="chart-bar" color="indigo" />
        <x-stat-card label="Lượt lỗi / quá tải" :value="number_format($totalFailures, 0, ',', '.')" icon="exclamation-triangle" color="rose" />
        <x-stat-card label="Nội dung bị đánh dấu" :value="$flaggedReviews->count() + $flaggedComments->count()" icon="flag" color="amber" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-5">
        {{-- Lượt dùng theo tính năng --}}
        <div class="card overflow-hidden xl:col-span-3">
            <div class="border-b border-line p-5 dark:border-line-dark">
                <h2 class="font-semibold">Lượt dùng theo tính năng</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Tính năng</th>
                            <th class="px-5 py-3 text-right font-semibold">Lượt gọi</th>
                            <th class="px-5 py-3 text-right font-semibold">Token</th>
                            <th class="px-5 py-3 text-right font-semibold">Lỗi</th>
                            <th class="w-1/3 px-5 py-3 font-semibold"><span class="sr-only">Tỉ lệ</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($usage as $row)
                            <tr>
                                <td class="px-5 py-3 font-medium">{{ $row['label'] }}</td>
                                <td class="px-5 py-3 text-right tabular-nums">{{ number_format($row['calls'], 0, ',', '.') }}</td>
                                <td class="px-5 py-3 text-right tabular-nums">{{ number_format($row['tokens'], 0, ',', '.') }}</td>
                                <td class="px-5 py-3 text-right tabular-nums {{ $row['failures'] ? 'text-rose-600' : 'text-muted' }}">{{ $row['failures'] }}</td>
                                <td class="px-5 py-3">
                                    <div class="h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                                        <div class="h-full rounded-full bg-ai-gradient" style="width: {{ $totalCalls ? round($row['calls'] / $totalCalls * 100) : 0 }}%"></div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Biểu đồ cảm xúc --}}
        <div class="card p-6 xl:col-span-2">
            <h2 class="font-semibold">Cảm xúc trong đánh giá</h2>
            <p class="text-sm text-muted">{{ $sentimentTotal }} đánh giá đã được AI phân tích @if ($pendingModeration) · {{ $pendingModeration }} nội dung chưa phân tích @endif</p>
            @if ($sentimentTotal)
                <div class="mt-4 h-64"><canvas id="sentiment-chart" role="img" aria-label="Biểu đồ tỉ lệ cảm xúc đánh giá"></canvas></div>
            @else
                <x-empty-state compact icon="chart-bar" title="Chưa có dữ liệu" description="Đánh giá mới sẽ được AI phân tích tự động. Dữ liệu mẫu: chạy php artisan ai:moderate-pending." />
            @endif
        </div>
    </div>

    {{-- Nội dung bị đánh dấu --}}
    <div class="card mt-6 overflow-hidden">
        <div class="border-b border-line p-5 dark:border-line-dark">
            <h2 class="font-semibold">Nội dung AI đánh dấu cần xem xét</h2>
            <p class="text-sm text-muted">AI chỉ gắn nhãn, không tự xoá. Quản trị viên quyết định ẩn / xoá hoặc bỏ đánh dấu.</p>
        </div>

        <div class="divide-y divide-line dark:divide-line-dark">
            @foreach ($flaggedReviews as $review)
                <article class="flex flex-col gap-4 p-5 sm:flex-row">
                    <x-avatar :src="$review->user?->avatar_url" :name="$review->user?->name ?? '?'" />
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge color="amber" size="xs">Đánh giá</x-badge>
                            <span class="font-semibold">{{ $review->user?->name ?? 'Người dùng đã xoá' }}</span>
                            <x-rating-stars :rating="$review->rating" :show-value="false" />
                            <span class="text-xs text-muted">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        <a href="{{ $review->course ? route('courses.show', $review->course) : '#' }}" target="_blank" class="text-xs text-violet-600 hover:underline">{{ $review->course?->title }}</a>
                        <p class="mt-2 whitespace-pre-line break-words text-sm">{{ $review->comment }}</p>
                        <p class="mt-2 flex items-center gap-1.5 text-sm text-rose-600 dark:text-rose-400"><x-icon name="flag" class="h-4 w-4" /> {{ $review->flag_reason }}</p>
                    </div>
                    <div class="flex shrink-0 items-start gap-2">
                        <form method="POST" action="{{ route('admin.ai.reviews.dismiss', $review) }}">@csrf @method('PATCH')
                            <x-button size="sm" variant="outline" icon="check">Không vi phạm</x-button>
                        </form>
                        <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">@csrf @method('PATCH')
                            <x-button size="sm" variant="danger" icon="x-circle">Ẩn</x-button>
                        </form>
                    </div>
                </article>
            @endforeach

            @foreach ($flaggedComments as $comment)
                @php $commentCourse = $comment->lesson?->section?->course; @endphp
                <article class="flex flex-col gap-4 p-5 sm:flex-row">
                    <x-avatar :src="$comment->user?->avatar_url" :name="$comment->user?->name ?? '?'" />
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge color="sky" size="xs">Hỏi đáp</x-badge>
                            <span class="font-semibold">{{ $comment->user?->name ?? 'Người dùng đã xoá' }}</span>
                            <span class="text-xs text-muted">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        @if ($commentCourse)
                            <a href="{{ route('learn.show', [$commentCourse, $comment->lesson]) }}?tab=qa#comment-{{ $comment->parent_id ?? $comment->id }}" target="_blank" class="text-xs text-violet-600 hover:underline">{{ $commentCourse->title }} · {{ $comment->lesson->title }}</a>
                        @endif
                        <p class="mt-2 whitespace-pre-line break-words text-sm">{{ $comment->content }}</p>
                        <p class="mt-2 flex items-center gap-1.5 text-sm text-rose-600 dark:text-rose-400"><x-icon name="flag" class="h-4 w-4" /> {{ $comment->flag_reason }}</p>
                    </div>
                    <div class="flex shrink-0 items-start gap-2">
                        <form method="POST" action="{{ route('admin.ai.comments.dismiss', $comment) }}">@csrf @method('PATCH')
                            <x-button size="sm" variant="outline" icon="check">Không vi phạm</x-button>
                        </form>
                        <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10" aria-label="Xoá bình luận"
                                x-data x-on:click="$dispatch('confirm', { url: @js(route('admin.ai.comments.destroy', $comment)), method: 'DELETE', title: 'Xoá bình luận vi phạm?', message: 'Các câu trả lời bên dưới (nếu có) cũng bị xoá.', confirmText: 'Xoá' })">
                            <x-icon name="trash" class="h-4 w-4" />
                        </button>
                    </div>
                </article>
            @endforeach

            @if ($flaggedReviews->isEmpty() && $flaggedComments->isEmpty())
                <x-empty-state compact icon="shield-check" title="Không có nội dung cần xem xét" description="AI chưa phát hiện đánh giá hay câu hỏi nào vi phạm." />
            @endif
        </div>
    </div>

    @if ($sentimentTotal)
        @push('scripts')
            <script type="module">
                const Chart = await window.loadChart();
                const dark = document.documentElement.classList.contains('dark');
                Chart.defaults.font.family = '"Be Vietnam Pro", sans-serif';
                Chart.defaults.color = dark ? '#94A3B8' : '#64748B';
                const data = @js($sentiments);
                new Chart(document.getElementById('sentiment-chart'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Tích cực', 'Trung lập', 'Tiêu cực'],
                        datasets: [{ data: [data.positive, data.neutral, data.negative], backgroundColor: ['#10B981', '#94A3B8', '#F43F5E'], borderWidth: 0 }],
                    },
                    options: { maintainAspectRatio: false, cutout: '65%',
                        plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 14, boxWidth: 8 } } } },
                });
            </script>
        @endpush
    @endif
</x-dashboard-layout>
