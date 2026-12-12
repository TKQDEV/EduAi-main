{{-- Course curriculum sidebar. Variables: $course, $lesson, $completedIds. --}}
@foreach ($course->sections as $si => $section)
    @php
        $sectionDone = $section->lessons->whereIn('id', $completedIds)->count();
        $hasCurrent = $lesson && $section->lessons->contains('id', $lesson->id);
    @endphp
    <div x-data="{ open: @js($hasCurrent || (! $lesson && $si === 0)) }" class="border-b border-line dark:border-line-dark">
        <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                class="flex w-full items-center justify-between gap-2 bg-slate-50 px-4 py-3 text-left hover:bg-slate-100 dark:bg-slate-900/40 dark:hover:bg-slate-800/60">
            <span class="min-w-0">
                <span class="block text-sm font-semibold">{{ __('learning.curriculum.chapter', ['number' => $si + 1, 'title' => $section->title]) }}</span>
                <span class="text-xs text-muted">{{ __('learning.curriculum.lessons_count', ['done' => $sectionDone, 'total' => $section->lessons->count()]) }} · {{ \App\Support\LearningFormatter::duration((int) $section->lessons->sum('duration')) }}</span>
            </span>
            <x-icon name="chevron-down" class="h-4 w-4 shrink-0 transition" x-bind:class="open && 'rotate-180'" />
        </button>

        <ul x-show="open" x-collapse>
            @foreach ($section->lessons as $item)
                @php
                    $current = $lesson && $item->id === $lesson->id;
                    $done = in_array($item->id, $completedIds);
                @endphp
                <li class="relative flex items-start gap-3 px-4 py-3 text-sm transition {{ $current ? 'bg-primary-50 dark:bg-primary-500/10' : 'hover:bg-slate-50 dark:hover:bg-slate-800/50' }}">
                    @if ($current)
                        <span class="absolute inset-y-0 left-0 w-1 bg-primary-600" aria-hidden="true"></span>
                    @endif

                    @if ($item->type === 'quiz')
                        {{-- Quiz is completed only after passing. --}}
                        <span class="mt-0.5 flex h-4 w-4 shrink-0 items-center justify-center rounded {{ $done ? 'bg-success text-white' : 'border border-slate-300 dark:border-slate-600' }}"
                              x-data="{ done: @js($done) }" @lesson-toggled.window="if ($event.detail.lessonId === {{ $item->id }}) done = $event.detail.completed"
                              title="{{ $done ? __('learning.curriculum.passed') : __('learning.curriculum.quiz_completion') }}">
                            @if ($done)
                                <x-icon name="check" class="h-3 w-3" />
                            @endif
                        </span>
                    @else
                        <input type="checkbox" x-data="lessonCheck({{ $item->id }}, @js(route('learn.complete', [$course, $item])), @js($done))"
                               :checked="done" @change="toggle()" :disabled="busy"
                               class="mt-0.5 h-4 w-4 shrink-0 cursor-pointer rounded border-slate-300 text-success focus:ring-success dark:border-slate-600 dark:bg-slate-800"
                               aria-label="{{ __('learning.curriculum.mark_lesson', ['title' => $item->title]) }}">
                    @endif

                    <a href="{{ route('learn.show', [$course, $item]) }}" class="min-w-0 flex-1" @if ($current) aria-current="page" @endif>
                        <span class="block {{ $current ? 'font-semibold text-primary-700 dark:text-primary-300' : '' }}">{{ $loop->iteration }}. {{ $item->title }}</span>
                        <span class="mt-1 flex items-center gap-1 text-xs text-muted">
                            <x-icon :name="$item->icon" class="h-3.5 w-3.5" />
                            @if ($item->type === 'video')
                                {{ \App\Support\LearningFormatter::duration($item->duration, false) }}
                            @else
                                {{ __('learning.lesson_types.'.$item->type) }}
                            @endif
                            @if ($item->attachment)
                                <x-icon name="arrow-down-tray" class="ml-1 h-3.5 w-3.5" />
                            @endif
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endforeach
