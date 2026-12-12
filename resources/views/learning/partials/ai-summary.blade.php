{{-- Tab "AI Summary": summary, key points, and interactive flashcards. Variables: $course, $lesson, $aiSummaryState --}}
<div x-data="aiSummary(@js([
    'url' => route('learn.ai.summary', [$course, $lesson]),
    'generateUrl' => route('learn.ai.summary.generate', [$course, $lesson]),
    'initial' => $aiSummaryState,
    'messages' => [
        'error' => __('ai.summary.error'),
        'networkError' => __('ai.messages.network_error'),
        'invalidResponse' => __('ai.messages.empty_response'),
    ],
]))">

    {{-- No summary yet --}}
    <div x-show="status === 'none' || status === 'failed'" class="rounded-2xl border border-dashed border-violet-300 bg-ai-gradient-soft p-8 text-center dark:border-violet-500/30">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-ai-gradient text-white shadow">
            <x-icon name="sparkles" class="h-7 w-7" />
        </span>

        <h3 class="mt-4 font-semibold">{{ __('ai.summary.heading') }}</h3>
        <p class="mx-auto mt-1 max-w-md text-sm text-muted">{{ __('ai.summary.description') }}</p>

        <p x-show="status === 'failed'" x-cloak class="mt-3 text-sm text-rose-600 dark:text-rose-400" x-text="message"></p>

        <button type="button" @click="generate()" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-ai-gradient px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:brightness-110">
            <x-icon name="sparkles" class="h-5 w-5" />
            <span x-text='status === "failed" ? @js(__('ai.summary.retry')) : @js(__('ai.summary.generate'))'></span>
        </button>
    </div>

    {{-- Not enough content --}}
    <div x-show="status === 'unavailable'" x-cloak>
        <x-empty-state
            compact
            icon="document-text"
            title="{{ __('ai.summary.unavailable_title') }}"
            description="{{ __('ai.summary.unavailable_description') }}"
        />
    </div>

    {{-- Generating: skeleton --}}
    <div
        x-show="status === 'pending'"
        x-cloak
        class="space-y-4"
        aria-busy="true"
        aria-label="{{ __('ai.summary.generating_aria') }}"
    >
        <p class="flex items-center gap-2 text-sm font-medium text-violet-600 dark:text-violet-300">
            <x-icon name="arrow-path" class="h-4 w-4 animate-spin" />
            {{ __('ai.summary.generating') }}
        </p>

        <div class="animate-pulse space-y-3 rounded-2xl border border-line p-6 dark:border-line-dark">
            <div class="h-4 w-1/3 rounded bg-slate-200 dark:bg-slate-700"></div>
            <div class="h-3 rounded bg-slate-200 dark:bg-slate-700"></div>
            <div class="h-3 w-11/12 rounded bg-slate-200 dark:bg-slate-700"></div>
            <div class="h-3 w-4/5 rounded bg-slate-200 dark:bg-slate-700"></div>
        </div>

        <div class="h-40 animate-pulse rounded-2xl bg-slate-100 dark:bg-slate-800"></div>
    </div>

    {{-- Summary result --}}
    <template x-if="status === 'ready' && summary">
        <div class="space-y-6">
            <div class="rounded-2xl border border-line p-6 dark:border-line-dark">
                <h3 class="flex items-center gap-2 font-semibold">
                    {{ __('ai.summary.summary_label') }}
                    <x-ai-badge size="xs" />
                </h3>

                <p class="mt-3 leading-relaxed text-slate-700 dark:text-slate-300" x-text="summary.summary"></p>

                <h4 class="mt-6 font-semibold">{{ __('ai.summary.key_points') }}</h4>

                <ul class="mt-3 space-y-2">
                    <template x-for="(point, i) in summary.key_points" :key="i">
                        <li class="flex gap-2 text-sm">
                            <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-violet-500" />
                            <span x-text="point"></span>
                        </li>
                    </template>
                </ul>
            </div>

            {{-- Flashcards --}}
            <div x-show="cards.length">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold">{{ __('ai.summary.flashcards') }}</h3>

                    <p class="text-sm text-muted">
                        <span x-text="card + 1"></span>/<span x-text="cards.length"></span>
                        · {{ __('ai.summary.flip_hint') }}
                    </p>
                </div>

                <button
                    type="button"
                    @click="flipped = !flipped"
                    @keydown.arrow-right.prevent="go(1)"
                    @keydown.arrow-left.prevent="go(-1)"
                    class="group mt-3 block h-52 w-full [perspective:1000px]"
                    :aria-label='flipped ? @js(__('ai.summary.aria_back')) : @js(__('ai.summary.aria_front'))'
                >
                    <div
                        class="relative h-full w-full transition-transform duration-500 [transform-style:preserve-3d]"
                        :class="flipped && '[transform:rotateY(180deg)]'"
                    >
                        {{-- Front --}}
                        <div class="absolute inset-0 flex flex-col items-center justify-center rounded-2xl bg-ai-gradient p-6 text-center text-white shadow-lg [backface-visibility:hidden]">
                            <span class="text-xs font-semibold uppercase tracking-wider text-white/70">
                                {{ __('ai.summary.question') }}
                            </span>

                            <p class="mt-2 text-lg font-semibold" x-text="cards[card]?.front"></p>
                        </div>

                        {{-- Back --}}
                        <div class="absolute inset-0 flex flex-col items-center justify-center rounded-2xl border border-violet-200 bg-white p-6 text-center shadow-lg [backface-visibility:hidden] [transform:rotateY(180deg)] dark:border-violet-500/30 dark:bg-surface-dark-card">
                            <span class="text-xs font-semibold uppercase tracking-wider text-violet-500">
                                {{ __('ai.summary.answer') }}
                            </span>

                            <p class="mt-2 text-base" x-text="cards[card]?.back"></p>
                        </div>
                    </div>
                </button>

                <div class="mt-4 flex justify-center gap-3">
                    <x-button
                        type="button"
                        variant="outline"
                        size="sm"
                        icon="chevron-left"
                        @click="go(-1)"
                    >
                        {{ __('ai.summary.previous') }}
                    </x-button>

                    <x-button
                        type="button"
                        variant="outline"
                        size="sm"
                        icon-right="chevron-right"
                        @click="go(1)"
                    >
                        {{ __('ai.summary.next') }}
                    </x-button>
                </div>
            </div>

            <p class="text-xs text-muted">{{ __('ai.summary.disclaimer') }}</p>
        </div>
    </template>
</div>