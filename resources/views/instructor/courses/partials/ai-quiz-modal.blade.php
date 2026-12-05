{{--
    Modal "Tạo câu hỏi bằng AI": chọn số câu + độ khó -> skeleton -> xem trước, sửa, bỏ chọn -> lưu.
    Biến: $course, $lesson. Phải nằm trong phạm vi x-data="aiQuizGenerator(...)".
--}}
<x-modal name="ai-quiz" max-width="4xl">
    <div class="flex max-h-[85vh] flex-col">
        <div class="flex items-center gap-3 border-b border-line px-6 py-4 dark:border-line-dark">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-ai-gradient text-white"><x-icon name="sparkles" class="h-5 w-5" /></span>
            <div class="flex-1">
                <h2 class="flex items-center gap-2 font-semibold">Tạo câu hỏi bằng AI <x-ai-badge size="xs" /></h2>
                <p class="text-xs text-muted">Nguồn: nội dung + transcript các bài trong chương “{{ $lesson->section->title }}”</p>
            </div>
            <button type="button" @click="$dispatch('close-modal', 'ai-quiz')" class="rounded-lg p-1.5 text-muted hover:bg-slate-100 dark:hover:bg-slate-800" aria-label="Đóng">
                <x-icon name="x-mark" class="h-5 w-5" />
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-6 py-5">
            <p x-show="error" x-cloak class="mb-4 flex gap-2 rounded-xl bg-rose-50 p-3 text-sm text-rose-700 dark:bg-rose-500/10 dark:text-rose-300">
                <x-icon name="exclamation-triangle" class="h-5 w-5 shrink-0" /> <span x-text="error"></span>
            </p>

            {{-- Bước 1: tuỳ chọn --}}
            <div x-show="step === 'form'" class="space-y-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="ai-quiz-count" class="form-label">Số câu hỏi: <span class="font-bold text-violet-600" x-text="count"></span></label>
                        <input id="ai-quiz-count" type="range" min="5" max="20" x-model="count" class="w-full accent-violet-600">
                        <div class="flex justify-between text-xs text-muted"><span>5</span><span>20</span></div>
                    </div>
                    <div>
                        <span class="form-label">Độ khó</span>
                        <div class="grid grid-cols-3 gap-2" role="radiogroup" aria-label="Độ khó">
                            @foreach (['easy' => 'Dễ', 'medium' => 'Trung bình', 'hard' => 'Khó'] as $value => $label)
                                <button type="button" role="radio" @click="difficulty = '{{ $value }}'" :aria-checked="(difficulty === '{{ $value }}').toString()"
                                        class="rounded-xl border px-3 py-2 text-sm font-medium transition"
                                        :class="difficulty === '{{ $value }}' ? 'border-violet-500 bg-violet-50 text-violet-700 dark:bg-violet-500/15 dark:text-violet-200' : 'border-line hover:border-violet-300 dark:border-line-dark'">{{ $label }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div>
                    <label for="ai-quiz-notes" class="form-label">Ghi chú thêm / nội dung tham khảo <span class="font-normal text-muted">(không bắt buộc)</span></label>
                    <textarea id="ai-quiz-notes" x-model="notes" rows="4" maxlength="5000" class="form-control"
                              placeholder="VD: tập trung vào phần Eloquent relationships; hoặc dán nội dung bài giảng nếu các bài chưa có mô tả / transcript."></textarea>
                </div>
            </div>

            {{-- Bước 2: đang tạo (skeleton) --}}
            <div x-show="step === 'loading'" x-cloak class="space-y-4" aria-busy="true">
                <p class="flex items-center gap-2 text-sm font-medium text-violet-600 dark:text-violet-300"><x-icon name="arrow-path" class="h-4 w-4 animate-spin" /> AI đang soạn câu hỏi, thường mất 10–30 giây...</p>
                @for ($i = 0; $i < 3; $i++)
                    <div class="animate-pulse space-y-3 rounded-2xl border border-line p-5 dark:border-line-dark">
                        <div class="h-4 w-3/4 rounded bg-slate-200 dark:bg-slate-700"></div>
                        <div class="grid gap-2 sm:grid-cols-2">
                            @for ($j = 0; $j < 4; $j++) <div class="h-9 rounded-lg bg-slate-100 dark:bg-slate-800"></div> @endfor
                        </div>
                    </div>
                @endfor
            </div>

            {{-- Bước 3: xem trước + chỉnh sửa --}}
            <div x-show="step === 'preview'" x-cloak class="space-y-4">
                <p class="text-sm text-muted">Kiểm tra lại từng câu: sửa trực tiếp nội dung, chọn đáp án đúng, bỏ tích các câu không muốn dùng.</p>
                <template x-for="(q, qi) in questions" :key="qi">
                    <div class="rounded-2xl border p-4 transition" :class="q.include ? 'border-line dark:border-line-dark' : 'border-dashed border-slate-300 opacity-50 dark:border-slate-700'">
                        <div class="flex items-start gap-3">
                            <input type="checkbox" x-model="q.include" class="mt-2.5 rounded border-slate-300 text-violet-600 focus:ring-violet-500" :aria-label="'Dùng câu ' + (qi + 1)">
                            <div class="min-w-0 flex-1 space-y-3">
                                <label class="block">
                                    <span class="text-xs font-semibold text-violet-600">Câu <span x-text="qi + 1"></span></span>
                                    <textarea x-model="q.question" rows="2" maxlength="2000" class="form-control mt-1 text-sm font-medium"></textarea>
                                </label>
                                <div class="grid gap-2 sm:grid-cols-2">
                                    <template x-for="(answer, ai) in q.answers" :key="ai">
                                        <label class="flex items-center gap-2 rounded-lg border px-2 py-1.5"
                                               :class="q.correct_index === ai ? 'border-emerald-400 bg-emerald-50 dark:border-emerald-500/50 dark:bg-emerald-500/10' : 'border-line dark:border-line-dark'">
                                            <input type="radio" :name="'correct-' + qi" :checked="q.correct_index === ai" @change="q.correct_index = ai"
                                                   class="border-slate-300 text-emerald-600 focus:ring-emerald-500" :aria-label="'Đáp án đúng ' + String.fromCharCode(65 + ai)">
                                            <span class="text-xs font-semibold" x-text="String.fromCharCode(65 + ai) + '.'"></span>
                                            <input type="text" x-model="q.answers[ai]" maxlength="255" class="min-w-0 flex-1 border-0 bg-transparent p-0 text-sm focus:ring-0">
                                        </label>
                                    </template>
                                </div>
                                <label class="block">
                                    <span class="text-xs text-muted">Giải thích</span>
                                    <textarea x-model="q.explanation" rows="2" maxlength="2000" class="form-control mt-1 text-sm"></textarea>
                                </label>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex flex-col-reverse gap-2 border-t border-line px-6 py-4 dark:border-line-dark sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-muted">AI có thể sai: hãy kiểm tra kỹ trước khi lưu.</p>
            <div class="flex flex-col-reverse gap-2 sm:flex-row">
                <template x-if="step === 'form'">
                    <button type="button" @click="generate()" class="inline-flex items-center justify-center gap-2 rounded-xl bg-ai-gradient px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:brightness-110">
                        <x-icon name="sparkles" class="h-5 w-5" /> Tạo câu hỏi
                    </button>
                </template>
                <template x-if="step === 'preview'">
                    <div class="flex flex-col-reverse gap-2 sm:flex-row">
                        <x-button type="button" variant="outline" icon="arrow-path" @click="generate()" ::disabled="saving">Tạo lại</x-button>
                        <x-button type="button" variant="ghost" @click="step = 'form'" ::disabled="saving">Đổi tuỳ chọn</x-button>
                        <button type="button" @click="save()" :disabled="saving || !selected.length"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-ai-gradient px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:brightness-110 disabled:opacity-50">
                            <x-icon name="check" class="h-5 w-5" /> <span x-text="saving ? 'Đang lưu...' : 'Dùng ' + selected.length + ' câu này'"></span>
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>
</x-modal>
