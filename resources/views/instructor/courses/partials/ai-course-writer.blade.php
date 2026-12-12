{{--
    AI Course Writer ở bước 2 của course wizard.
    Từ tiêu đề và ý chính -> mô tả chi tiết, learning outcomes và requirements.
    Nút áp dụng phát sự kiện ai-course-content để form tự điền.
--}}
<div x-data="aiCourseWriter(@js(['url' => route('instructor.ai.course-content', $course)]))"
     class="flex flex-col gap-3 rounded-2xl bg-ai-gradient-soft p-4 ring-1 ring-violet-200/60 dark:ring-violet-500/20 sm:flex-row sm:items-center sm:justify-between">

    <div class="flex items-start gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-ai-gradient text-white">
            <x-icon name="sparkles" class="h-5 w-5" />
        </span>

        <div>
            <p class="flex items-center gap-2 font-semibold">
                {{ __('ai.writer.banner_title') }}
                <x-ai-badge size="xs" />
            </p>

            <p class="text-sm text-muted">
                {{ __('ai.writer.banner_description') }}
            </p>
        </div>
    </div>

    <button type="button"
            @click="open = true; $dispatch('open-modal', 'ai-course-writer')"
            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-ai-gradient px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:brightness-110">
        <x-icon name="sparkles" class="h-4 w-4" />
        {{ __('ai.writer.open_button') }}
    </button>

    <x-modal name="ai-course-writer" max-width="4xl">
        <div class="flex max-h-[85vh] flex-col">

            {{-- Modal header --}}
            <div class="flex items-center gap-3 border-b border-line px-6 py-4 dark:border-line-dark">
                <h2 class="flex flex-1 items-center gap-2 font-semibold">
                    {{ __('ai.writer.modal_title') }}
                    <x-ai-badge size="xs" />
                </h2>

                <button type="button"
                        @click="$dispatch('close-modal', 'ai-course-writer')"
                        class="rounded-lg p-1.5 text-muted hover:bg-slate-100 dark:hover:bg-slate-800"
                        aria-label="{{ __('ai.common.close') }}">
                    <x-icon name="x-mark" class="h-5 w-5" />
                </button>
            </div>

            {{-- Modal content --}}
            <div class="flex-1 space-y-5 overflow-y-auto px-6 py-5">

                {{-- Input --}}
                <div>
                    <p class="text-sm">
                        <span class="text-muted">{{ __('ai.writer.course_title_label') }}</span>
                        <strong>{{ $course->title }}</strong>
                    </p>

                    <label for="ai-key-points" class="form-label mt-3">
                        {{ __('ai.writer.key_points_label') }}
                    </label>

                    <textarea
                        id="ai-key-points"
                        x-model="keyPoints"
                        rows="4"
                        maxlength="3000"
                        class="form-control"
                        placeholder="{{ __('ai.writer.key_points_placeholder') }}"
                    ></textarea>
                </div>

                {{-- Error --}}
                <p x-show="error"
                   x-cloak
                   class="flex gap-2 rounded-xl bg-rose-50 p-3 text-sm text-rose-700 dark:bg-rose-500/10 dark:text-rose-300">
                    <x-icon name="exclamation-triangle" class="h-5 w-5 shrink-0" />
                    <span x-text="error"></span>
                </p>

                {{-- Loading skeleton --}}
                <div x-show="loading"
                     x-cloak
                     class="animate-pulse space-y-3"
                     aria-busy="true">
                    <div class="h-4 w-1/3 rounded bg-slate-200 dark:bg-slate-700"></div>
                    <div class="h-3 rounded bg-slate-200 dark:bg-slate-700"></div>
                    <div class="h-3 w-11/12 rounded bg-slate-200 dark:bg-slate-700"></div>
                    <div class="h-3 w-4/5 rounded bg-slate-200 dark:bg-slate-700"></div>
                    <div class="mt-4 h-24 rounded-xl bg-slate-100 dark:bg-slate-800"></div>
                </div>

                {{-- Preview --}}
                <template x-if="result && !loading">
                    <div class="space-y-5">

                        <div>
                            <h3 class="text-sm font-semibold">
                                {{ __('ai.writer.description_heading') }}
                            </h3>

                            <div
                                class="prose prose-sm prose-slate mt-2 max-w-none rounded-xl border border-line p-4 dark:prose-invert dark:border-line-dark"
                                x-html="result.description">
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">

                            {{-- Learning outcomes --}}
                            <div>
                                <h3 class="text-sm font-semibold">
                                    {{ __('ai.writer.learning_outcomes_heading') }}
                                </h3>

                                <ul class="mt-2 space-y-1.5 text-sm">
                                    <template x-for="item in result.what_you_learn">
                                        <li class="flex gap-2">
                                            <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-violet-500" />
                                            <span x-text="item"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>

                            {{-- Requirements --}}
                            <div>
                                <h3 class="text-sm font-semibold">
                                    {{ __('ai.writer.requirements_heading') }}
                                </h3>

                                <ul class="mt-2 space-y-1.5 text-sm">
                                    <template x-for="item in result.requirements">
                                        <li class="flex gap-2">
                                            <x-icon name="chevron-right" class="mt-0.5 h-4 w-4 shrink-0 text-violet-500" />
                                            <span x-text="item"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>

                        {{-- Suggestions for step 1 --}}
                        <div class="rounded-xl bg-slate-50 p-4 text-sm dark:bg-slate-900/40">
                            <p class="font-semibold">
                                {{ __('ai.writer.step_one_heading') }}
                            </p>

                            <p class="mt-2">
                                <span class="text-muted">
                                    {{ __('ai.writer.short_description_label') }}
                                </span>
                                <span x-text="result.short_description"></span>
                            </p>

                            <p class="mt-2">
                                <span class="text-muted">
                                    {{ __('ai.writer.seo_description_label') }}
                                </span>
                                <span x-text="result.meta_description"></span>
                            </p>

                            <button
                                type="button"
                                @click="navigator.clipboard.writeText(result.short_description); window.toast(@js(__('ai.writer.copied_short_description_toast')))"
                                class="mt-2 text-xs font-semibold text-violet-600 hover:underline">
                                {{ __('ai.writer.copy_short_description_button') }}
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Modal footer --}}
            <div class="flex flex-col-reverse gap-2 border-t border-line px-6 py-4 dark:border-line-dark sm:flex-row sm:items-center sm:justify-between">

                <p class="text-xs text-muted">
                    {{ __('ai.writer.disclaimer') }}
                </p>

                <div class="flex flex-col-reverse gap-2 sm:flex-row">

                    <button
                        type="button"
                        @click="generate()"
                        :disabled="loading"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-violet-300 px-4 py-2.5 text-sm font-semibold text-violet-700 hover:bg-violet-50 disabled:opacity-50 dark:border-violet-500/40 dark:text-violet-300 dark:hover:bg-violet-500/10">

                        <x-icon name="sparkles" class="h-4 w-4" />

                        <span x-text="loading
                            ? @js(__('ai.writer.loading_label'))
                            : (result
                                ? @js(__('ai.writer.regenerate_button'))
                                : @js(__('ai.writer.generate_button')))">
                        </span>
                    </button>

                    <button
                        type="button"
                        x-show="result"
                        x-cloak
                        @click="use(); $dispatch('close-modal', 'ai-course-writer')"
                        :disabled="loading"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-ai-gradient px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:brightness-110 disabled:opacity-50">

                        <x-icon name="check" class="h-5 w-5" />
                        {{ __('ai.writer.apply_button') }}
                    </button>
                </div>
            </div>
        </div>
    </x-modal>
</div>