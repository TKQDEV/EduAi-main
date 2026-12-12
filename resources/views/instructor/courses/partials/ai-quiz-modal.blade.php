{{--
    AI Quiz Generator modal.
    Variables: $course, $lesson.
    Must remain inside x-data="aiQuizGenerator(...)".
--}}
<x-modal name="ai-quiz" max-width="4xl">
    <div class="flex max-h-[85vh] flex-col">
        <div class="flex items-center gap-3 border-b border-line px-6 py-4 dark:border-line-dark">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-ai-gradient text-white">
                <x-icon name="sparkles" class="h-5 w-5" />
            </span>

            <div class="flex-1">
                <h2 class="flex items-center gap-2 font-semibold">
                    {{ __('ai.quiz.title') }}
                    <x-ai-badge size="xs" />
                </h2>

                <p class="text-xs text-muted">
                    {{ __('ai.quiz.chapter_source', ['section' => $lesson->section->title]) }}
                </p>
            </div>

            <button type="button"
                    @click="$dispatch('close-modal', 'ai-quiz')"
                    class="rounded-lg p-1.5 text-muted hover:bg-slate-100 dark:hover:bg-slate-800"
                    aria-label="{{ __('ai.common.close') }}">
                <x-icon name="x-mark" class="h-5 w-5" />
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-6 py-5">
            {{-- Error --}}
            <p x-show="error" x-cloak
               class="mb-4 flex gap-2 rounded-xl bg-rose-50 p-3 text-sm text-rose-700 dark:bg-rose-500/10 dark:text-rose-300">
                <x-icon name="exclamation-triangle" class="h-5 w-5 shrink-0" />
                <span x-text="error"></span>
            </p>

            {{-- Step 1: Options --}}
            <div x-show="step === 'form'" class="space-y-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    {{-- Question count --}}
                    <div>
                        <label for="ai-quiz-count" class="form-label">
                            {{ __('ai.quiz.question_count') }}:
                            <span class="font-bold text-violet-600" x-text="count"></span>
                        </label>

                        <input id="ai-quiz-count"
                               type="range"
                               min="5"
                               max="20"
                               x-model="count"
                               class="w-full accent-violet-600">

                        <div class="flex justify-between text-xs text-muted">
                            <span>5</span>
                            <span>20</span>
                        </div>
                    </div>

                    {{-- Difficulty --}}
                    <div>
                        <span class="form-label">
                            {{ __('ai.quiz.difficulty') }}
                        </span>

                        <div class="grid grid-cols-3 gap-2"
                             role="radiogroup"
                             aria-label="{{ __('ai.quiz.difficulty') }}">

                            @foreach ([
                                'easy' => __('ai.quiz.difficulty_easy'),
                                'medium' => __('ai.quiz.difficulty_medium'),
                                'hard' => __('ai.quiz.difficulty_hard'),
                            ] as $value => $label)
                                <button type="button"
                                        role="radio"
                                        @click="difficulty = '{{ $value }}'"
                                        :aria-checked="(difficulty === '{{ $value }}').toString()"
                                        class="rounded-xl border px-3 py-2 text-sm font-medium transition"
                                        :class="difficulty === '{{ $value }}'
                                            ? 'border-violet-500 bg-violet-50 text-violet-700 dark:bg-violet-500/15 dark:text-violet-200'
                                            : 'border-line hover:border-violet-300 dark:border-line-dark'">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Additional notes --}}
                <div>
                    <label for="ai-quiz-notes" class="form-label">
                        {{ __('ai.quiz.notes_label') }}
                        <span class="font-normal text-muted">
                            {{ __('ai.quiz.optional') }}
                        </span>
                    </label>

                    <textarea id="ai-quiz-notes"
                              x-model="notes"
                              rows="4"
                              maxlength="5000"
                              class="form-control"
                              placeholder="{{ __('ai.quiz.notes_placeholder') }}"></textarea>
                </div>
            </div>

            {{-- Step 2: Loading skeleton --}}
            <div x-show="step === 'loading'"
                 x-cloak
                 class="space-y-4"
                 aria-busy="true">

                <p class="flex items-center gap-2 text-sm font-medium text-violet-600 dark:text-violet-300">
                    <x-icon name="arrow-path" class="h-4 w-4 animate-spin" />
                    {{ __('ai.quiz.loading_detail') }}
                </p>

                @for ($i = 0; $i < 3; $i++)
                    <div class="animate-pulse space-y-3 rounded-2xl border border-line p-5 dark:border-line-dark">
                        <div class="h-4 w-3/4 rounded bg-slate-200 dark:bg-slate-700"></div>

                        <div class="grid gap-2 sm:grid-cols-2">
                            @for ($j = 0; $j < 4; $j++)
                                <div class="h-9 rounded-lg bg-slate-100 dark:bg-slate-800"></div>
                            @endfor
                        </div>
                    </div>
                @endfor
            </div>

            {{-- Step 3: Preview and edit --}}
            <div x-show="step === 'preview'"
                 x-cloak
                 class="space-y-4">

                <p class="text-sm text-muted">
                    {{ __('ai.quiz.preview_instruction') }}
                </p>

                <template x-for="(q, qi) in questions" :key="qi">
                    <div class="rounded-2xl border p-4 transition"
                         :class="q.include
                            ? 'border-line dark:border-line-dark'
                            : 'border-dashed border-slate-300 opacity-50 dark:border-slate-700'">

                        <div class="flex items-start gap-3">
                            <input type="checkbox"
                                   x-model="q.include"
                                   class="mt-2.5 rounded border-slate-300 text-violet-600 focus:ring-violet-500"
                                   :aria-label="@js(__('ai.quiz.include_question')).replace(':number', qi + 1)">

                            <div class="min-w-0 flex-1 space-y-3">
                                {{-- Question --}}
                                <label class="block">
                                    <span class="text-xs font-semibold text-violet-600"
                                          x-text="@js(__('ai.quiz.question_number')).replace(':number', qi + 1)">
                                    </span>

                                    <textarea x-model="q.question"
                                              rows="2"
                                              maxlength="2000"
                                              class="form-control mt-1 text-sm font-medium"></textarea>
                                </label>

                                {{-- Answers --}}
                                <div class="grid gap-2 sm:grid-cols-2">
                                    <template x-for="(answer, ai) in q.answers" :key="ai">
                                        <label class="flex items-center gap-2 rounded-lg border px-2 py-1.5"
                                               :class="q.correct_index === ai
                                                   ? 'border-emerald-400 bg-emerald-50 dark:border-emerald-500/50 dark:bg-emerald-500/10'
                                                   : 'border-line dark:border-line-dark'">

                                            <input type="radio"
                                                   :name="'correct-' + qi"
                                                   :checked="q.correct_index === ai"
                                                   @change="q.correct_index = ai"
                                                   class="border-slate-300 text-emerald-600 focus:ring-emerald-500"
                                                   :aria-label="@js(__('ai.quiz.correct_answer_aria')).replace(':letter', String.fromCharCode(65 + ai))">

                                            <span class="text-xs font-semibold"
                                                  x-text="String.fromCharCode(65 + ai) + '.'">
                                            </span>

                                            <input type="text"
                                                   x-model="q.answers[ai]"
                                                   maxlength="255"
                                                   class="min-w-0 flex-1 border-0 bg-transparent p-0 text-sm focus:ring-0">
                                        </label>
                                    </template>
                                </div>

                                {{-- Explanation --}}
                                <label class="block">
                                    <span class="text-xs text-muted">
                                        {{ __('ai.quiz.explanation') }}
                                    </span>

                                    <textarea x-model="q.explanation"
                                              rows="2"
                                              maxlength="2000"
                                              class="form-control mt-1 text-sm"></textarea>
                                </label>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Footer --}}
        <div class="flex flex-col-reverse gap-2 border-t border-line px-6 py-4 dark:border-line-dark sm:flex-row sm:items-center sm:justify-between">

            <p class="text-xs text-muted">
                {{ __('ai.quiz.disclaimer') }}
            </p>

            <div class="flex flex-col-reverse gap-2 sm:flex-row">

                {{-- Generate --}}
                <template x-if="step === 'form'">
                    <button type="button"
                            @click="generate()"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-ai-gradient px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:brightness-110">
                        <x-icon name="sparkles" class="h-5 w-5" />
                        {{ __('ai.quiz.generate') }}
                    </button>
                </template>

                {{-- Preview actions --}}
                <template x-if="step === 'preview'">
                    <div class="flex flex-col-reverse gap-2 sm:flex-row">

                        <x-button type="button"
                                  variant="outline"
                                  icon="arrow-path"
                                  @click="generate()"
                                  ::disabled="saving">
                            {{ __('ai.quiz.regenerate') }}
                        </x-button>

                        <x-button type="button"
                                  variant="ghost"
                                  @click="step = 'form'"
                                  ::disabled="saving">
                            {{ __('ai.quiz.change_options') }}
                        </x-button>

                        <button type="button"
                                @click="save()"
                                :disabled="saving || !selected.length"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-ai-gradient px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:brightness-110 disabled:opacity-50">

                            <x-icon name="check" class="h-5 w-5" />

                            <span x-text="saving
                                ? @js(__('ai.quiz.saving'))
                                : @js(__('ai.quiz.use_selected')).replace(':count', selected.length)">
                            </span>
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>
</x-modal>
