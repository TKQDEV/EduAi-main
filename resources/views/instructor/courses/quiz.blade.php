{{-- Soạn câu hỏi cho bài trắc nghiệm --}}
@php
    $editingId = old('_question_id');
    $reopen = old('_form') === 'question';
    $oldInitial = $reopen ? ['answers' => array_values(old('answers', ['', ''])), 'correct' => (int) old('correct', 0)] : null;
@endphp
<x-dashboard-layout area="instructor" :title="'Trắc nghiệm: '.$lesson->title" :subtitle="$course->title">
    <x-slot:breadcrumb>
        <a href="{{ route('instructor.courses.edit', [$course, 3]) }}" class="inline-flex items-center gap-1 text-sm text-muted hover:text-primary-600">
            <x-icon name="arrow-left" class="h-4 w-4" /> Quay lại giáo trình
        </a>
    </x-slot:breadcrumb>
    <x-slot:actions>
        @if (ai_enabled() && ! $readonly)
            <button type="button" x-data @click="$dispatch('open-modal', 'ai-quiz')"
                    class="inline-flex items-center gap-2 rounded-xl bg-ai-gradient px-4 py-2 text-sm font-semibold text-white shadow-sm hover:brightness-110">
                <x-icon name="sparkles" class="h-4 w-4" />{{ __('ai.quiz.open') }}
            </button>
        @endif
        <x-badge color="violet" size="md">{{ $quiz->questions->count() }} câu hỏi</x-badge>
        <x-badge color="emerald" size="md">Điểm đạt {{ $quiz->pass_score }}%</x-badge>
        <x-badge color="gray" size="md">{{ $quiz->time_limit ? $quiz->time_limit.' phút' : 'Không giới hạn thời gian' }}</x-badge>
    </x-slot:actions>

    @if ($attemptsCount)
        <div class="mb-6 flex gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200">
            <x-icon name="information-circle" class="h-5 w-5 shrink-0" />
            <p>Đã có {{ $attemptsCount }} lượt làm bài. Sửa đáp án không làm thay đổi điểm của các lượt đã nộp.</p>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-5">
        {{-- Danh sách câu hỏi --}}
        <div class="lg:col-span-3">
            @if ($quiz->questions->isEmpty())
                <div class="card">
                    <x-empty-state icon="check-circle" title="Chưa có câu hỏi nào" description="Thêm câu hỏi đầu tiên ở khung bên cạnh. Mỗi câu cần 2–6 đáp án và đúng 1 đáp án đúng." />
                </div>
            @else
                @unless ($readonly)
                    <p class="mb-3 flex items-center gap-2 text-sm text-muted"><x-icon name="information-circle" class="h-4 w-4" /> Kéo <span class="font-mono">⋮⋮</span> để đổi thứ tự câu hỏi.</p>
                @endunless
                <ol class="space-y-4" x-data="sortableList(@js(route('instructor.questions.reorder', [$course, $lesson])), @js($readonly))">
                    @foreach ($quiz->questions as $question)
                        @php
                            $isEditing = $reopen && (int) $editingId === $question->id;
                            $initial = $isEditing ? $oldInitial : [
                                'answers' => $question->answers->pluck('content')->all(),
                                'correct' => (int) $question->answers->search(fn ($a) => $a->is_correct),
                            ];
                        @endphp
                        <li data-id="{{ $question->id }}" class="card p-5" x-data="{ editing: @js($isEditing) }" id="question-{{ $question->id }}">
                            <div x-show="!editing" class="flex gap-3">
                                @unless ($readonly)
                                    <span class="sort-handle cursor-grab select-none font-mono text-slate-400" aria-hidden="true" title="Kéo để sắp xếp">⋮⋮</span>
                                @endunless
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold"><span class="text-primary-600">Câu <span data-index>{{ $loop->iteration }}</span>.</span> {{ $question->content }}</p>
                                    <ul class="mt-3 grid gap-2 sm:grid-cols-2">
                                        @foreach ($question->answers as $answer)
                                            <li @class(['flex items-center gap-2 rounded-lg border px-3 py-2 text-sm',
                                                        'border-emerald-300 bg-emerald-50 font-medium text-emerald-800 dark:border-emerald-500/40 dark:bg-emerald-500/10 dark:text-emerald-200' => $answer->is_correct,
                                                        'border-line dark:border-line-dark' => ! $answer->is_correct])>
                                                <span class="font-semibold">{{ chr(65 + $loop->index) }}.</span> {{ $answer->content }}
                                                @if ($answer->is_correct) <x-icon name="check-circle" class="ml-auto h-4 w-4 shrink-0" /> @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                    @if ($question->explanation)
                                        <p class="mt-3 rounded-lg bg-slate-50 px-3 py-2 text-sm text-muted dark:bg-slate-900/40"><span class="font-semibold">Giải thích:</span> {{ $question->explanation }}</p>
                                    @endif
                                </div>
                                @unless ($readonly)
                                    <div class="flex shrink-0 flex-col gap-1">
                                        <button type="button" x-on:click="editing = true" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-primary-600 dark:hover:bg-slate-800" aria-label="Sửa câu {{ $loop->iteration }}">
                                            <x-icon name="pencil" class="h-4 w-4" />
                                        </button>
                                        <form method="POST" action="{{ route('instructor.questions.destroy', [$course, $lesson, $question]) }}"
                                              x-on:submit="if (!window.confirm('Xoá câu hỏi này?')) $event.preventDefault()">
                                            @csrf @method('DELETE')
                                            <button class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10" aria-label="Xoá câu {{ $loop->iteration }}">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                @endunless
                            </div>

                            @unless ($readonly)
                                <div x-show="editing" x-cloak>
                                    @include('instructor.courses.partials.question-form', [
                                        'action' => route('instructor.questions.update', [$course, $lesson, $question]),
                                        'method' => 'PUT',
                                        'question' => $question,
                                        'initial' => $initial,
                                        'showErrors' => $isEditing,
                                        'formId' => 'q'.$question->id,
                                    ])
                                </div>
                            @endunless
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>

        {{-- Thêm câu hỏi --}}
        <div class="lg:col-span-2">
            <div class="card p-5 lg:sticky lg:top-24">
                <h2 class="mb-4 font-semibold">Thêm câu hỏi mới</h2>
                @if ($readonly)
                    <p class="text-sm text-muted">Khoá học đang chờ duyệt nên không thể chỉnh sửa.</p>
                @else
                    @include('instructor.courses.partials.question-form', [
                        'action' => route('instructor.questions.store', [$course, $lesson]),
                        'method' => 'POST',
                        'question' => null,
                        'initial' => $reopen && ! $editingId ? $oldInitial : null,
                        'showErrors' => $reopen && ! $editingId,
                        'formId' => 'new',
                    ])
                @endif
                <p class="mt-4 border-t border-line pt-4 text-xs text-muted dark:border-line-dark">
                    Muốn đổi điểm đạt hoặc thời gian làm bài? Sửa bài học ở <a href="{{ route('instructor.courses.edit', [$course, 3]) }}" class="font-medium text-primary-600 hover:underline">trang giáo trình</a>.
                </p>
            </div>
        </div>
    </div>

    @if (ai_enabled() && ! $readonly)
        <div x-data="aiQuizGenerator(@js([
                'generateUrl' => route('instructor.ai.quiz.generate', [$course, $lesson]),
                'saveUrl' => route('instructor.ai.quiz.store', [$course, $lesson]),
            ]))">
            @include('instructor.courses.partials.ai-quiz-modal')
        </div>
    @endif
</x-dashboard-layout>
