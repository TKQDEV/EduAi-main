{{-- Kết quả bài trắc nghiệm: điểm dạng vòng tròn, đáp án đúng, giải thích --}}
@php
    $score = $attempt->score;
    $radius = 54;
    $circ = 2 * M_PI * $radius;
    $chosen = $attempt->answers ?? [];
    $letters = range('A', 'Z');
@endphp

<x-learning-layout :title="'Kết quả: '.$lesson->title" :course-title="$course->title" :progress="$progressPercent"
                   :back-url="route('learn.show', [$course, $lesson])">
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6"
         @if ($attempt->passed) x-data x-init="setTimeout(() => confetti({ particleCount: 120, spread: 75, origin: { y: .3 } }), 400)" @endif>
        <div class="card p-8 text-center">
            {{-- Vòng tròn điểm --}}
            <div class="relative mx-auto h-40 w-40" x-data="{ shown: 0 }" x-init="requestAnimationFrame(() => shown = {{ $score }})">
                <svg viewBox="0 0 128 128" class="h-full w-full -rotate-90" aria-hidden="true">
                    <circle cx="64" cy="64" r="{{ $radius }}" fill="none" stroke-width="12" class="stroke-slate-100 dark:stroke-slate-800" />
                    <circle cx="64" cy="64" r="{{ $radius }}" fill="none" stroke-width="12" stroke-linecap="round"
                            stroke="{{ $attempt->passed ? '#10B981' : '#F43F5E' }}" stroke-dasharray="{{ $circ }}"
                            :stroke-dashoffset="{{ $circ }} * (1 - shown / 100)" stroke-dashoffset="{{ $circ }}"
                            style="transition: stroke-dashoffset 1.2s cubic-bezier(.2,.8,.2,1)" />
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center">
                    <span class="text-4xl font-bold">{{ $score }}%</span>
                    <span class="text-xs text-muted">{{ $correctCount }}/{{ $quiz->questions->count() }} câu đúng</span>
                </div>
            </div>

            <h1 class="heading-2 mt-6">{{ $attempt->passed ? 'Chúc mừng, bạn đã đạt!' : 'Chưa đạt, cố lên nhé!' }}</h1>
            <p class="mt-2 text-muted">
                Điểm cần đạt: {{ $quiz->pass_score }}% · Nộp lúc {{ $attempt->submitted_at->format('H:i d/m/Y') }}
                @if ($attempt->started_at) · Thời gian làm {{ format_duration($attempt->started_at->diffInSeconds($attempt->submitted_at), false) }} @endif
            </p>

            <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                <form method="POST" action="{{ route('quiz.start', [$course, $quiz]) }}">
                    @csrf
                    <x-button :variant="$attempt->passed ? 'outline' : 'primary'" icon="arrow-path" block>Làm lại</x-button>
                </form>
                @if ($next)
                    <x-button :href="route('learn.show', [$course, $next])" :variant="$attempt->passed ? 'primary' : 'outline'" icon-right="arrow-right">Bài tiếp theo</x-button>
                @else
                    <x-button :href="route('learn.show', [$course, $lesson])" variant="outline">Quay lại bài học</x-button>
                @endif
                @if (session('certificate_url'))
                    <x-button :href="session('certificate_url')" variant="success" icon="trophy">Nhận chứng chỉ</x-button>
                @endif
            </div>
        </div>

        {{-- Xem lại đáp án --}}
        <h2 class="heading-3 mt-10">Xem lại đáp án</h2>
        <ol class="mt-4 space-y-4">
            @foreach ($quiz->questions as $i => $question)
                @php
                    $correct = $question->answers->firstWhere('is_correct', true);
                    $picked = $chosen[$question->id] ?? null;
                    $isRight = $picked && $correct && $picked === $correct->id;
                @endphp
                <li class="card p-5" x-data="{ open: @js(! $isRight) }">
                    <button type="button" @click="open = !open" :aria-expanded="open.toString()" class="flex w-full items-start gap-3 text-left">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $isRight ? 'bg-emerald-100 text-success dark:bg-emerald-500/15' : 'bg-rose-100 text-danger dark:bg-rose-500/15' }}">
                            <x-icon :name="$isRight ? 'check' : 'x-mark'" class="h-4 w-4" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="text-xs font-semibold text-muted">Câu {{ $i + 1 }} · {{ $isRight ? 'Đúng' : ($picked ? 'Sai' : 'Chưa trả lời') }}</span>
                            <span class="mt-0.5 block whitespace-pre-line font-medium">{{ $question->content }}</span>
                        </span>
                        <x-icon name="chevron-down" class="mt-1 h-4 w-4 shrink-0 transition" x-bind:class="open && 'rotate-180'" />
                    </button>

                    <div x-show="open" x-collapse>
                        <ul class="mt-4 space-y-2 pl-10">
                            @foreach ($question->answers as $j => $answer)
                                @php
                                    $isCorrect = $answer->is_correct;
                                    $isPicked = $picked === $answer->id;
                                @endphp
                                <li class="flex items-center gap-3 rounded-xl border px-3 py-2 text-sm
                                           {{ $isCorrect ? 'border-emerald-300 bg-emerald-50 dark:border-emerald-500/40 dark:bg-emerald-500/10' : ($isPicked ? 'border-rose-300 bg-rose-50 dark:border-rose-500/40 dark:bg-rose-500/10' : 'border-line dark:border-line-dark') }}">
                                    <span class="font-bold text-muted">{{ $letters[$j] }}.</span>
                                    <span class="flex-1">{{ $answer->content }}</span>
                                    @if ($isCorrect) <x-badge color="emerald" size="xs">Đáp án đúng</x-badge> @endif
                                    @if ($isPicked && ! $isCorrect) <x-badge color="rose" size="xs">Bạn chọn</x-badge> @endif
                                    @if ($isPicked && $isCorrect) <x-badge color="indigo" size="xs">Bạn chọn</x-badge> @endif
                                </li>
                            @endforeach
                        </ul>
                        @if ($question->explanation)
                            <div class="ml-10 mt-3 flex gap-2 rounded-xl bg-sky-50 p-3 text-sm text-sky-900 dark:bg-sky-500/10 dark:text-sky-200">
                                <x-icon name="information-circle" class="h-5 w-5 shrink-0" />
                                <p><strong>Giải thích:</strong> {{ $question->explanation }}</p>
                            </div>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    </div>

    <x-slot:sidebar>
        @include('learning.partials.curriculum', ['lesson' => $lesson])
    </x-slot:sidebar>
</x-learning-layout>
