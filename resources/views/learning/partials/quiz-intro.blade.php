{{-- Quiz introduction screen. Variables: $quizData, $course, $lesson. --}}
<div class="border-b border-line bg-gradient-to-br from-primary-50 via-white to-violet-50 dark:border-line-dark dark:from-slate-900 dark:via-surface-dark dark:to-slate-900">
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
        @if (! $quizData || $quizData['quiz']->questions_count === 0)
            <x-empty-state compact icon="check-circle" title="{{ __('learning.quiz.empty_title') }}" description="{{ __('learning.quiz.empty_description') }}" />
        @else
            @php $quiz = $quizData['quiz']; @endphp
            <div class="text-center">
                <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-brand-gradient text-white shadow-lg">
                    <x-icon name="check-circle" class="h-9 w-9" />
                </span>
                <p class="mt-4 text-sm font-semibold uppercase tracking-wider text-primary-600 dark:text-primary-400">{{ __('learning.quiz.title') }}</p>
                <h2 class="heading-2 mt-1">{{ $lesson->title }}</h2>

                @if ($quizData['passed'])
                    <div class="mt-4">
                        <x-badge color="emerald" dot>{{ __('learning.quiz.passed', ['score' => $quizData['best']]) }}</x-badge>
                    </div>
                @endif
            </div>

            <dl class="mx-auto mt-8 grid max-w-xl grid-cols-3 gap-3 text-center">
                @foreach ([
                    [__('learning.quiz.question_count'), __('learning.quiz.questions', ['count' => $quiz->questions_count]), 'rectangle-stack'],
                    [__('learning.quiz.time_limit'), $quiz->time_limit ? __('learning.quiz.minutes', ['count' => $quiz->time_limit]) : __('learning.quiz.unlimited'), 'clock'],
                    [__('learning.quiz.pass_score'), $quiz->pass_score.'%', 'flag'],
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
                    <x-button size="lg" icon="play-circle">{{ $quizData['attempts']->isEmpty() ? __('learning.quiz.start') : __('learning.quiz.retake') }}</x-button>
                </form>
                <p class="mt-3 text-xs text-muted">{{ __('learning.quiz.retake_hint') }}</p>
            </div>

            @if ($quizData['attempts']->isNotEmpty())
                <div class="card mx-auto mt-10 max-w-xl overflow-hidden">
                    <h3 class="border-b border-line px-5 py-3 font-semibold dark:border-line-dark">{{ __('learning.quiz.history') }}</h3>
                    <ul class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($quizData['attempts']->take(5) as $attempt)
                            <li class="flex items-center justify-between gap-3 px-5 py-3 text-sm">
                                <span class="text-muted">{{ $attempt->submitted_at->locale(app()->getLocale())->translatedFormat(__('learning.quiz.attempt_date_format')) }}</span>
                                <span class="flex items-center gap-3">
                                    <span class="font-semibold">{{ $attempt->score }}%</span>
                                    <x-badge :color="$attempt->passed ? 'emerald' : 'rose'" size="xs">{{ $attempt->passed ? __('learning.quiz.passed_badge') : __('learning.quiz.failed_badge') }}</x-badge>
                                    <a href="{{ route('quiz.result', [$course, $attempt]) }}" class="font-medium text-primary-600 hover:underline dark:text-primary-400">{{ __('learning.quiz.view_result') }}</a>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endif
    </div>
</div>
