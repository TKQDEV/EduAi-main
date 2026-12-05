{{-- Tab Hỏi đáp: đặt câu hỏi, trả lời lồng 1 cấp. Biến: $questions (paginator), $course, $lesson --}}
@php
    $roleBadge = function ($user) use ($course) {
        if ($user->id === $course->instructor_id) return ['Giảng viên', 'violet'];
        if ($user->isAdmin()) return ['Quản trị viên', 'rose'];

        return null;
    };
@endphp

{{-- Đặt câu hỏi --}}
<form method="POST" action="{{ route('comments.store', $lesson) }}" class="card p-5" x-data="{ text: '' }">
    @csrf
    <div class="flex gap-3">
        <x-avatar :src="auth()->user()->avatar_url" :name="auth()->user()->name" class="hidden sm:flex" />
        <div class="min-w-0 flex-1">
            <label for="qa-content" class="form-label">Đặt câu hỏi cho bài học này</label>
            <textarea id="qa-content" name="content" rows="3" x-model="text" required minlength="5" maxlength="3000"
                      placeholder="Mô tả rõ vấn đề, kèm mốc thời gian video hoặc đoạn code nếu có..."
                      class="form-control {{ $errors->has('content') && ! old('parent_id') ? 'form-control-error' : '' }}">{{ old('parent_id') ? '' : old('content') }}</textarea>
            @if ($errors->has('content') && ! old('parent_id'))
                <p class="mt-1 text-sm text-danger">{{ $errors->first('content') }}</p>
            @endif
            <div class="mt-3 flex items-center justify-between gap-3">
                <p class="text-xs text-muted">Hãy tôn trọng mọi người khi thảo luận.</p>
                <x-button size="sm" icon="chat-bubble" ::disabled="text.trim().length < 5">Gửi câu hỏi</x-button>
            </div>
        </div>
    </div>
</form>

@if ($questions->isEmpty())
    <x-empty-state compact icon="chat-bubble" title="Chưa có câu hỏi nào" description="Hãy là người đầu tiên đặt câu hỏi cho bài học này." class="mt-4" />
@else
    <ul class="mt-6 space-y-4">
        @foreach ($questions as $question)
            <li id="comment-{{ $question->id }}" class="card scroll-mt-20 p-5" x-data="{ replying: @js((int) old('parent_id') === $question->id), showReplies: true }">
                <div class="flex gap-3">
                    <x-avatar :src="$question->user->avatar_url" :name="$question->user->name" />
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                            <span class="font-semibold">{{ $question->user->name }}</span>
                            @if ($badge = $roleBadge($question->user)) <x-badge :color="$badge[1]" size="xs">{{ $badge[0] }}</x-badge> @endif
                            <time class="text-xs text-muted" datetime="{{ $question->created_at->toIso8601String() }}">{{ $question->created_at->diffForHumans() }}</time>
                        </div>
                        <p class="mt-2 whitespace-pre-line break-words text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $question->content }}</p>

                        <div class="mt-3 flex flex-wrap items-center gap-4 text-sm">
                            <button type="button" @click="replying = !replying; $nextTick(() => replying && $refs.reply.focus())"
                                    class="flex items-center gap-1 font-medium text-primary-600 hover:underline dark:text-primary-400">
                                <x-icon name="chat-bubble" class="h-4 w-4" /> Trả lời
                            </button>
                            @if ($question->replies_count)
                                <button type="button" @click="showReplies = !showReplies" class="text-muted hover:text-ink dark:hover:text-white"
                                        x-text="showReplies ? 'Ẩn {{ $question->replies_count }} câu trả lời' : 'Xem {{ $question->replies_count }} câu trả lời'"></button>
                            @endif
                            @can('delete', $question)
                                <form method="POST" action="{{ route('comments.destroy', $question) }}" onsubmit="return confirm('Xoá câu hỏi này và các câu trả lời?')">
                                    @csrf @method('DELETE')
                                    <button class="text-rose-600 hover:underline">Xoá</button>
                                </form>
                            @endcan
                        </div>

                        {{-- Câu trả lời --}}
                        @if ($question->replies->isNotEmpty())
                            <ul x-show="showReplies" x-collapse class="mt-4 space-y-4 border-l-2 border-line pl-4 dark:border-line-dark">
                                @foreach ($question->replies as $reply)
                                    <li id="comment-{{ $reply->id }}" class="flex gap-3">
                                        <x-avatar :src="$reply->user->avatar_url" :name="$reply->user->name" size="sm" />
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                                                <span class="text-sm font-semibold">{{ $reply->user->name }}</span>
                                                @if ($badge = $roleBadge($reply->user)) <x-badge :color="$badge[1]" size="xs">{{ $badge[0] }}</x-badge> @endif
                                                <time class="text-xs text-muted" datetime="{{ $reply->created_at->toIso8601String() }}">{{ $reply->created_at->diffForHumans() }}</time>
                                            </div>
                                            <p class="mt-1 whitespace-pre-line break-words text-sm leading-relaxed text-slate-700 dark:text-slate-300">{{ $reply->content }}</p>
                                            @can('delete', $reply)
                                                <form method="POST" action="{{ route('comments.destroy', $reply) }}" onsubmit="return confirm('Xoá câu trả lời này?')" class="mt-1">
                                                    @csrf @method('DELETE')
                                                    <button class="text-xs text-rose-600 hover:underline">Xoá</button>
                                                </form>
                                            @endcan
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        {{-- Form trả lời --}}
                        <form x-show="replying" x-cloak method="POST" action="{{ route('comments.store', $lesson) }}" class="mt-4">
                            @csrf
                            <input type="hidden" name="parent_id" value="{{ $question->id }}">
                            <label for="reply-{{ $question->id }}" class="sr-only">Nội dung trả lời</label>
                            <textarea id="reply-{{ $question->id }}" x-ref="reply" name="content" rows="2" required minlength="5" maxlength="3000"
                                      placeholder="Viết câu trả lời..." class="form-control">{{ (int) old('parent_id') === $question->id ? old('content') : '' }}</textarea>
                            @if ((int) old('parent_id') === $question->id)
                                @error('content') <p class="mt-1 text-sm text-danger">{{ $message }}</p> @enderror
                            @endif
                            <div class="mt-2 flex justify-end gap-2">
                                <x-button type="button" variant="ghost" size="sm" @click="replying = false">Huỷ</x-button>
                                <x-button size="sm">Gửi trả lời</x-button>
                            </div>
                        </form>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>

    <div class="mt-6">{{ $questions->links() }}</div>
@endif
