{{-- AI Course Advisor --}}
@php
    $siteName = setting('site_name', config('app.name'));
@endphp

<div
    x-data="aiAdvisor(@js([
        'url' => route('ai.advisor'),
        'resetUrl' => route('ai.advisor.reset'),
        'greeting' => __('ai.greeting', ['site' => $siteName]),
    ]))"
    class="fixed bottom-5 right-5 z-40"
    @keydown.escape.window="open = false"
    @open-ai-chat.window="openWith($event.detail)"
>
    {{-- Greeting teaser --}}
    <div
        x-show="teaser && !open"
        x-cloak
        x-transition
        class="absolute bottom-16 right-0 w-64 rounded-2xl rounded-br-md border border-line bg-white p-4 text-sm shadow-xl dark:border-line-dark dark:bg-surface-dark-card"
    >
        <button
            type="button"
            @click="dismissTeaser()"
            class="absolute right-2 top-2 rounded p-1 text-slate-400 hover:text-slate-600"
            aria-label="{{ __('ai.dismiss') }}"
        >
            <x-icon name="x-mark" class="h-4 w-4" />
        </button>

        <p class="pr-4 font-semibold text-ink dark:text-white">
            👋 {{ __('ai.teaser_title') }}
        </p>

        <p class="mt-1 text-slate-600 dark:text-slate-300">
            {{ __('ai.teaser_description') }}
        </p>

        <button
            type="button"
            @click="toggle()"
            class="mt-3 inline-flex items-center gap-1.5 rounded-lg bg-ai-gradient px-3 py-1.5 text-xs font-semibold text-white"
        >
            <x-icon name="sparkles" class="h-4 w-4" />
            {{ __('ai.teaser_action') }}
        </button>
    </div>

    {{-- Chat window --}}
    <div
        x-show="open"
        x-cloak
        x-transition.origin.bottom.right
        class="fixed inset-x-3 bottom-24 flex max-h-[75vh] flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-2xl dark:border-line-dark dark:bg-surface-dark-card sm:inset-x-auto sm:right-5 sm:w-[26rem]"
        role="dialog"
        aria-label="{{ __('ai.title') }}"
    >
        {{-- Header --}}
        <div class="flex items-center gap-3 bg-ai-gradient px-4 py-3 text-white">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/20">
                <x-icon name="sparkles" class="h-5 w-5" />
            </span>

            <div class="flex-1">
                <p class="font-semibold">
                    {{ __('ai.title') }} {{ $siteName }}
                </p>

                <p class="flex items-center gap-1.5 text-xs text-white/80">
                    <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                    {{ __('ai.online') }} · {{ __('ai.online_detail') }}
                </p>
            </div>

            <button
                type="button"
                @click="reset()"
                class="rounded-lg p-1.5 hover:bg-white/15"
                title="{{ __('ai.new_chat') }}"
                aria-label="{{ __('ai.new_chat') }}"
            >
                <x-icon name="arrow-path" class="h-5 w-5" />
            </button>

            <button
                type="button"
                @click="open = false"
                class="rounded-lg p-1.5 hover:bg-white/15"
                aria-label="{{ __('ai.close') }}"
            >
                <x-icon name="x-mark" class="h-5 w-5" />
            </button>
        </div>

        {{-- Messages --}}
        <div
            x-ref="messages"
            class="scrollbar-thin min-h-[18rem] flex-1 space-y-3 overflow-y-auto p-4"
            aria-live="polite"
        >
            <template x-for="(msg, i) in messages" :key="i">
                <div
                    class="flex items-end gap-2"
                    :class="msg.role === 'user' ? 'justify-end' : 'justify-start'"
                >
                    <span
                        x-show="msg.role !== 'user'"
                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ai-gradient text-white"
                    >
                        <x-icon name="sparkles" class="h-4 w-4" />
                    </span>

                    <div
                        class="ai-markdown prose prose-sm max-w-[80%] break-words rounded-2xl px-3.5 py-2 text-sm dark:prose-invert"
                        :class="msg.role === 'user'
                            ? 'prose-invert rounded-br-md bg-primary-600 text-white'
                            : (msg.error
                                ? 'rounded-bl-md bg-rose-50 text-rose-700'
                                : 'rounded-bl-md bg-slate-100 dark:bg-slate-800')"
                        x-html="msg.html"
                    ></div>
                </div>
            </template>

            {{-- AI typing indicator --}}
            <div
                x-show="busy"
                class="flex items-center gap-1 pl-9"
                aria-label="{{ __('ai.thinking') }}"
            >
                <span class="h-2 w-2 animate-bounce rounded-full bg-violet-500 [animation-delay:-0.3s]"></span>
                <span class="h-2 w-2 animate-bounce rounded-full bg-violet-500 [animation-delay:-0.15s]"></span>
                <span class="h-2 w-2 animate-bounce rounded-full bg-violet-500"></span>
            </div>
        </div>

        {{-- Suggested questions --}}
        <div
            x-show="messages.length <= 1"
            class="flex flex-wrap gap-2 px-4"
        >
            @foreach (__('ai.suggestions') as $suggestion)
                <button
                    type="button"
                    @click="ask(@js($suggestion))"
                    class="rounded-full border border-violet-200 bg-violet-50 px-3 py-1 text-xs font-medium text-violet-700 hover:bg-violet-100 dark:border-violet-500/30 dark:bg-violet-500/10 dark:text-violet-300"
                >
                    {{ $suggestion }}
                </button>
            @endforeach
        </div>

        {{-- Input --}}
        <form
            @submit.prevent="send()"
            class="flex items-end gap-2 p-3"
        >
            <label for="advisor-input" class="sr-only">
                {{ __('ai.message') }}
            </label>

            <textarea
                id="advisor-input"
                x-ref="input"
                x-model="input"
                rows="1"
                maxlength="1000"
                autocomplete="off"
                placeholder="{{ __('ai.placeholder') }} ({{ __('ai.enter_to_send') }})"
                @keydown.enter="if (!$event.shiftKey) {
                    $event.preventDefault();
                    send();
                }"
                class="form-control max-h-32 flex-1 resize-none py-2.5"
            ></textarea>

            <button
                type="submit"
                :disabled="busy || input.trim().length < 2"
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-ai-gradient text-white disabled:opacity-50"
                aria-label="{{ __('ai.send') }}"
            >
                <x-icon name="paper-airplane" class="h-5 w-5" />
            </button>
        </form>

        {{-- Disclaimer --}}
        <p class="px-4 pb-2 text-center text-[11px] text-slate-400">
            {{ __('ai.warning') }}
        </p>
    </div>

    {{-- Floating button --}}
    <button
        type="button"
        @click="toggle()"
        :aria-expanded="open.toString()"
        class="relative flex h-14 w-14 items-center justify-center rounded-full bg-ai-gradient text-white shadow-lg shadow-violet-500/30 transition hover:scale-105"
        aria-label="{{ __('ai.open_chat') }}"
    >
        <span
            x-show="!open"
            class="absolute inset-0 animate-ping rounded-full bg-violet-400/40 [animation-iteration-count:3]"
        ></span>

        <x-icon
            name="chat-bubble"
            class="relative h-7 w-7"
            x-show="!open"
        />

        <x-icon
            name="x-mark"
            class="h-7 w-7"
            x-show="open"
            x-cloak
        />

        <span class="absolute -top-1 -right-1 rounded-full bg-white px-1.5 text-[10px] font-bold text-violet-600 shadow">
            AI
        </span>
    </button>
</div>
