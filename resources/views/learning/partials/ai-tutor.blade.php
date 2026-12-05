{{--
    Trợ lý học tập AI (tab "Trợ lý AI"). Desktop: hiển thị trong tab; mobile: mở dạng panel trượt từ nút nổi.
    Biến: $course, $lesson. Dùng biến Alpine "aiPanel" của khối tab cha.
--}}
<div x-data="aiChat(@js([
        'url' => route('learn.ai.chat', [$course, $lesson]),
        'historyUrl' => route('learn.ai.history', [$course, $lesson]),
        'storageKey' => 'ai-tutor:'.auth()->id().':'.$lesson->id,
    ]))">
    {{-- Nền mờ khi mở panel trên mobile --}}
    <div x-show="aiPanel" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-slate-900/60 lg:hidden" @click="aiPanel = false"></div>

    <div class="flex flex-col overflow-hidden rounded-2xl border border-line bg-white dark:border-line-dark dark:bg-surface-dark-card"
         :class="aiPanel ? 'max-lg:fixed max-lg:inset-y-0 max-lg:right-0 max-lg:z-50 max-lg:w-full max-lg:max-w-md max-lg:rounded-none max-lg:border-0 max-lg:shadow-2xl' : ''"
         @keydown.escape.window="aiPanel = false">
        {{-- Đầu khung chat --}}
        <div class="flex items-center gap-3 border-b border-line bg-ai-gradient-soft px-4 py-3 dark:border-line-dark">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-ai-gradient text-white shadow-sm">
                <x-icon name="sparkles" class="h-5 w-5" />
            </span>
            <div class="min-w-0 flex-1">
                <p class="flex items-center gap-2 font-semibold">Trợ lý học tập <x-ai-badge size="xs" /></p>
                <p class="truncate text-xs text-muted">Hỏi bất cứ điều gì về bài “{{ $lesson->title }}”</p>
            </div>
            <button type="button" x-show="messages.length" x-cloak @click="reset()" :disabled="busy"
                    class="rounded-lg px-2 py-1.5 text-xs font-medium text-muted hover:bg-white/70 hover:text-ink disabled:opacity-50 dark:hover:bg-slate-800 dark:hover:text-white" title="Bắt đầu cuộc trò chuyện mới">
                <x-icon name="plus" class="inline h-4 w-4" /> <span class="hidden sm:inline">Cuộc trò chuyện mới</span>
            </button>
            <button type="button" @click="aiPanel = false" class="rounded-lg p-1.5 text-muted hover:bg-white/70 lg:hidden" aria-label="Đóng trợ lý">
                <x-icon name="x-mark" class="h-5 w-5" />
            </button>
        </div>

        {{-- Tin nhắn --}}
        <div x-ref="messages" class="scrollbar-thin h-[26rem] flex-1 space-y-4 overflow-y-auto p-4 max-lg:max-h-none" aria-live="polite">
            <template x-if="!messages.length">
                <div class="flex h-full flex-col items-center justify-center text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-ai-gradient-soft text-violet-600 dark:text-violet-300">
                        <x-icon name="chat-bubble" class="h-7 w-7" />
                    </span>
                    <p class="mt-3 font-semibold">Xin chào! Mình có thể giúp gì cho bạn?</p>
                    <p class="mt-1 max-w-sm text-sm text-muted">Trợ lý chỉ trả lời trong phạm vi bài học này. Câu trả lời do AI tạo, có thể chưa chính xác hoàn toàn.</p>
                </div>
            </template>

            <template x-for="(msg, i) in messages" :key="i">
                <div class="flex gap-2.5" :class="msg.role === 'user' ? 'justify-end' : 'justify-start'">
                    <span x-show="msg.role === 'assistant'" class="mt-1 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ai-gradient text-white">
                        <x-icon name="sparkles" class="h-4 w-4" />
                    </span>
                    <div class="max-w-[85%] rounded-2xl px-4 py-2.5 text-sm leading-relaxed"
                         :class="msg.role === 'user'
                            ? 'rounded-br-md bg-primary-600 text-white'
                            : (msg.error ? 'rounded-bl-md bg-rose-50 text-rose-700 dark:bg-rose-500/10 dark:text-rose-300' : 'rounded-bl-md bg-slate-100 dark:bg-slate-800')">
                        {{-- Đang chờ chữ đầu tiên: hiệu ứng đang gõ --}}
                        <template x-if="msg.role === 'assistant' && !msg.content && typing">
                            <span class="flex items-center gap-1 py-1" aria-label="Trợ lý đang trả lời">
                                <span class="h-2 w-2 animate-bounce rounded-full bg-violet-500 [animation-delay:-0.3s]"></span>
                                <span class="h-2 w-2 animate-bounce rounded-full bg-violet-500 [animation-delay:-0.15s]"></span>
                                <span class="h-2 w-2 animate-bounce rounded-full bg-violet-500"></span>
                            </span>
                        </template>
                        <div class="ai-markdown prose prose-sm max-w-none break-words dark:prose-invert" :class="msg.role === 'user' && 'prose-invert'" x-html="msg.html"></div>
                    </div>
                </div>
            </template>
        </div>

        {{-- Câu hỏi gợi ý nhanh --}}
        <div class="flex flex-wrap gap-2 border-t border-line px-4 pt-3 dark:border-line-dark">
            @foreach (['Tóm tắt bài này', 'Giải thích lại dễ hiểu hơn', 'Cho tôi ví dụ'] as $suggestion)
                <button type="button" @click="ask(@js($suggestion))" :disabled="busy"
                        class="rounded-full border border-violet-200 bg-violet-50 px-3 py-1 text-xs font-medium text-violet-700 transition hover:bg-violet-100 disabled:opacity-50 dark:border-violet-500/30 dark:bg-violet-500/10 dark:text-violet-300">
                    {{ $suggestion }}
                </button>
            @endforeach
        </div>

        {{-- Ô nhập --}}
        <form @submit.prevent="send()" class="flex items-end gap-2 p-4">
            <label for="ai-tutor-input" class="sr-only">Câu hỏi cho trợ lý</label>
            <textarea id="ai-tutor-input" x-ref="input" x-model="input" rows="1" maxlength="1000"
                      @keydown.enter="if (!$event.shiftKey) { $event.preventDefault(); send(); }"
                      placeholder="Nhập câu hỏi... (Enter để gửi, Shift+Enter xuống dòng)"
                      class="form-control max-h-32 min-h-[2.75rem] flex-1 resize-none py-2.5"></textarea>
            <button type="submit" :disabled="busy || input.trim().length < 2"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-ai-gradient text-white shadow-sm transition hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-50" aria-label="Gửi câu hỏi">
                <x-icon name="paper-airplane" class="h-5 w-5" />
            </button>
        </form>
    </div>
</div>
