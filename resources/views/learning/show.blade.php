{{-- Trang học (/learn/{course}/{lesson}) --}}
@php
    $isVideo = $lesson->type === 'video' && $lesson->video_url;
    $isCompleted = in_array($lesson->id, $completedIds);
    $isInstructor = auth()->id() === $course->instructor_id;
    $tabs = ['overview' => 'Tổng quan', 'qa' => 'Hỏi đáp ('.$questions->total().')', 'notes' => 'Ghi chú ('.$notes->count().')', 'files' => 'Tài liệu'];
    $aiTabs = [];
    if (ai_enabled()) {
        $aiTabs['ai'] = 'Trợ lý AI';
        if ($aiSummaryState) $aiTabs['summary'] = 'Tóm tắt AI';
    }
    $tabs += $aiTabs;
@endphp

<x-learning-layout :title="$lesson->title" :course-title="$course->title" :progress="$progressPercent" :back-url="route('student.my-courses')">
    <div x-data="learnPage(@js([
            'lessonId' => $lesson->id,
            'type' => $isVideo ? 'video' : $lesson->type,
            'completed' => $isCompleted,
            'position' => $position,
            'duration' => $lesson->duration,
            'completeUrl' => route('learn.complete', [$course, $lesson]),
            'positionUrl' => route('learn.position', [$course, $lesson]),
            'nextUrl' => $next ? route('learn.show', [$course, $next]) : null,
        ]))"
         @certificate-earned.window="$dispatch('open-modal', 'certificate-earned'); $nextTick(() => confetti({ particleCount: 160, spread: 90, origin: { y: .4 } }))">

        {{-- ================= KHU VỰC NỘI DUNG CHÍNH ================= --}}
        @if ($isVideo)
            <div class="relative bg-black">
                <div class="mx-auto max-w-6xl">
                    @if (in_array($lesson->video_source, ['youtube', 'vimeo']))
                        <div id="player" data-plyr-provider="{{ $lesson->video_source }}"
                             data-plyr-embed-id="{{ $lesson->video_source === 'youtube' ? \App\Models\Lesson::youtubeId($lesson->video_url) : $lesson->video_url }}"></div>
                    @else
                        <video id="player" playsinline controls preload="metadata" poster="{{ $course->thumbnail_url }}">
                            <source src="{{ $lesson->embed_url }}" type="video/mp4">
                        </video>
                    @endif
                </div>

                {{-- Đếm ngược sang bài tiếp --}}
                <div x-show="countdown > 0" x-cloak x-transition.opacity
                     class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-4 bg-slate-900/90 text-center text-white">
                    <p class="text-sm text-slate-300">Bài tiếp theo</p>
                    <p class="max-w-md px-4 text-xl font-semibold">{{ $next?->title }}</p>
                    <p class="text-5xl font-bold tabular-nums" x-text="countdown"></p>
                    <div class="flex gap-3">
                        <x-button type="button" variant="white" @click="window.location = nextUrl" icon-right="arrow-right">Học ngay</x-button>
                        <x-button type="button" variant="ghost" class="!text-slate-300 hover:!bg-white/10" @click="cancelCountdown()">Huỷ</x-button>
                    </div>
                </div>
            </div>
        @elseif ($lesson->type === 'quiz')
            @include('learning.partials.quiz-intro')
        @else
            {{-- Bài đọc / tài liệu --}}
            <div class="border-b border-line bg-slate-50 dark:border-line-dark dark:bg-slate-900/40">
                <article class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
                    <p class="flex items-center gap-2 text-sm font-semibold text-primary-600 dark:text-primary-400">
                        <x-icon name="document-text" class="h-5 w-5" /> Bài đọc
                    </p>
                    <h2 class="heading-2 mt-2">{{ $lesson->title }}</h2>
                    <div class="prose prose-slate mt-6 max-w-none dark:prose-invert">
                        {!! $lesson->content_html ?: '<p>Bài học chưa có nội dung.</p>' !!}
                    </div>
                    @if ($lesson->attachment)
                        <x-button :href="route('learn.attachment', [$course, $lesson])" variant="outline" icon="arrow-down-tray" class="mt-8">Tải tài liệu đính kèm</x-button>
                    @endif
                </article>
            </div>
        @endif

        <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6">
            {{-- ================= THANH ĐIỀU HƯỚNG BÀI ================= --}}
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-sm text-muted">Bài {{ $index + 1 }}/{{ $lessons->count() }} · {{ \App\Models\Lesson::TYPES[$lesson->type] }}</p>
                    <h2 class="mt-1 text-xl font-bold">{{ $lesson->title }}</h2>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($lesson->type !== 'quiz')
                        <button type="button" @click="toggleComplete()" :disabled="busy"
                                class="inline-flex items-center gap-2 rounded-xl border px-3.5 py-2 text-sm font-semibold transition"
                                :class="completed ? 'border-emerald-300 bg-emerald-50 text-emerald-700 dark:border-emerald-500/40 dark:bg-emerald-500/10 dark:text-emerald-300' : 'border-line hover:border-primary-300 dark:border-line-dark'"
                                :aria-pressed="completed.toString()">
                            <x-icon name="check-circle" class="h-5 w-5" />
                            <span x-text="completed ? 'Đã hoàn thành' : 'Đánh dấu hoàn thành'"></span>
                        </button>
                    @endif
                    <x-button :href="$prev ? route('learn.show', [$course, $prev]) : null" variant="outline" size="sm" icon="chevron-left"
                              type="button" :disabled="! $prev">Bài trước</x-button>
                    <x-button :href="$next ? route('learn.show', [$course, $next]) : null" size="sm" icon-right="chevron-right"
                              type="button" :disabled="! $next">Bài tiếp</x-button>
                </div>
            </div>

            @if ($isVideo && $next)
                <label class="mt-3 inline-flex cursor-pointer items-center gap-2 text-sm text-muted">
                    <input type="checkbox" x-model="autoNext" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                    Tự chuyển bài khi xem xong
                </label>
            @endif

            {{-- ================= TAB ================= --}}
            <div x-data="{ tab: @js($tab), aiPanel: false }" class="mt-6">
                @if (isset($aiTabs['ai']))
                    {{-- Mobile: nút nổi mở trợ lý AI dạng panel trượt --}}
                    <button type="button" x-show="!aiPanel" @click="tab = 'ai'; aiPanel = true"
                            class="fixed bottom-5 right-5 z-30 flex h-14 w-14 items-center justify-center rounded-full bg-ai-gradient text-white shadow-lg shadow-violet-500/30 transition hover:scale-105 lg:hidden"
                            aria-label="Mở trợ lý học tập AI">
                        <x-icon name="sparkles" class="h-7 w-7" />
                    </button>
                @endif
                <div class="scrollbar-thin flex gap-1 overflow-x-auto border-b border-line dark:border-line-dark" role="tablist" aria-label="Nội dung bài học">
                    @foreach ($tabs as $key => $label)
                        <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" @click="tab = '{{ $key }}'"
                                :aria-selected="(tab === '{{ $key }}').toString()"
                                class="-mb-px whitespace-nowrap border-b-2 px-4 py-3 text-sm font-semibold transition"
                                :class="tab === '{{ $key }}' ? 'border-primary-600 text-primary-700 dark:text-primary-300' : 'border-transparent text-muted hover:text-ink dark:hover:text-white'">
                            {{ $label }}
                            @if (isset($aiTabs[$key])) <x-ai-badge size="xs" class="ml-1" /> @endif
                        </button>
                    @endforeach
                </div>

                <div class="py-6">
                    {{-- Tổng quan --}}
                    <section x-show="tab === 'overview'" id="panel-overview" role="tabpanel" aria-labelledby="tab-overview" class="space-y-8">
                        @include('learning.partials.overview')
                    </section>

                    {{-- Hỏi đáp --}}
                    <section x-show="tab === 'qa'" x-cloak id="panel-qa" role="tabpanel" aria-labelledby="tab-qa">
                        <span id="qa" class="block scroll-mt-20"></span>
                        @include('learning.partials.qa')
                    </section>

                    {{-- Ghi chú --}}
                    <section x-show="tab === 'notes'" x-cloak id="panel-notes" role="tabpanel" aria-labelledby="tab-notes">
                        @include('learning.partials.notes')
                    </section>

                    @if (isset($aiTabs['ai']))
                        <section x-show="tab === 'ai'" x-cloak id="panel-ai" role="tabpanel" aria-labelledby="tab-ai">
                            @include('learning.partials.ai-tutor')
                        </section>
                    @endif

                    @if (isset($aiTabs['summary']))
                        <section x-show="tab === 'summary'" x-cloak id="panel-summary" role="tabpanel" aria-labelledby="tab-summary">
                            @include('learning.partials.ai-summary')
                        </section>
                    @endif

                    {{-- Tài liệu --}}
                    <section x-show="tab === 'files'" x-cloak id="panel-files" role="tabpanel" aria-labelledby="tab-files">
                        @if ($attachments->isEmpty())
                            <x-empty-state compact icon="document-text" title="Khoá học chưa có tài liệu đính kèm"
                                           description="Tài liệu giảng viên tải lên sẽ hiển thị tại đây." />
                        @else
                            <ul class="divide-y divide-line rounded-2xl border border-line dark:divide-line-dark dark:border-line-dark">
                                @foreach ($attachments as $item)
                                    <li class="flex items-center gap-4 p-4">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-600 dark:bg-primary-500/15">
                                            <x-icon name="document-text" class="h-5 w-5" />
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate font-medium">{{ basename($item->attachment) }}</p>
                                            <p class="truncate text-xs text-muted">Bài: {{ $item->title }}</p>
                                        </div>
                                        <x-button :href="route('learn.attachment', [$course, $item])" variant="outline" size="sm" icon="arrow-down-tray">Tải về</x-button>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                </div>
            </div>
        </div>

        {{-- Modal chúc mừng nhận chứng chỉ --}}
        <x-modal name="certificate-earned" max-width="md" :show="(bool) session('certificate_url')">
            <div class="p-8 text-center" x-data="{ url: @js(session('certificate_url') ?? ($certificate ? route('certificates.show', $certificate) : '')) }"
                 @certificate-earned.window="url = $event.detail.url"
                 @if (session('certificate_url')) x-init="setTimeout(() => confetti({ particleCount: 160, spread: 90, origin: { y: .4 } }), 300)" @endif>
                <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-amber-100 text-amber-500 dark:bg-amber-500/15">
                    <x-icon name="trophy" class="h-11 w-11" />
                </span>
                <h2 class="heading-3 mt-5">Chúc mừng bạn!</h2>
                <p class="mt-2 text-muted">Bạn đã hoàn thành khoá học <strong class="text-ink dark:text-white">{{ $course->title }}</strong> và nhận được chứng chỉ.</p>
                <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:justify-center">
                    <a :href="url" class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-gradient px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:brightness-110">
                        <x-icon name="trophy" class="h-5 w-5" /> Xem chứng chỉ
                    </a>
                    <x-button type="button" variant="outline" x-on:click="$dispatch('close-modal', 'certificate-earned')">Để sau</x-button>
                </div>
            </div>
        </x-modal>
    </div>

    <x-slot:sidebar>
        @include('learning.partials.curriculum')
    </x-slot:sidebar>
</x-learning-layout>
