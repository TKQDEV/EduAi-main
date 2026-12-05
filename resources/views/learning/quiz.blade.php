{{-- Làm bài trắc nghiệm: từng câu một, thanh tiến độ, đồng hồ đếm ngược --}}
@php
    $questions = $quiz->questions->values();
    $letters = range('A', 'Z');
@endphp

<x-learning-layout :title="'Làm bài: '.$lesson->title" :course-title="$course->title" :progress="$progressPercent"
                   :back-url="route('learn.show', [$course, $lesson])">
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6"
         x-data="quizRunner(@js(['total' => $questions->count(), 'deadline' => $deadline?->toIso8601String(), 'storageKey' => 'quiz-attempt-'.$attempt->id]))"
         @keydown.window.arrow-right="go(current + 1)" @keydown.window.arrow-left="go(current - 1)">

        {{-- Đầu bài: tiến độ + đồng hồ --}}
        <div class="card sticky top-16 z-20 p-4">
            <div class="flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold">{{ $lesson->title }}</p>
                    <p class="text-xs text-muted">Đã trả lời <span x-text="answeredCount"></span>/{{ $questions->count() }} câu · Cần đạt {{ $quiz->pass_score }}%</p>
                </div>
                @if ($deadline)
                    <div class="flex items-center gap-2 rounded-xl px-3 py-1.5 font-mono text-lg font-bold tabular-nums"
                         :class="remaining <= 60 ? 'bg-rose-50 text-rose-600 animate-pulse dark:bg-rose-500/15' : 'bg-slate-100 dark:bg-slate-800'"
                         role="timer" aria-live="off" aria-label="Thời gian còn lại">
                        <x-icon name="clock" class="h-5 w-5" />
                        <span x-text="formatTime(remaining)"></span>
                    </div>
                @endif
            </div>
            <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800" role="progressbar" :aria-valuenow="percent" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full rounded-full bg-brand-gradient transition-all duration-300" :style="`width: ${percent}%`"></div>
            </div>

            {{-- Ô số câu: bấm để nhảy câu --}}
            <nav class="mt-3 flex flex-wrap gap-1.5" aria-label="Danh sách câu hỏi">
                @foreach ($questions as $i => $question)
                    <button type="button" @click="go({{ $i }})"
                            class="h-8 w-8 rounded-lg text-xs font-semibold transition"
                            :class="current === {{ $i }} ? 'bg-primary-600 text-white ring-2 ring-primary-300' : (isAnswered({{ $question->id }}) ? 'bg-primary-100 text-primary-700 dark:bg-primary-500/20 dark:text-primary-300' : 'bg-slate-100 text-slate-500 hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-400')"
                            :aria-current="current === {{ $i }} ? 'step' : null" aria-label="Câu {{ $i + 1 }}">{{ $i + 1 }}</button>
                @endforeach
            </nav>
        </div>

        <form x-ref="form" method="POST" action="{{ route('quiz.submit', [$course, $attempt]) }}" data-no-loading class="mt-6">
            @csrf
            @foreach ($questions as $i => $question)
                <fieldset x-show="current === {{ $i }}" @if ($i > 0) x-cloak @endif class="card p-6 sm:p-8"
                          x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                    <legend class="sr-only">Câu {{ $i + 1 }}</legend>
                    <p class="text-sm font-semibold text-primary-600 dark:text-primary-400">Câu {{ $i + 1 }}/{{ $questions->count() }}</p>
                    <h2 class="mt-2 whitespace-pre-line text-lg font-semibold leading-relaxed">{{ $question->content }}</h2>

                    <div class="mt-6 space-y-3">
                        @foreach ($question->answers as $j => $answer)
                            <label class="flex cursor-pointer items-center gap-4 rounded-xl border-2 p-4 transition"
                                   :class="answers[{{ $question->id }}] === {{ $answer->id }} ? 'border-primary-500 bg-primary-50 dark:bg-primary-500/10' : 'border-line hover:border-primary-200 dark:border-line-dark dark:hover:border-primary-500/40'">
                                <input type="radio" name="answers[{{ $question->id }}]" value="{{ $answer->id }}" class="sr-only"
                                       :checked="answers[{{ $question->id }}] === {{ $answer->id }}"
                                       @change="choose({{ $question->id }}, {{ $answer->id }})">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-sm font-bold"
                                      :class="answers[{{ $question->id }}] === {{ $answer->id }} ? 'bg-primary-600 text-white' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'">{{ $letters[$j] }}</span>
                                <span class="text-sm sm:text-base">{{ $answer->content }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            <div class="mt-6 flex items-center justify-between gap-3">
                <x-button type="button" variant="outline" icon="chevron-left" @click="go(current - 1)" ::disabled="current === 0">Câu trước</x-button>
                <div class="flex gap-2">
                    <x-button type="button" variant="outline" icon-right="chevron-right" @click="go(current + 1)" x-show="current < total - 1">Câu tiếp</x-button>
                    <x-button type="button" icon="check-circle" @click="submit()" ::disabled="submitting"
                              x-bind:class="current === total - 1 ? '' : 'hidden sm:inline-flex'">Nộp bài</x-button>
                </div>
            </div>
        </form>

        {{-- Xác nhận nộp khi còn câu chưa làm --}}
        <x-modal name="confirm-submit" max-width="md" title="Nộp bài?">
            <p class="text-muted">Bạn còn <strong class="text-ink dark:text-white" x-text="unanswered"></strong> câu chưa trả lời. Câu chưa trả lời được tính là sai.</p>
            <x-slot:footer>
                <x-button type="button" variant="outline" x-on:click="$dispatch('close-modal', 'confirm-submit')">Làm tiếp</x-button>
                <x-button type="button" x-on:click="submit(true)">Vẫn nộp bài</x-button>
            </x-slot:footer>
        </x-modal>
    </div>
</x-learning-layout>
