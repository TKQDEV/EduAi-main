{{--
    Bước 3: builder giáo trình.
    - Kéo thả chương / bài học (SortableJS), thứ tự lưu bằng AJAX ngay khi thả.
    - Một modal dùng chung cho thêm / sửa bài học; lỗi validation sẽ mở lại modal với dữ liệu cũ.
--}}
@php
    $sections = $course->sections;
    $lessonCount = $sections->sum(fn ($s) => $s->lessons->count());
    $lessonData = $sections->flatMap->lessons->mapWithKeys(fn ($l) => [$l->id => [
        'id' => $l->id,
        'section_id' => $l->section_id,
        'title' => $l->title,
        'type' => $l->type,
        'video_source' => $l->video_source === 'upload' ? 'upload' : 'youtube',
        'video_url' => $l->video_source === 'youtube' ? $l->video_url : '',
        'has_upload' => $l->video_source === 'upload' && $l->video_url,
        'duration_minutes' => $l->duration ? round($l->duration / 60, 1) : '',
        'content' => $l->content ?? '',
        'transcript' => $l->transcript ?? '',
        'is_preview' => $l->is_preview,
        'attachment' => $l->attachment ? basename($l->attachment) : null,
        'pass_score' => $l->quiz?->pass_score ?? 70,
        'time_limit' => $l->quiz?->time_limit ?? '',
        'url' => route('instructor.lessons.update', [$course, $l]),
    ]]);

    // Mở lại modal khi validation lỗi
    $reopen = old('_form');
    $oldLesson = $reopen === 'lesson' ? [
        'id' => old('_lesson_id') ? (int) old('_lesson_id') : null,
        'section_id' => old('section_id'),
        'title' => old('title', ''),
        'type' => old('type', 'video'),
        'video_source' => old('video_source', 'youtube'),
        'video_url' => old('video_url', ''),
        'duration_minutes' => old('duration_minutes', ''),
        'content' => old('content', ''),
        'transcript' => old('transcript', ''),
        'is_preview' => (bool) old('is_preview'),
        'pass_score' => old('pass_score', 70),
        'time_limit' => old('time_limit', ''),
    ] : null;
    $err = fn ($key) => $reopen === 'lesson' && $errors->has($key) ? '<p class="mt-1.5 text-sm text-danger">'.e($errors->first($key)).'</p>' : '';
@endphp

