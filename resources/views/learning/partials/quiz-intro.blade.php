{{-- Màn hình bắt đầu bài trắc nghiệm. Biến: $quizData (quiz, attempts, best, passed), $course, $lesson --}}
<div class="border-b border-line bg-gradient-to-br from-primary-50 via-white to-violet-50 dark:border-line-dark dark:from-slate-900 dark:via-surface-dark dark:to-slate-900">
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        @if (! $quizData || $quizData['quiz']->questions_count === 0)
            <x-empty-state compact icon="check-circle" title="Bài trắc nghiệm chưa có câu hỏi" description="Giảng viên đang cập nhật nội dung." />
        @else
            @php $quiz = $quizData['quiz']; @endphp
            <div class="text-center">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-gradient text-white shadow-lg">
                    <x-icon name="check-circle" class="h-9 w-9" />
                </span>
                <p class="mt-4 text-sm font-semibold uppercase tracking-wider text-primary-600 dark:text-primary-400">Bài trắc nghiệm</p>
                <h2 class="heading-2 mt-1">{{ $lesson->title }}</h2>

                @if ($quizData['passed'])
                    <div class="mt-4"><x-badge color="emerald" dot>Bạn đã vượt qua bài này với điểm cao nhất {{ $quizData['best'] }}%</x-badge></div>
                @endif
            </div>

            <dl class="mx-auto mt-8 grid max-w-xl grid-cols-3 gap-3 text-center">
                @foreach ([
                    ['Số câu hỏi', $quiz->questions_count.' câu', 'rectangle-stack'],
                    ['Thời gian', $quiz->time_limit ? $quiz->time_limit.' phút' : 'Không giới hạn', 'clock'],
                    ['Điểm đạt', $quiz->pass_score.'%', 'flag'],
                ] as [$label, $value, $icon])
                    <div class="card p-4">
                        <x-icon :name="$icon" class="mx-auto h-6 w-6 text-primary-500" />
                        <dt class="mt-2 text-xs text-muted">{{ $label }}</dt>
                        <dd class="mt-0.5 font-bold">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>

            <div class="mt-8 text-center">
                <form method="POST" action="{{ route('quiz.start', [$course, $quiz]) }}">
                    @csrf
                    <x-button size="lg" icon="play-circle">{{ $quizData['attempts']->isEmpty() ? 'Bắt đầu làm bài' : 'Làm lại bài' }}</x-button>
                </form>
                <p class="mt-3 text-xs text-muted">Bạn có thể làm lại nhiều lần. Kết quả cao nhất được dùng để xét chứng chỉ.</p>
            </div>

            @if ($quizData['attempts']->isNotEmpty())
                <div class="card mx-auto mt-10 max-w-xl overflow-hidden">
                    <h3 class="border-b border-line px-5 py-3 font-semibold dark:border-line-dark">Lịch sử làm bài</h3>
                    <ul class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($quizData['attempts']->take(5) as $attempt)
                            <li class="flex items-center justify-between gap-3 px-5 py-3 text-sm">
                                <span class="text-muted">{{ $attempt->submitted_at->format('H:i d/m/Y') }}</span>
                                <span class="flex items-center gap-3">
                                    <span class="font-semibold">{{ $attempt->score }}%</span>
                                    <x-badge :color="$attempt->passed ? 'emerald' : 'rose'" size="xs">{{ $attempt->passed ? 'Đạt' : 'Chưa đạt' }}</x-badge>
                                    <a href="{{ route('quiz.result', [$course, $attempt]) }}" class="font-medium text-primary-600 hover:underline dark:text-primary-400">Xem lại</a>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endif
    </div>
</div>
