{{-- Lesson overview tab. --}}
@if ($lesson->type === 'video' && $lesson->content)
    <div>
        <h3 class="heading-3">{{ __('learning.overview.about_lesson') }}</h3>
        <div class="prose prose-slate mt-3 max-w-none dark:prose-invert">{!! $lesson->content_html !!}</div>
    </div>
@endif

{{-- Course progress and certificate --}}
<div class="card flex flex-col gap-5 p-5 sm:flex-row sm:items-center" x-data="{ p: {{ $progressPercent }} }" @progress-updated.window="p = $event.detail.progress">
    <div class="min-w-0 flex-1">
        <div class="flex items-center justify-between text-sm">
            <span class="font-semibold">{{ __('learning.progress.course') }}</span>
            <span class="font-semibold"><span x-text="p"></span>%</span>
        </div>
        <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800" role="progressbar" :aria-valuenow="p" aria-valuemin="0" aria-valuemax="100">
            <div class="h-full rounded-full transition-all duration-500" :class="p >= 100 ? 'bg-success' : 'bg-brand-gradient'" :style="`width: ${p}%`"></div>
        </div>
        @if ($certificate)
            <p class="mt-2 text-sm text-success">{{ __('learning.progress.certificate_issued', ['date' => $certificate->issued_at->locale(app()->getLocale())->translatedFormat(__('learning.progress.date_format'))]) }}</p>
        @elseif ($missing)
            <ul class="mt-2 space-y-0.5 text-xs text-muted">
                <li class="font-medium">{{ __('learning.progress.certificate_requirements') }}</li>
                @foreach ($missing as $item)
                    <li>• {{ $item }}</li>
                @endforeach
            </ul>
        @endif
    </div>
    @if ($certificate)
        <x-button :href="route('certificates.show', $certificate)" icon="trophy" variant="secondary">{{ __('learning.actions.view_certificate') }}</x-button>
    @endif
</div>

{{-- Course information --}}
<div>
    <h3 class="heading-3">{{ __('learning.overview.about_course') }}</h3>
    @if ($course->short_description)
        <p class="mt-3 leading-relaxed text-slate-700 dark:text-slate-300">{{ $course->short_description }}</p>
    @endif
    <dl class="mt-4 grid grid-cols-2 gap-3 text-sm sm:grid-cols-4">
        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50">
            <dt class="text-xs text-muted">{{ __('learning.overview.level') }}</dt>
            <dd class="font-semibold">{{ __('course.levels.'.$course->level) }}</dd>
        </div>
        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50">
            <dt class="text-xs text-muted">{{ __('learning.overview.lessons') }}</dt>
            <dd class="font-semibold">{{ $lessons->count() }}</dd>
        </div>
        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50">
            <dt class="text-xs text-muted">{{ __('learning.overview.duration') }}</dt>
            <dd class="font-semibold">{{ \App\Support\LearningFormatter::duration($course->total_duration) }}</dd>
        </div>
        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50">
            <dt class="text-xs text-muted">{{ __('learning.overview.students') }}</dt>
            <dd class="font-semibold">{{ number_format($course->students_count, 0, app()->getLocale() === 'vi' ? ',' : '.', app()->getLocale() === 'vi' ? '.' : ',') }}</dd>
        </div>
    </dl>
    <a href="{{ route('courses.show', $course) }}" class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-primary-600 hover:underline dark:text-primary-400">
        {{ __('learning.actions.view_course') }} <x-icon name="arrow-right" class="h-4 w-4" />
    </a>
</div>

{{-- Instructor --}}
<div class="flex items-center gap-4">
    <x-avatar :src="$course->instructor->avatar_url" :name="$course->instructor->name" size="lg" />
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-muted">{{ __('learning.overview.instructor') }}</p>
        <a href="{{ route('instructors.show', $course->instructor) }}" class="font-semibold hover:text-primary-600">{{ $course->instructor->name }}</a>
        @if ($course->instructor->headline)
            <p class="text-sm text-muted">{{ $course->instructor->headline }}</p>
        @endif
    </div>
</div>

{{-- My review --}}
@if ($canRate)
    <div class="card p-5">
        <x-review-form :course="$course" :review="$myReview" />
    </div>
@endif