<div x-data="curriculumBuilder({
        reorderUrl: @js(route('instructor.curriculum.reorder', $course)),
        storeUrl: @js(route('instructor.lessons.store', $course)),
        lessons: @js($lessonData),
        readonly: @js($readonly),
        reopen: @js($reopen),
        oldLesson: @js($oldLesson),
     })">

    {{-- Thanh tổng quan --}}
    <div class="card mb-6 flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-wrap gap-6 text-sm">
            <div><p class="text-muted">Chương</p><p class="text-xl font-bold">{{ $sections->count() }}</p></div>
            <div><p class="text-muted">Bài học</p><p class="text-xl font-bold">{{ $lessonCount }}</p></div>
            <div><p class="text-muted">Tổng thời lượng</p><p class="text-xl font-bold">{{ format_duration($course->total_duration) ?: '0 phút' }}</p></div>
            <div x-show="saving" x-cloak class="flex items-center gap-2 self-end text-primary-600"><x-icon name="arrow-path" class="h-4 w-4 animate-spin" /> Đang lưu thứ tự…</div>
        </div>
        @unless ($readonly)
            <div class="flex gap-2">
                <x-button type="button" variant="outline" icon="plus" x-on:click="$dispatch('open-modal', 'section-form')">Thêm chương</x-button>
                @if ($sections->isNotEmpty())
                    <x-button type="button" icon="plus" x-on:click="openLesson(null, {{ $sections->last()->id }})">Thêm bài học</x-button>
                @endif
            </div>
        @endunless
    </div>

    @unless ($readonly || $sections->isEmpty())
        <p class="mb-3 flex items-center gap-2 text-sm text-muted"><x-icon name="information-circle" class="h-4 w-4" /> Kéo biểu tượng <span class="font-mono">⋮⋮</span> để sắp xếp chương và bài học (có thể kéo bài sang chương khác).</p>
    @endunless

    @if ($sections->isEmpty())
        <div class="card">
            <x-empty-state icon="rectangle-stack" title="Giáo trình đang trống"
                           description="Bắt đầu bằng việc tạo chương đầu tiên, ví dụ “Giới thiệu khoá học”. Mỗi chương gồm nhiều bài học video, tài liệu hoặc trắc nghiệm." />
            @unless ($readonly)
                <div class="-mt-6 pb-8 text-center">
                    <x-button type="button" icon="plus" x-on:click="$dispatch('open-modal', 'section-form')">Tạo chương đầu tiên</x-button>
                </div>
            @endunless
        </div>
    @endif

    <div x-ref="sections" class="space-y-4">
        @foreach ($sections as $section)
            <section class="card overflow-hidden" data-section-id="{{ $section->id }}" x-data="{ renaming: false, open: true }">
                <header class="flex items-center gap-3 border-b border-line bg-slate-50/70 px-4 py-3 dark:border-line-dark dark:bg-slate-900/40">
                    @unless ($readonly)
                        <span class="section-handle cursor-grab select-none px-1 font-mono text-lg leading-none text-slate-400 active:cursor-grabbing" title="Kéo để sắp xếp chương" aria-hidden="true">⋮⋮</span>
                    @endunless
                    <button type="button" x-on:click="open = !open" class="rounded p-0.5 text-slate-400 hover:text-ink" :aria-expanded="open" aria-label="Thu gọn / mở rộng chương">
                        <x-icon name="chevron-down" class="h-4 w-4 transition" x-bind:class="!open && '-rotate-90'" />
                    </button>
                    <div class="min-w-0 flex-1">
                        <template x-if="!renaming">
                            <p class="truncate font-semibold">
                                <span class="text-muted">Chương <span data-section-index>{{ $loop->iteration }}</span>:</span> {{ $section->title }}
                            </p>
                        </template>
                        <template x-if="renaming">
                            <form method="POST" action="{{ route('instructor.sections.update', [$course, $section]) }}" class="flex gap-2">
                                @csrf @method('PUT')
                                <input type="text" name="title" value="{{ $section->title }}" required maxlength="255" class="form-control py-1.5" aria-label="Tên chương" x-init="$el.focus(); $el.select()" x-on:keydown.escape="renaming = false">
                                <x-button size="sm">Lưu</x-button>
                                <x-button size="sm" type="button" variant="ghost" x-on:click="renaming = false">Huỷ</x-button>
                            </form>
                        </template>
                    </div>
                    <span class="hidden whitespace-nowrap text-xs text-muted sm:block">{{ $section->lessons->count() }} bài · {{ format_duration($section->lessons->sum('duration')) ?: '0 phút' }}</span>
                    @unless ($readonly)
                        <div class="flex items-center" x-show="!renaming">
                            <button type="button" x-on:click="openLesson(null, {{ $section->id }})" class="rounded-lg p-2 text-slate-500 hover:bg-white hover:text-primary-600 dark:hover:bg-slate-800" title="Thêm bài học vào chương" aria-label="Thêm bài học vào chương {{ $section->title }}">
                                <x-icon name="plus" class="h-4 w-4" />
                            </button>
                            <button type="button" x-on:click="renaming = true" class="rounded-lg p-2 text-slate-500 hover:bg-white hover:text-primary-600 dark:hover:bg-slate-800" title="Đổi tên chương" aria-label="Đổi tên chương {{ $section->title }}">
                                <x-icon name="pencil" class="h-4 w-4" />
                            </button>
                            <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10" title="Xoá chương" aria-label="Xoá chương {{ $section->title }}"
                                    x-on:click="confirmDelete(@js(route('instructor.sections.destroy', [$course, $section])), @js('Xoá chương “'.$section->title.'”?'), @js($section->lessons->count() ? 'Toàn bộ '.$section->lessons->count().' bài học trong chương cũng sẽ bị xoá.' : 'Chương này chưa có bài học nào.'))">
                                <x-icon name="trash" class="h-4 w-4" />
                            </button>
                        </div>
                    @endunless
                </header>

                <ul x-show="open" x-collapse data-lessons data-section-id="{{ $section->id }}" class="min-h-[3rem] divide-y divide-line dark:divide-line-dark">
                    @foreach ($section->lessons as $lesson)
                        @php
                            $warn = match (true) {
                                $lesson->type === 'video' && ! $lesson->video_url => 'Chưa có video',
                                $lesson->type === 'quiz' && ! ($lesson->quiz?->questions_count) => 'Chưa có câu hỏi',
                                default => null,
                            };
                        @endphp
                        <li data-lesson-id="{{ $lesson->id }}" class="group flex items-center gap-3 bg-white px-4 py-3 dark:bg-surface-dark-card">
                            @unless ($readonly)
                                <span class="lesson-handle cursor-grab select-none px-1 font-mono leading-none text-slate-300 group-hover:text-slate-500 active:cursor-grabbing" title="Kéo để sắp xếp bài học" aria-hidden="true">⋮⋮</span>
                            @endunless
                            <x-icon :name="$lesson->icon" @class(['h-5 w-5 shrink-0',
                                'text-primary-500' => $lesson->type === 'video', 'text-sky-500' => $lesson->type === 'document', 'text-violet-500' => $lesson->type === 'quiz']) />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium">{{ $lesson->title }}</p>
                                <p class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                                    <span>{{ $lessonTypes[$lesson->type] }}</span>
                                    @if ($lesson->duration) <span>· {{ format_duration($lesson->duration, false) }}</span> @endif
                                    @if ($lesson->type === 'quiz') <span>· {{ $lesson->quiz?->questions_count ?? 0 }} câu hỏi · đạt {{ $lesson->quiz?->pass_score ?? 70 }}%</span> @endif
                                    @if ($lesson->attachment) <span>· có tài liệu đính kèm</span> @endif
                                    @if ($lesson->is_preview) <x-badge color="sky" size="xs">Học thử</x-badge> @endif
                                    @if ($warn) <x-badge color="amber" size="xs">{{ $warn }}</x-badge> @endif
                                </p>
                            </div>
                            <div class="flex items-center">
                                @if ($lesson->type === 'quiz')
                                    <a href="{{ route('instructor.quiz.edit', [$course, $lesson]) }}" class="mr-1 inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-violet-700 hover:bg-violet-50 dark:text-violet-300 dark:hover:bg-violet-500/10">
                                        <x-icon name="pencil" class="h-3.5 w-3.5" /> Câu hỏi
                                    </a>
                                @endif
                                @unless ($readonly)
                                    <button type="button" x-on:click="openLesson({{ $lesson->id }})" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-primary-600 dark:hover:bg-slate-800" aria-label="Sửa bài {{ $lesson->title }}">
                                        <x-icon name="pencil" class="h-4 w-4" />
                                    </button>
                                    <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10" aria-label="Xoá bài {{ $lesson->title }}"
                                            x-on:click="confirmDelete(@js(route('instructor.lessons.destroy', [$course, $lesson])), @js('Xoá bài “'.$lesson->title.'”?'), 'Tiến độ học, ghi chú và hỏi đáp của bài này cũng sẽ bị xoá.')">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                @endunless
                            </div>
                        </li>
                    @endforeach
                    <li class="js-empty px-4 py-4 text-center text-sm text-muted [&:not(:only-child)]:hidden">
                        Chưa có bài học.
                        @unless ($readonly)
                            <button type="button" x-on:click="openLesson(null, {{ $section->id }})" class="font-semibold text-primary-600 hover:underline">Thêm bài học</button> hoặc kéo bài từ chương khác vào đây.
                        @endunless
                    </li>
                </ul>
            </section>
        @endforeach
    </div>

    <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
        <x-button :href="route('instructor.courses.edit', [$course, 2])" variant="ghost" icon="arrow-left">Quay lại</x-button>
        <x-button :href="route('instructor.courses.edit', [$course, 4])" icon-right="arrow-right">Tiếp tục: Giá & xuất bản</x-button>
    </div>

    @unless ($readonly)
        {{-- Modal thêm chương --}}
        <x-modal name="section-form" title="Thêm chương mới" max-width="md" :show="$reopen === 'section'" focusable>
            <form method="POST" action="{{ route('instructor.sections.store', $course) }}" id="section-form">
                @csrf
                <input type="hidden" name="_form" value="section">
                <label for="section-title" class="form-label">Tên chương <span class="text-danger">*</span></label>
                <input id="section-title" type="text" name="title" value="{{ $reopen === 'section' ? old('title') : '' }}" required maxlength="255"
                       placeholder="VD: Chương mở đầu — Làm quen với Laravel" class="form-control @if ($reopen === 'section' && $errors->has('title')) form-control-error @endif">
                @if ($reopen === 'section') {!! $err('title') !!} @endif
            </form>
            <x-slot:footer>
                <x-button type="button" variant="secondary" x-on:click="$dispatch('close-modal', 'section-form')">Huỷ</x-button>
                <x-button form="section-form" icon="plus">Thêm chương</x-button>
            </x-slot:footer>
        </x-modal>

        {{-- Modal thêm / sửa bài học (dùng chung) --}}
        @php $lessonModalTitle = new \Illuminate\Support\HtmlString('<span x-text="form.id ? \'Sửa bài học\' : \'Thêm bài học mới\'"></span>'); @endphp
        <x-modal name="lesson-form" max-width="2xl" :title="$lessonModalTitle">
            <form method="POST" :action="form.id ? lessons[form.id].url : storeUrl" enctype="multipart/form-data" id="lesson-form" class="space-y-5">
                @csrf
                <input type="hidden" name="_method" :value="form.id ? 'PUT' : 'POST'">
                <input type="hidden" name="_form" value="lesson">
                <input type="hidden" name="_lesson_id" :value="form.id ?? ''">

                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label for="lesson-title" class="form-label">Tên bài học <span class="text-danger">*</span></label>
                        <input id="lesson-title" type="text" name="title" x-model="form.title" required maxlength="255" class="form-control" placeholder="VD: Cài đặt môi trường phát triển">
                        {!! $err('title') !!}
                    </div>
                    <div>
                        <label for="lesson-section" class="form-label">Chương</label>
                        <select id="lesson-section" name="section_id" x-model="form.section_id" class="form-control pr-10">
                            @foreach ($sections as $section)
                                <option value="{{ $section->id }}">{{ $loop->iteration }}. {{ \Illuminate\Support\Str::limit($section->title, 30) }}</option>
                            @endforeach
                        </select>
                        {!! $err('section_id') !!}
                    </div>
                </div>

                {{-- Loại bài --}}
                <fieldset>
                    <legend class="form-label">Loại bài học</legend>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach (['video' => ['play-circle', 'Video bài giảng'], 'document' => ['document-text', 'Bài đọc / tài liệu'], 'quiz' => ['check-circle', 'Bài trắc nghiệm']] as $type => [$icon, $desc])
                            <label class="relative flex cursor-pointer flex-col items-center gap-1.5 rounded-xl border-2 p-3 text-center transition"
                                   :class="[form.type === '{{ $type }}' ? 'border-primary-500 bg-primary-50/60 dark:bg-primary-500/10' : 'border-line dark:border-line-dark hover:border-primary-200',
                                            typeLocked('{{ $type }}') && 'cursor-not-allowed opacity-40']">
                                <input type="radio" name="type" value="{{ $type }}" x-model="form.type" class="sr-only" :disabled="typeLocked('{{ $type }}')">
                                <x-icon :name="$icon" class="h-6 w-6 text-primary-600" />
                                <span class="text-sm font-semibold">{{ $lessonTypes[$type] }}</span>
                                <span class="hidden text-xs text-muted sm:block">{{ $desc }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p x-show="form.id" x-cloak class="mt-1.5 text-xs text-muted">Không đổi được giữa bài trắc nghiệm và bài video/tài liệu.</p>
                    {!! $err('type') !!}
                </fieldset>

                {{-- Video --}}
                <div x-show="form.type === 'video'" class="space-y-4 rounded-xl bg-slate-50 p-4 dark:bg-slate-900/40">
                    <div class="flex gap-2" role="radiogroup" aria-label="Nguồn video">
                        @foreach (['youtube' => 'Link YouTube', 'upload' => 'Tải video lên'] as $src => $label)
                            <label class="cursor-pointer rounded-lg px-3 py-1.5 text-sm font-medium"
                                   :class="form.video_source === '{{ $src }}' ? 'bg-white text-primary-700 shadow-sm dark:bg-slate-800 dark:text-primary-300' : 'text-muted hover:text-ink'">
                                <input type="radio" name="video_source" value="{{ $src }}" x-model="form.video_source" class="sr-only" :disabled="form.type !== 'video'"> {{ $label }}
                            </label>
                        @endforeach
                    </div>
                    <div x-show="form.video_source === 'youtube'">
                        <input type="text" name="video_url" x-model="form.video_url" class="form-control" placeholder="https://www.youtube.com/watch?v=... hoặc mã video" aria-label="Link YouTube"
                               :disabled="form.type !== 'video' || form.video_source !== 'youtube'">
                        {!! $err('video_url') !!}
                    </div>
                    <div x-show="form.video_source === 'upload'">
                        <input type="file" name="video_file" accept="video/mp4,video/webm" aria-label="File video"
                               class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-primary-50 file:px-4 file:py-2 file:font-semibold file:text-primary-700 hover:file:bg-primary-100"
                               :disabled="form.type !== 'video' || form.video_source !== 'upload'">
                        <p class="mt-1.5 text-xs text-muted">MP4 hoặc WEBM, tối đa 500MB.
                            <span x-show="form.id && lessons[form.id]?.has_upload">Đã có video — chỉ chọn file nếu muốn thay.</span></p>
                        {!! $err('video_file') !!}
                    </div>
                </div>

                {{-- Trắc nghiệm --}}
                <div x-show="form.type === 'quiz'" class="grid gap-4 rounded-xl bg-slate-50 p-4 dark:bg-slate-900/40 sm:grid-cols-2">
                    <div>
                        <label for="lesson-pass" class="form-label">Điểm đạt (%) <span class="text-danger">*</span></label>
                        <input id="lesson-pass" type="number" name="pass_score" x-model="form.pass_score" min="1" max="100" class="form-control" :disabled="form.type !== 'quiz'">
                        {!! $err('pass_score') !!}
                    </div>
                    <div>
                        <label for="lesson-limit" class="form-label">Thời gian làm bài (phút)</label>
                        <input id="lesson-limit" type="number" name="time_limit" x-model="form.time_limit" min="1" max="180" class="form-control" placeholder="Không giới hạn" :disabled="form.type !== 'quiz'">
                        {!! $err('time_limit') !!}
                    </div>
                    <p class="text-xs text-muted sm:col-span-2" x-show="!form.id">Sau khi lưu, bạn sẽ được chuyển sang trang soạn câu hỏi.</p>
                </div>

                <div>
                    <label for="lesson-content" class="form-label">
                        <span x-text="form.type === 'document' ? 'Nội dung bài đọc' : 'Mô tả bài học'"></span>
                        <span x-show="form.type === 'document'" class="text-danger">*</span>
                    </label>
                    <textarea id="lesson-content" name="content" x-model="form.content" rows="5" class="form-control resize-y"
                              placeholder="Hỗ trợ HTML cơ bản: <p>, <strong>, <ul>, <code>, <a>..."></textarea>
                    {!! $err('content') !!}
                </div>

                <div x-show="form.type === 'video'">
                    <label for="lesson-transcript" class="form-label flex items-center gap-2">
                        Transcript video <span class="font-normal text-muted">(không bắt buộc)</span>
                        @if (ai_enabled()) <x-ai-badge size="xs" /> @endif
                    </label>
                    <textarea id="lesson-transcript" name="transcript" x-model="form.transcript" rows="4" maxlength="100000" class="form-control resize-y"
                              placeholder="Dán lời thoại / phụ đề của video. Trợ lý AI dùng nội dung này để trả lời học viên và tóm tắt bài."></textarea>
                    {!! $err('transcript') !!}
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="lesson-duration" class="form-label">Thời lượng (phút)</label>
                        <input id="lesson-duration" type="number" name="duration_minutes" x-model="form.duration_minutes" min="0" max="600" step="0.5" class="form-control" placeholder="VD: 12">
                        {!! $err('duration_minutes') !!}
                    </div>
                    <div>
                        <label for="lesson-attachment" class="form-label">Tài liệu đính kèm</label>
                        <input id="lesson-attachment" type="file" name="attachment" accept=".pdf,.zip,.rar,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt"
                               class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-primary-50 file:px-4 file:py-2 file:font-semibold file:text-primary-700 hover:file:bg-primary-100">
                        <template x-if="form.id && lessons[form.id]?.attachment">
                            <label class="mt-1.5 flex items-center gap-2 text-xs text-muted">
                                <input type="checkbox" name="remove_attachment" value="1" class="rounded border-line text-rose-600">
                                Xoá file hiện tại: <span class="font-medium" x-text="lessons[form.id].attachment"></span>
                            </label>
                        </template>
                        {!! $err('attachment') !!}
                    </div>
                </div>

                <label class="flex items-start gap-3 rounded-xl border border-line p-3 dark:border-line-dark">
                    <input type="checkbox" name="is_preview" value="1" x-model="form.is_preview" class="mt-0.5 rounded border-line text-primary-600">
                    <span class="text-sm"><span class="font-semibold">Cho phép học thử</span><span class="block text-muted">Học viên chưa mua vẫn xem được bài này trên trang khoá học.</span></span>
                </label>
            </form>
            <x-slot:footer>
                <x-button type="button" variant="secondary" x-on:click="$dispatch('close-modal', 'lesson-form')">Huỷ</x-button>
                <x-button form="lesson-form" icon="check"><span x-text="form.id ? 'Lưu thay đổi' : 'Thêm bài học'"></span></x-button>
            </x-slot:footer>
        </x-modal>

        {{-- Xác nhận xoá --}}
        <x-modal name="confirm-delete" title="Xác nhận xoá" max-width="md">
            <p class="font-semibold" x-text="confirm.title"></p>
            <p class="mt-1 text-sm text-muted" x-text="confirm.message"></p>
            <form method="POST" :action="confirm.url" id="confirm-delete-form">
                @csrf @method('DELETE')
            </form>
            <x-slot:footer>
                <x-button type="button" variant="secondary" x-on:click="$dispatch('close-modal', 'confirm-delete')">Huỷ</x-button>
                <x-button form="confirm-delete-form" variant="danger" icon="trash">Xoá</x-button>
            </x-slot:footer>
        </x-modal>
    @endunless
</div>
