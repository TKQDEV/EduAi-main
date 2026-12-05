{{-- Wizard tạo / chỉnh sửa khoá học 4 bước --}}
@php
    $exists = $course->exists;
    $checklist = $checklist ?? [];
    $doneSteps = collect([1, 2, 3])->filter(fn ($s) => $exists && collect($checklist)->where('step', $s)->every('ok'))->values()->all();
    if ($exists && in_array($course->status, ['pending', 'published'], true)) {
        $doneSteps[] = 4;
    }
    $okCount = collect($checklist)->where('ok', true)->count();
@endphp
<x-dashboard-layout area="instructor" :title="$exists ? $course->title : 'Tạo khoá học mới'"
                    :subtitle="'Bước '.$step.'/4 · '.$steps[$step]['label']">
    <x-slot:breadcrumb>
        <a href="{{ route('instructor.courses.index') }}" class="inline-flex items-center gap-1 text-sm text-muted hover:text-primary-600">
            <x-icon name="arrow-left" class="h-4 w-4" /> Khoá học của tôi
        </a>
    </x-slot:breadcrumb>
    @if ($exists)
        <x-slot:actions>
            <x-badge :color="$course->status_color" dot size="md">{{ $course->status_label }}</x-badge>
            <x-button :href="route('courses.show', $course)" variant="outline" icon="eye" target="_blank">
                {{ $course->isPublished() ? 'Xem trang khoá học' : 'Xem trước' }}
            </x-button>
        </x-slot:actions>
    @endif

    {{-- Thông báo theo trạng thái --}}
    @if ($exists && $course->status === 'rejected')
        <div class="mb-6 flex gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800 dark:border-rose-500/30 dark:bg-rose-500/10 dark:text-rose-200" role="alert">
            <x-icon name="exclamation-triangle" class="h-6 w-6 shrink-0" />
            <div>
                <p class="font-semibold">Khoá học chưa được duyệt</p>
                <p class="mt-1 text-sm">Lý do: {{ $course->reject_reason ?: 'Không có ghi chú.' }}</p>
                <p class="mt-1 text-sm opacity-80">Hãy chỉnh sửa theo góp ý rồi gửi duyệt lại ở bước 4.</p>
            </div>
        </div>
    @elseif ($exists && $course->status === 'pending')
        <div class="mb-6 flex flex-col gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200 sm:flex-row sm:items-center" role="status">
            <x-icon name="clock" class="h-6 w-6 shrink-0" />
            <div class="flex-1">
                <p class="font-semibold">Khoá học đang chờ quản trị viên duyệt</p>
                <p class="text-sm">Bạn không thể chỉnh sửa trong lúc chờ. Muốn sửa tiếp, hãy rút yêu cầu duyệt.</p>
            </div>
            <form method="POST" action="{{ route('instructor.courses.withdraw', $course) }}">
                @csrf
                <x-button variant="outline" size="sm" icon="arrow-left">Rút yêu cầu duyệt</x-button>
            </form>
        </div>
    @elseif ($exists && $course->isPublished())
        <div class="mb-6 flex gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-200" role="status">
            <x-icon name="check-circle" class="h-5 w-5 shrink-0" />
            <p>Khoá học đang được bán. Thay đổi sẽ hiển thị ngay với học viên — đường dẫn khoá học được giữ nguyên.</p>
        </div>
    @endif

    <x-stepper :steps="$steps" :current="$step" :done="$doneSteps"
               :url="$exists ? fn ($n) => route('instructor.courses.edit', [$course, $n]) : null" />

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <div @class(['min-w-0', 'lg:col-span-2' => $step !== 3, 'lg:col-span-3' => $step === 3])>
            @include('instructor.courses.steps.'.['1' => 'basic', '2' => 'detail', '3' => 'curriculum', '4' => 'pricing'][$step])
        </div>

        @if ($step !== 3)
            <aside class="space-y-6">
                @if ($exists)
                    <div class="card p-5">
                        <div class="flex items-center justify-between">
                            <h2 class="font-semibold">Điều kiện gửi duyệt</h2>
                            <span class="text-sm font-semibold {{ $okCount === count($checklist) ? 'text-emerald-600' : 'text-muted' }}">{{ $okCount }}/{{ count($checklist) }}</span>
                        </div>
                        <x-progress-bar class="mt-3" :value="count($checklist) ? intdiv($okCount * 100, count($checklist)) : 0" />
                        <ul class="mt-4 space-y-2.5 text-sm">
                            @foreach ($checklist as $item)
                                <li class="flex items-start gap-2.5">
                                    <x-icon :name="$item['ok'] ? 'check-circle' : 'x-circle'" @class(['mt-0.5 h-5 w-5 shrink-0', 'text-emerald-500' => $item['ok'], 'text-slate-300 dark:text-slate-600' => ! $item['ok']]) />
                                    @if ($item['ok'])
                                        <span class="text-muted">{{ $item['label'] }}</span>
                                    @else
                                        <a href="{{ route('instructor.courses.edit', [$course, $item['step']]) }}" class="hover:text-primary-600 hover:underline">{{ $item['label'] }}</a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card p-5 text-sm">
                    <h2 class="flex items-center gap-2 font-semibold"><x-icon name="sparkles" class="h-5 w-5 text-amber-500" /> Mẹo</h2>
                    <ul class="mt-3 list-disc space-y-2 pl-5 text-muted">
                        @switch($step)
                            @case(1)
                                <li>Tiêu đề nên nêu rõ kết quả học viên đạt được, VD: “Laravel 12 từ cơ bản đến xây dựng dự án thực tế”.</li>
                                <li>Ảnh bìa tỉ lệ 16:9, tối thiểu 1280×720 px để hiển thị sắc nét.</li>
                                <li>Video giới thiệu 1–2 phút giúp tăng tỉ lệ mua khoá học.</li>
                                @break
                            @case(2)
                                <li>Chia mô tả thành các đoạn ngắn có tiêu đề để dễ đọc.</li>
                                <li>Mục “Bạn sẽ học được gì” nên bắt đầu bằng động từ: “Xây dựng…”, “Hiểu…”, “Triển khai…”.</li>
                                @break
                            @default
                                <li>Khoá học trả phí phổ biến trên EduVerse có giá từ 299.000đ đến 1.499.000đ.</li>
                                <li>Khuyến mãi có thời hạn sẽ hiển thị đồng hồ đếm ngược trên trang khoá học.</li>
                                <li>Sau khi gửi duyệt, quản trị viên thường phản hồi trong 1–2 ngày làm việc.</li>
                        @endswitch
                    </ul>
                </div>
            </aside>
        @endif
    </div>
</x-dashboard-layout>
