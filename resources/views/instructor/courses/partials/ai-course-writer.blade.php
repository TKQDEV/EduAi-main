{{--
    "Viết bằng AI" ở bước 2 của wizard: từ tiêu đề + ý chính -> mô tả chi tiết, "Bạn sẽ học được gì", yêu cầu.
    Biến: $course. Bấm "Dùng nội dung này" -> phát sự kiện ai-course-content để form tự điền.
--}}
<div x-data="aiCourseWriter(@js(['url' => route('instructor.ai.course-content', $course)]))"
     class="flex flex-col gap-3 rounded-2xl bg-ai-gradient-soft p-4 ring-1 ring-violet-200/60 dark:ring-violet-500/20 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex items-start gap-3">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-ai-gradient text-white"><x-icon name="sparkles" class="h-5 w-5" /></span>
        <div>
            <p class="flex items-center gap-2 font-semibold">Viết nội dung bằng AI <x-ai-badge size="xs" /></p>
            <p class="text-sm text-muted">Nhập vài ý chính, AI soạn mô tả, mục “Bạn sẽ học được gì” và yêu cầu đầu vào để bạn chỉnh sửa.</p>
        </div>
    </div>
    <button type="button" @click="open = true; $dispatch('open-modal', 'ai-course-writer')"
            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-ai-gradient px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:brightness-110">
        <x-icon name="sparkles" class="h-4 w-4" /> Viết bằng AI
    </button>

    <x-modal name="ai-course-writer" max-width="4xl">
        <div class="flex max-h-[85vh] flex-col">
            <div class="flex items-center gap-3 border-b border-line px-6 py-4 dark:border-line-dark">
                <h2 class="flex flex-1 items-center gap-2 font-semibold">Viết nội dung khoá học <x-ai-badge size="xs" /></h2>
                <button type="button" @click="$dispatch('close-modal', 'ai-course-writer')" class="rounded-lg p-1.5 text-muted hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Đóng">
                    <x-icon name="x-mark" class="h-5 w-5" />
                </button>
            </div>

            <div class="flex-1 space-y-5 overflow-y-auto px-6 py-5">
                <div>
                    <p class="text-sm"><span class="text-muted">Tiêu đề:</span> <strong>{{ $course->title }}</strong></p>
                    <label for="ai-key-points" class="form-label mt-3">Ý chính của khoá học</label>
                    <textarea id="ai-key-points" x-model="keyPoints" rows="4" maxlength="3000" class="form-control"
                              placeholder="VD: dành cho người mới; học Laravel 12 từ cơ bản; làm dự án blog + REST API; triển khai lên VPS..."></textarea>
                </div>

                <p x-show="error" x-cloak class="flex gap-2 rounded-xl bg-rose-50 p-3 text-sm text-rose-700 dark:bg-rose-500/10 dark:text-rose-300">
                    <x-icon name="exclamation-triangle" class="h-5 w-5 shrink-0" /> <span x-text="error"></span>
                </p>

                {{-- Skeleton khi đang tạo --}}
                <div x-show="loading" x-cloak class="animate-pulse space-y-3" aria-busy="true">
                    <div class="h-4 w-1/3 rounded bg-slate-200 dark:bg-slate-700"></div>
                    <div class="h-3 rounded bg-slate-200 dark:bg-slate-700"></div>
                    <div class="h-3 w-11/12 rounded bg-slate-200 dark:bg-slate-700"></div>
                    <div class="h-3 w-4/5 rounded bg-slate-200 dark:bg-slate-700"></div>
                    <div class="mt-4 h-24 rounded-xl bg-slate-100 dark:bg-slate-800"></div>
                </div>

                {{-- Kết quả xem trước --}}
                <template x-if="result && !loading">
                    <div class="space-y-5">
                        <div>
                            <h3 class="text-sm font-semibold">Mô tả chi tiết</h3>
                            <div class="prose prose-sm prose-slate mt-2 max-w-none rounded-xl border border-line p-4 dark:prose-invert dark:border-line-dark" x-html="result.description"></div>
                        </div>
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <h3 class="text-sm font-semibold">Bạn sẽ học được gì</h3>
                                <ul class="mt-2 space-y-1.5 text-sm">
                                    <template x-for="item in result.what_you_learn"><li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-violet-500" /><span x-text="item"></span></li></template>
                                </ul>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold">Yêu cầu</h3>
                                <ul class="mt-2 space-y-1.5 text-sm">
                                    <template x-for="item in result.requirements"><li class="flex gap-2"><x-icon name="chevron-right" class="mt-0.5 h-4 w-4 shrink-0 text-violet-500" /><span x-text="item"></span></li></template>
                                </ul>
                            </div>
                        </div>
                        <div class="rounded-xl bg-slate-50 p-4 text-sm dark:bg-slate-900/40">
                            <p class="font-semibold">Gợi ý thêm cho bước 1</p>
                            <p class="mt-2"><span class="text-muted">Mô tả ngắn:</span> <span x-text="result.short_description"></span></p>
                            <p class="mt-2"><span class="text-muted">Mô tả SEO:</span> <span x-text="result.meta_description"></span></p>
                            <button type="button" @click="navigator.clipboard.writeText(result.short_description); window.toast('Đã sao chép mô tả ngắn')" class="mt-2 text-xs font-semibold text-violet-600 hover:underline">Sao chép mô tả ngắn</button>
                        </div>
                    </div>
                </template>
            </div>

            <div class="flex flex-col-reverse gap-2 border-t border-line px-6 py-4 dark:border-line-dark sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-muted">Nội dung do AI tạo: hãy đọc lại, chỉnh cho đúng khoá học của bạn.</p>
                <div class="flex flex-col-reverse gap-2 sm:flex-row">
                    <button type="button" @click="generate()" :disabled="loading"
                            class="inline-flex items-center justify-center gap-2 rounded-xl border border-violet-300 px-4 py-2.5 text-sm font-semibold text-violet-700 hover:bg-violet-50 disabled:opacity-50 dark:border-violet-500/40 dark:text-violet-300 dark:hover:bg-violet-500/10">
                        <x-icon :name="'sparkles'" class="h-4 w-4" /> <span x-text="loading ? 'Đang viết...' : (result ? 'Tạo lại' : 'Tạo nội dung')"></span>
                    </button>
                    <button type="button" x-show="result" x-cloak @click="use(); $dispatch('close-modal', 'ai-course-writer')" :disabled="loading"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-ai-gradient px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:brightness-110 disabled:opacity-50">
                        <x-icon name="check" class="h-5 w-5" /> Dùng nội dung này
                    </button>
                </div>
            </div>
        </div>
    </x-modal>
</div>
