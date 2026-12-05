{{-- Chatbot trò chuyện với AI (góc phải trang chủ): hỏi đáp học tập, hướng dẫn dùng nền tảng, tư vấn khoá học thật đang bán (tool SearchCourses). --}}
@php($siteName = setting('site_name', config('app.name')))
<div x-data="aiAdvisor(@js([
        'url' => route('ai.advisor'),
        'resetUrl' => route('ai.advisor.reset'),
        'greeting' => 'Xin chào 👋 Mình là **Trợ lý AI '.$siteName.'**. Bạn có thể hỏi mình bất cứ điều gì về học tập: giải thích kiến thức, lộ trình học, cách dùng nền tảng hay gợi ý khoá học phù hợp. Hôm nay bạn muốn tìm hiểu gì?',
    ]))" class="fixed bottom-5 right-5 z-40" @keydown.escape.window="open = false" @open-ai-chat.window="openWith($event.detail)">

    {{-- Bong bóng chào khi vừa vào trang chủ (ẩn sau khi người dùng đóng / mở chat) --}}
    <div x-show="teaser && !open" x-cloak x-transition
         class="absolute bottom-16 right-0 w-64 rounded-2xl rounded-br-md border border-line bg-white p-4 text-sm shadow-xl dark:border-line-dark dark:bg-surface-dark-card">
        <button type="button" @click="dismissTeaser()" class="absolute right-2 top-2 rounded p-1 text-slate-400 hover:text-slate-600" aria-label="Ẩn lời chào"><x-icon name="x-mark" class="h-4 w-4" /></button>
        <p class="pr-4 font-semibold text-ink dark:text-white">Xin chào 👋</p>
        <p class="mt-1 text-slate-600 dark:text-slate-300">Mình là trợ lý AI. Bạn cần tư vấn khoá học hay muốn hỏi gì không?</p>
        <button type="button" @click="toggle()" class="mt-3 inline-flex items-center gap-1.5 rounded-lg bg-ai-gradient px-3 py-1.5 text-xs font-semibold text-white">
            <x-icon name="sparkles" class="h-4 w-4" /> Trò chuyện ngay
        </button>
    </div>

    {{-- Khung chat --}}
    <div x-show="open" x-cloak x-transition.origin.bottom.right
         class="fixed inset-x-3 bottom-24 flex max-h-[75vh] flex-col overflow-hidden rounded-2xl border border-line bg-white shadow-2xl dark:border-line-dark dark:bg-surface-dark-card sm:inset-x-auto sm:right-5 sm:w-[26rem]"
         role="dialog" aria-label="Trò chuyện với trợ lý AI">
        <div class="flex items-center gap-3 bg-ai-gradient px-4 py-3 text-white">
            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/20"><x-icon name="sparkles" class="h-5 w-5" /></span>
            <div class="flex-1">
                <p class="font-semibold">Trợ lý AI {{ $siteName }}</p>
                <p class="flex items-center gap-1.5 text-xs text-white/80"><span class="h-2 w-2 rounded-full bg-emerald-300"></span> Đang trực tuyến · trả lời trong vài giây</p>
            </div>
            <button type="button" @click="reset()" class="rounded-lg p-1.5 hover:bg-white/15" title="Cuộc trò chuyện mới" aria-label="Cuộc trò chuyện mới"><x-icon name="arrow-path" class="h-5 w-5" /></button>
            <button type="button" @click="open = false" class="rounded-lg p-1.5 hover:bg-white/15" aria-label="Đóng"><x-icon name="x-mark" class="h-5 w-5" /></button>
        </div>

        <div x-ref="messages" class="scrollbar-thin min-h-[18rem] flex-1 space-y-3 overflow-y-auto p-4" aria-live="polite">
            <template x-for="(msg, i) in messages" :key="i">
                <div class="flex items-end gap-2" :class="msg.role === 'user' ? 'justify-end' : 'justify-start'">
                    <span x-show="msg.role !== 'user'" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ai-gradient text-white"><x-icon name="sparkles" class="h-4 w-4" /></span>
                    <div class="ai-markdown prose prose-sm max-w-[80%] break-words rounded-2xl px-3.5 py-2 text-sm dark:prose-invert"
                         :class="msg.role === 'user' ? 'prose-invert rounded-br-md bg-primary-600 text-white' : (msg.error ? 'rounded-bl-md bg-rose-50 text-rose-700' : 'rounded-bl-md bg-slate-100 dark:bg-slate-800')"
                         x-html="msg.html"></div>
                </div>
            </template>
            <div x-show="busy" class="flex items-center gap-1 pl-9" aria-label="Đang trả lời">
                <span class="h-2 w-2 animate-bounce rounded-full bg-violet-500 [animation-delay:-0.3s]"></span>
                <span class="h-2 w-2 animate-bounce rounded-full bg-violet-500 [animation-delay:-0.15s]"></span>
                <span class="h-2 w-2 animate-bounce rounded-full bg-violet-500"></span>
            </div>
        </div>

        <div x-show="messages.length <= 1" class="flex flex-wrap gap-2 px-4">
            @foreach (['Mình mới bắt đầu học lập trình, nên học gì?', 'Giải thích API là gì cho người mới', 'Khoá nào học thiết kế miễn phí?', 'Làm sao để nhận chứng chỉ?'] as $suggestion)
                <button type="button" @click="ask(@js($suggestion))" class="rounded-full border border-violet-200 bg-violet-50 px-3 py-1 text-xs font-medium text-violet-700 hover:bg-violet-100 dark:border-violet-500/30 dark:bg-violet-500/10 dark:text-violet-300">{{ $suggestion }}</button>
            @endforeach
        </div>

        <form @submit.prevent="send()" class="flex items-end gap-2 p-3">
            <label for="advisor-input" class="sr-only">Tin nhắn</label>
            <textarea id="advisor-input" x-ref="input" x-model="input" rows="1" maxlength="1000" autocomplete="off" placeholder="Nhập tin nhắn... (Enter để gửi)"
                      @keydown.enter="if (!$event.shiftKey) { $event.preventDefault(); send(); }"
                      class="form-control max-h-32 flex-1 resize-none py-2.5"></textarea>
            <button type="submit" :disabled="busy || input.trim().length < 2" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-ai-gradient text-white disabled:opacity-50" aria-label="Gửi">
                <x-icon name="paper-airplane" class="h-5 w-5" />
            </button>
        </form>
        <p class="px-4 pb-2 text-center text-[11px] text-slate-400">AI có thể nhầm lẫn, hãy kiểm tra lại thông tin quan trọng.</p>
    </div>

    {{-- Nút mở --}}
    <button type="button" @click="toggle()" :aria-expanded="open.toString()"
            class="relative flex h-14 w-14 items-center justify-center rounded-full bg-ai-gradient text-white shadow-lg shadow-violet-500/30 transition hover:scale-105"
            aria-label="Mở trò chuyện với trợ lý AI">
        <span x-show="!open" class="absolute inset-0 animate-ping rounded-full bg-violet-400/40 [animation-iteration-count:3]"></span>
        <x-icon name="chat-bubble" class="relative h-7 w-7" x-show="!open" />
        <x-icon name="x-mark" class="h-7 w-7" x-show="open" x-cloak />
        <span class="absolute -top-1 -right-1 rounded-full bg-white px-1.5 text-[10px] font-bold text-violet-600 shadow">AI</span>
    </button>
</div>
