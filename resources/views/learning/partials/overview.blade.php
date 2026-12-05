{{-- Tab Tổng quan trang học --}}
@if ($lesson->type === 'video' && $lesson->content)
    <div>
        <h3 class="heading-3">Về bài học này</h3>
        <div class="prose prose-slate mt-3 max-w-none dark:prose-invert">{!! $lesson->content_html !!}</div>
    </div>
@endif

{{-- Tiến độ + chứng chỉ --}}
<div class="card flex flex-col gap-5 p-5 sm:flex-row sm:items-center" x-data="{ p: {{ $progressPercent }} }" @progress-updated.window="p = $event.detail.progress">
    <div class="min-w-0 flex-1">
        <div class="flex items-center justify-between text-sm">
            <span class="font-semibold">Tiến độ khoá học</span>
            <span class="font-semibold"><span x-text="p"></span>%</span>
        </div>
        <div class="mt-2 h-2.5 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800" role="progressbar" :aria-valuenow="p" aria-valuemin="0" aria-valuemax="100">
            <div class="h-full rounded-full transition-all duration-500" :class="p >= 100 ? 'bg-success' : 'bg-brand-gradient'" :style="`width: ${p}%`"></div>
        </div>
        @if ($certificate)
            <p class="mt-2 text-sm text-success">Bạn đã nhận chứng chỉ khoá học này ngày {{ $certificate->issued_at->format('d/m/Y') }}.</p>
        @elseif ($missing)
            <ul class="mt-2 space-y-0.5 text-xs text-muted">
                <li class="font-medium">Để nhận chứng chỉ, bạn cần:</li>
                @foreach ($missing as $item) <li>• {{ $item }}</li> @endforeach
            </ul>
        @endif
    </div>
    @if ($certificate)
        <x-button :href="route('certificates.show', $certificate)" icon="trophy" variant="secondary">Xem chứng chỉ</x-button>
    @endif
</div>

{{-- Thông tin khoá học --}}
<div>
    <h3 class="heading-3">Về khoá học</h3>
    @if ($course->short_description)
        <p class="mt-3 leading-relaxed text-slate-700 dark:text-slate-300">{{ $course->short_description }}</p>
    @endif
    <dl class="mt-4 grid grid-cols-2 gap-3 text-sm sm:grid-cols-4">
        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50"><dt class="text-xs text-muted">Trình độ</dt><dd class="font-semibold">{{ $course->level_label }}</dd></div>
        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50"><dt class="text-xs text-muted">Số bài</dt><dd class="font-semibold">{{ $lessons->count() }} bài</dd></div>
        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50"><dt class="text-xs text-muted">Thời lượng</dt><dd class="font-semibold">{{ format_duration($course->total_duration) }}</dd></div>
        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50"><dt class="text-xs text-muted">Học viên</dt><dd class="font-semibold">{{ number_format($course->students_count, 0, ',', '.') }}</dd></div>
    </dl>
    <a href="{{ route('courses.show', $course) }}" class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-primary-600 hover:underline dark:text-primary-400">
        Xem trang giới thiệu khoá học <x-icon name="arrow-right" class="h-4 w-4" />
    </a>
</div>

{{-- Giảng viên --}}
<div class="flex items-center gap-4">
    <x-avatar :src="$course->instructor->avatar_url" :name="$course->instructor->name" size="lg" />
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-muted">Giảng viên</p>
        <a href="{{ route('instructors.show', $course->instructor) }}" class="font-semibold hover:text-primary-600">{{ $course->instructor->name }}</a>
        @if ($course->instructor->headline) <p class="text-sm text-muted">{{ $course->instructor->headline }}</p> @endif
    </div>
</div>

{{-- Đánh giá của tôi --}}
@if ($canRate)
    <div class="card p-5">
        <x-review-form :course="$course" :review="$myReview" />
    </div>
@endif
