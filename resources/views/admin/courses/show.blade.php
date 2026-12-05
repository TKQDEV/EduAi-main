{{-- Chi tiết khoá học để duyệt: thông tin, giáo trình, checklist + nút duyệt / từ chối --}}
@php
    $ready = collect($checklist)->every('ok');
    $lessonTypes = \App\Models\Lesson::TYPES;
@endphp
<x-dashboard-layout area="admin" :title="$course->title" :subtitle="'Giảng viên: '.($course->instructor?->name ?? '—')">
    <x-slot:breadcrumb>
        <a href="{{ route('admin.courses.index', $course->status === 'pending' ? ['status' => 'pending'] : []) }}" class="inline-flex items-center gap-1 text-sm text-muted hover:text-violet-600">
            <x-icon name="arrow-left" class="h-4 w-4" /> Danh sách khoá học
        </a>
    </x-slot:breadcrumb>
    <x-slot:actions>
        <x-badge :color="$course->status_color" dot>{{ $course->status_label }}</x-badge>
        <x-button :href="route('courses.show', $course)" variant="outline" icon="eye" target="_blank">Xem như học viên</x-button>
        @if ($course->lessons_count)
            <x-button :href="route('learn.show', $course)" variant="outline" icon="play-circle" target="_blank">Xem bài học</x-button>
        @endif
    </x-slot:actions>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            {{-- Thông tin chung --}}
            <div class="card overflow-hidden">
                <div class="grid gap-0 sm:grid-cols-5">
                    <img src="{{ $course->thumbnail_url }}" alt="Ảnh bìa {{ $course->title }}" class="aspect-video h-full w-full object-cover sm:col-span-2">
                    <div class="space-y-3 p-5 sm:col-span-3">
                        <p class="text-sm text-muted">{{ $course->short_description }}</p>
                        <dl class="grid grid-cols-2 gap-3 text-sm">
                            <div><dt class="text-muted">Danh mục</dt><dd class="font-medium">{{ $course->category?->name ?? '—' }}</dd></div>
                            <div><dt class="text-muted">Trình độ</dt><dd class="font-medium">{{ $course->level_label }}</dd></div>
                            <div><dt class="text-muted">Giá</dt><dd class="font-medium">{{ $course->price ? vnd($course->price) : 'Miễn phí' }}
                                @if ($course->is_on_sale) <span class="text-emerald-600">→ {{ vnd($course->sale_price) }}</span> @endif</dd></div>
                            <div><dt class="text-muted">Nội dung</dt><dd class="font-medium">{{ $course->lessons_count }} bài · {{ format_duration($course->total_duration) ?: '0 phút' }}</dd></div>
                            <div><dt class="text-muted">Học viên</dt><dd class="font-medium">{{ $course->enrollments_count }}</dd></div>
                            <div><dt class="text-muted">Doanh thu</dt><dd class="font-medium">{{ vnd($revenue) }}</dd></div>
                        </dl>
                        @if ($course->intro_video)
                            <a href="{{ str_starts_with($course->intro_video, 'http') ? $course->intro_video : 'https://youtu.be/'.$course->intro_video }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-sm font-medium text-violet-600 hover:underline">
                                <x-icon name="play-circle" class="h-4 w-4" /> Video giới thiệu
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="font-semibold">Bạn sẽ học được gì</h2>
                <ul class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                    @forelse ($course->what_you_learn ?? [] as $item)
                        <li class="flex gap-2"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" /> {{ $item }}</li>
                    @empty
                        <li class="text-muted">Chưa có.</li>
                    @endforelse
                </ul>
                <h2 class="mt-6 font-semibold">Mô tả chi tiết</h2>
                <div class="prose prose-slate mt-3 max-w-none text-sm dark:prose-invert">{!! $course->description_html ?: '<p class="text-muted">Chưa có mô tả.</p>' !!}</div>
            </div>

            {{-- Giáo trình --}}
            <div class="card overflow-hidden">
                <h2 class="border-b border-line p-5 font-semibold dark:border-line-dark">Giáo trình ({{ $course->sections->count() }} chương)</h2>
                @forelse ($course->sections as $section)
                    <div x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }" class="border-b border-line last:border-0 dark:border-line-dark">
                        <button type="button" x-on:click="open = !open" class="flex w-full items-center gap-3 bg-slate-50/70 px-5 py-3 text-left dark:bg-slate-900/40" :aria-expanded="open">
                            <x-icon name="chevron-down" class="h-4 w-4 transition" x-bind:class="!open && '-rotate-90'" />
                            <span class="flex-1 font-semibold">Chương {{ $loop->iteration }}: {{ $section->title }}</span>
                            <span class="text-xs text-muted">{{ $section->lessons->count() }} bài</span>
                        </button>
                        <ul x-show="open" x-collapse class="divide-y divide-line dark:divide-line-dark">
                            @foreach ($section->lessons as $lesson)
                                <li class="flex items-center gap-3 px-5 py-2.5 text-sm">
                                    <x-icon :name="$lesson->icon" class="h-4 w-4 text-slate-400" />
                                    <span class="flex-1 truncate">{{ $lesson->title }}</span>
                                    <span class="text-xs text-muted">{{ $lessonTypes[$lesson->type] }}
                                        @if ($lesson->type === 'quiz') · {{ $lesson->quiz?->questions_count ?? 0 }} câu @endif
                                        @if ($lesson->duration) · {{ format_duration($lesson->duration, false) }} @endif</span>
                                    @if ($lesson->is_preview) <x-badge color="sky" size="xs">Học thử</x-badge> @endif
                                    @if ($lesson->type === 'video' && ! $lesson->video_url) <x-badge color="rose" size="xs">Thiếu video</x-badge> @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @empty
                    <x-empty-state compact icon="rectangle-stack" title="Chưa có giáo trình" />
                @endforelse
            </div>
        </div>

        <aside class="space-y-6">
            {{-- Quyết định duyệt --}}
            <div class="card p-5 lg:sticky lg:top-24">
                <h2 class="font-semibold">Kiểm duyệt</h2>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach ($checklist as $item)
                        <li class="flex items-start gap-2">
                            <x-icon :name="$item['ok'] ? 'check-circle' : 'x-circle'" @class(['mt-0.5 h-5 w-5 shrink-0', 'text-emerald-500' => $item['ok'], 'text-rose-500' => ! $item['ok']]) />
                            <span @class(['text-muted' => $item['ok']])>{{ $item['label'] }}</span>
                        </li>
                    @endforeach
                </ul>

                @if ($course->reject_reason && $course->status !== 'published')
                    <div class="mt-4 rounded-xl bg-rose-50 p-3 text-sm text-rose-800 dark:bg-rose-500/10 dark:text-rose-200">
                        <p class="font-semibold">Lý do từ chối gần nhất</p>
                        <p class="mt-1 whitespace-pre-line">{{ $course->reject_reason }}</p>
                    </div>
                @endif

                <div class="mt-5 space-y-2">
                    @if ($course->status === 'pending')
                        @unless ($ready)
                            <p class="text-xs text-amber-700 dark:text-amber-300">Khoá học chưa đạt đủ điều kiện, nên cân nhắc trước khi duyệt.</p>
                        @endunless
                        <form method="POST" action="{{ route('admin.courses.approve', $course) }}">
                            @csrf
                            <x-button variant="success" icon="check" block>Duyệt & xuất bản</x-button>
                        </form>
                        <x-button type="button" variant="outline" icon="x-mark" block
                                  x-on:click="$dispatch('confirm', {
                                      url: @js(route('admin.courses.reject', $course)), title: 'Từ chối khoá học',
                                      message: 'Giảng viên sẽ nhận email kèm lý do để chỉnh sửa và gửi lại.',
                                      field: 'reason', fieldLabel: 'Lý do từ chối', placeholder: 'VD: Video bài 3 bị lỗi, mô tả chưa rõ đối tượng học viên...',
                                      confirmText: 'Từ chối', variant: 'danger' })">Từ chối kèm lý do</x-button>
                    @elseif ($course->status === 'published')
                        <form method="POST" action="{{ route('admin.courses.featured', $course) }}">
                            @csrf @method('PATCH')
                            <x-button :variant="$course->is_featured ? 'outline' : 'secondary'" icon="star" block>
                                {{ $course->is_featured ? 'Bỏ khỏi mục nổi bật' : 'Đặt làm khoá nổi bật' }}
                            </x-button>
                        </form>
                        <x-button type="button" variant="ghost" icon="exclamation-triangle" block class="text-rose-600"
                                  x-on:click="$dispatch('confirm', {
                                      url: @js(route('admin.courses.reject', $course)), title: 'Gỡ khoá học khỏi trang bán?',
                                      message: 'Khoá học sẽ ẩn khỏi danh sách. Học viên đã mua vẫn tiếp tục học được.',
                                      field: 'reason', fieldLabel: 'Lý do gỡ', confirmText: 'Gỡ khoá học', variant: 'danger' })">Gỡ khỏi trang bán</x-button>
                    @else
                        <p class="text-sm text-muted">Khoá học đang ở trạng thái “{{ $course->status_label }}”. Chờ giảng viên gửi duyệt.</p>
                    @endif
                </div>
            </div>

            <div class="card p-5">
                <h2 class="font-semibold">Giảng viên</h2>
                <a href="{{ route('admin.users.show', $course->instructor_id) }}" class="mt-3 flex items-center gap-3 hover:text-violet-600">
                    <x-avatar :src="$course->instructor?->avatar_url" :name="$course->instructor?->name ?? '?'" />
                    <div class="min-w-0">
                        <p class="truncate font-semibold">{{ $course->instructor?->name }}</p>
                        <p class="truncate text-xs text-muted">{{ $course->instructor?->headline ?? $course->instructor?->email }}</p>
                    </div>
                </a>
            </div>
        </aside>
    </div>
</x-dashboard-layout>
