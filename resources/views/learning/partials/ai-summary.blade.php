{{-- Tab "Tóm tắt AI": tóm tắt, ý chính và flashcard lật được. Biến: $course, $lesson, $aiSummaryState --}}
<div x-data="aiSummary(@js([
        'url' => route('learn.ai.summary', [$course, $lesson]),
        'generateUrl' => route('learn.ai.summary.generate', [$course, $lesson]),
        'initial' => $aiSummaryState,
    ]))">

    {{-- Chưa có tóm tắt --}}
    <div x-show="status === 'none' || status === 'failed'" class="rounded-2xl border border-dashed border-violet-300 bg-ai-gradient-soft p-8 text-center dark:border-violet-500/30">
        <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-ai-gradient text-white shadow"><x-icon name="sparkles" class="h-7 w-7" /></span>
        <h3 class="mt-4 font-semibold">Tóm tắt bài học bằng AI</h3>
        <p class="mx-auto mt-1 max-w-md text-sm text-muted">AI đọc nội dung và transcript bài học, tạo bản tóm tắt, các ý chính và bộ flashcard để bạn ôn tập nhanh.</p>
        <p x-show="status === 'failed'" x-cloak class="mt-3 text-sm text-rose-600 dark:text-rose-400" x-text="message"></p>
        <button type="button" @click="generate()" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-ai-gradient px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:brightness-110">
            <x-icon name="sparkles" class="h-5 w-5" /> <span x-text="status === 'failed' ? 'Thử lại' : 'Tạo tóm tắt'"></span>
        </button>
    </div>

    {{-- Không đủ nội dung --}}
    <div x-show="status === 'unavailable'" x-cloak>
        <x-empty-state compact icon="document-text" title="Chưa thể tóm tắt" description="Bài học chưa có đủ nội dung văn bản hoặc transcript để AI tóm tắt." />
    </div>

    {{-- Đang tạo: skeleton --}}
    <div x-show="status === 'pending'" x-cloak class="space-y-4" aria-busy="true" aria-label="Đang tạo tóm tắt">
        <p class="flex items-center gap-2 text-sm font-medium text-violet-600 dark:text-violet-300">
            <x-icon name="arrow-path" class="h-4 w-4 animate-spin" /> AI đang đọc bài học và tạo tóm tắt, vui lòng chờ trong giây lát...
        </p>
        <div class="animate-pulse space-y-3 rounded-2xl border border-line p-6 dark:border-line-dark">
            <div class="h-4 w-1/3 rounded bg-slate-200 dark:bg-slate-700"></div>
            <div class="h-3 rounded bg-slate-200 dark:bg-slate-700"></div>
            <div class="h-3 w-11/12 rounded bg-slate-200 dark:bg-slate-700"></div>
            <div class="h-3 w-4/5 rounded bg-slate-200 dark:bg-slate-700"></div>
        </div>
        <div class="h-40 animate-pulse rounded-2xl bg-slate-100 dark:bg-slate-800"></div>
    </div>

    {{-- Kết quả --}}
    <template x-if="status === 'ready' && summary">
        <div class="space-y-6">
            <div class="rounded-2xl border border-line p-6 dark:border-line-dark">
                <h3 class="flex items-center gap-2 font-semibold">Tóm tắt <x-ai-badge size="xs" /></h3>
                <p class="mt-3 leading-relaxed text-slate-700 dark:text-slate-300" x-text="summary.summary"></p>

                <h4 class="mt-6 font-semibold">Ý chính</h4>
                <ul class="mt-3 space-y-2">
                    <template x-for="(point, i) in summary.key_points" :key="i">
                        <li class="flex gap-2 text-sm"><x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-violet-500" /> <span x-text="point"></span></li>
                    </template>
                </ul>
            </div>

            <div x-show="cards.length">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold">Flashcard ôn tập</h3>
                    <p class="text-sm text-muted"><span x-text="card + 1"></span>/<span x-text="cards.length"></span> · Bấm thẻ để lật</p>
                </div>

                <button type="button" @click="flipped = !flipped" @keydown.arrow-right.prevent="go(1)" @keydown.arrow-left.prevent="go(-1)"
                        class="group mt-3 block h-52 w-full [perspective:1000px]" :aria-label="flipped ? 'Mặt sau thẻ, bấm để lật lại' : 'Mặt trước thẻ, bấm để xem đáp án'">
                    <div class="relative h-full w-full transition-transform duration-500 [transform-style:preserve-3d]" :class="flipped && '[transform:rotateY(180deg)]'">
                        <div class="absolute inset-0 flex flex-col items-center justify-center rounded-2xl bg-ai-gradient p-6 text-center text-white shadow-lg [backface-visibility:hidden]">
                            <span class="text-xs font-semibold uppercase tracking-wider text-white/70">Câu hỏi</span>
                            <p class="mt-2 text-lg font-semibold" x-text="cards[card]?.front"></p>
                        </div>
                        <div class="absolute inset-0 flex flex-col items-center justify-center rounded-2xl border border-violet-200 bg-white p-6 text-center shadow-lg [backface-visibility:hidden] [transform:rotateY(180deg)] dark:border-violet-500/30 dark:bg-surface-dark-card">
                            <span class="text-xs font-semibold uppercase tracking-wider text-violet-500">Đáp án</span>
                            <p class="mt-2 text-base" x-text="cards[card]?.back"></p>
                        </div>
                    </div>
                </button>

                <div class="mt-4 flex justify-center gap-3">
                    <x-button type="button" variant="outline" size="sm" icon="chevron-left" @click="go(-1)">Trước</x-button>
                    <x-button type="button" variant="outline" size="sm" icon-right="chevron-right" @click="go(1)">Tiếp</x-button>
                </div>
            </div>

            <p class="text-xs text-muted">Nội dung do AI tạo từ bài học, có thể chưa chính xác hoàn toàn. Hãy đối chiếu với bài giảng.</p>
        </div>
    </template>
</div>
