{{-- Hỏi đáp: giảng viên trả lời câu hỏi của học viên --}}
<x-dashboard-layout area="instructor" title="Hỏi đáp" subtitle="Trả lời câu hỏi của học viên trong các bài học">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <nav class="flex gap-1" aria-label="Lọc câu hỏi">
            @foreach (['unanswered' => 'Chưa trả lời', 'all' => 'Tất cả'] as $key => $label)
                <a href="{{ route('instructor.questions', array_filter(['filter' => $key, 'course' => $courseId ?: null])) }}"
                   @if ($filter === $key || ($key === 'unanswered' && $filter !== 'all')) aria-current="page" @endif
                   @class(['flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-medium',
                           'bg-primary-600 text-white' => $filter === $key || ($key === 'unanswered' && $filter !== 'all'),
                           'bg-white text-slate-600 hover:bg-slate-100 dark:bg-surface-dark-card dark:text-slate-300' => ! ($filter === $key || ($key === 'unanswered' && $filter !== 'all'))])>
                    {{ $label }}
                    @if ($key === 'unanswered' && $unansweredCount) <span class="rounded-full bg-rose-500 px-1.5 text-xs text-white">{{ $unansweredCount }}</span> @endif
                </a>
            @endforeach
        </nav>
        <form method="GET" data-no-loading>
            <input type="hidden" name="filter" value="{{ $filter }}">
            <select name="course" class="form-control py-2 pr-10 sm:w-72" aria-label="Lọc theo khoá học" onchange="this.form.submit()">
                <option value="">Tất cả khoá học</option>
                @foreach ($courses as $id => $title)
                    <option value="{{ $id }}" @selected($courseId === $id)>{{ \Illuminate\Support\Str::limit($title, 50) }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if ($questions->isEmpty())
        <div class="card">
            <x-empty-state icon="chat-bubble" :title="$filter === 'all' ? 'Chưa có câu hỏi nào' : 'Tuyệt vời! Bạn đã trả lời hết câu hỏi 🎉'"
                           description="Câu hỏi mới của học viên sẽ xuất hiện tại đây và trong chuông thông báo." />
        </div>
    @else
        <div class="space-y-4">
            @foreach ($questions as $question)
                @php
                    $lesson = $question->lesson;
                    $course = $lesson->section->course;
                    $answered = $question->replies->contains('user_id', auth()->id());
                @endphp
                <article class="card p-5" id="question-{{ $question->id }}" x-data="{ replying: @js((int) old('_question') === $question->id) }">
                    <div class="flex gap-3">
                        <x-avatar :src="$question->user?->avatar_url" :name="$question->user?->name ?? '?'" />
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                <p class="font-semibold">{{ $question->user?->name ?? 'Người dùng đã xoá' }}</p>
                                <span class="text-xs text-muted">{{ $question->created_at->diffForHumans() }}</span>
                                @if ($answered) <x-badge color="emerald" size="xs">Đã trả lời</x-badge> @else <x-badge color="amber" size="xs">Chờ trả lời</x-badge> @endif
                            </div>
                            <p class="mt-0.5 truncate text-xs text-muted">
                                {{ $course->title }} ·
                                <a href="{{ route('learn.show', [$course, $lesson]) }}?tab=qa#comment-{{ $question->id }}" class="text-primary-600 hover:underline" target="_blank">{{ $lesson->title }}</a>
                            </p>
                            <p class="mt-3 whitespace-pre-line text-sm">{{ $question->content }}</p>

                            @if ($question->replies->isNotEmpty())
                                <div class="mt-4 space-y-3 border-l-2 border-line pl-4 dark:border-line-dark">
                                    @foreach ($question->replies as $reply)
                                        <div class="flex gap-2.5">
                                            <x-avatar :src="$reply->user?->avatar_url" :name="$reply->user?->name ?? '?'" size="sm" />
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold">
                                                    {{ $reply->user?->name }}
                                                    @if ($reply->user_id === $course->instructor_id) <x-badge color="indigo" size="xs">Giảng viên</x-badge> @endif
                                                    <span class="ml-1 text-xs font-normal text-muted">{{ $reply->created_at->diffForHumans() }}</span>
                                                </p>
                                                <p class="mt-0.5 whitespace-pre-line text-sm">{{ $reply->content }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-4">
                                <x-button type="button" size="sm" variant="secondary" icon="chat-bubble" x-show="!replying" x-on:click="replying = true; $nextTick(() => $refs.reply.focus())">
                                    {{ $answered ? 'Trả lời thêm' : 'Trả lời' }}
                                </x-button>
                                <form x-show="replying" x-cloak method="POST" action="{{ route('instructor.questions.reply', $question) }}" class="space-y-2">
                                    @csrf
                                    <input type="hidden" name="_question" value="{{ $question->id }}">
                                    <textarea name="content" x-ref="reply" rows="3" required maxlength="5000" class="form-control resize-y"
                                              placeholder="Viết câu trả lời cho {{ $question->user?->name }}...">{{ (int) old('_question') === $question->id ? old('content') : '' }}</textarea>
                                    @if ((int) old('_question') === $question->id) @error('content') <p class="text-sm text-danger">{{ $message }}</p> @enderror @endif
                                    <div class="flex justify-end gap-2">
                                        <x-button type="button" size="sm" variant="ghost" x-on:click="replying = false">Huỷ</x-button>
                                        <x-button size="sm" icon="check">Gửi trả lời</x-button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        @if ($questions->hasPages())
            <div class="mt-6">{{ $questions->links() }}</div>
        @endif
    @endif
</x-dashboard-layout>
