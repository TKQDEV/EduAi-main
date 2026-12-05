{{-- Chi tiết người dùng --}}
<x-dashboard-layout area="admin" :title="$user->name" :subtitle="$user->email">
    <x-slot:breadcrumb>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 text-sm text-muted hover:text-violet-600"><x-icon name="arrow-left" class="h-4 w-4" /> Người dùng</a>
    </x-slot:breadcrumb>
    <x-slot:actions>
        @include('admin.users.partials.actions', ['u' => $user])
    </x-slot:actions>

    <div class="grid gap-6 lg:grid-cols-3">
        <aside class="card h-fit p-6 text-center">
            <x-avatar :src="$user->avatar_url" :name="$user->name" size="xl" class="mx-auto" />
            <p class="mt-3 text-lg font-semibold">{{ $user->name }}</p>
            @if ($user->headline) <p class="text-sm text-muted">{{ $user->headline }}</p> @endif
            <div class="mt-3 flex justify-center gap-2">
                <x-badge :color="['student' => 'gray', 'instructor' => 'indigo', 'admin' => 'violet'][$user->role]">{{ $user->role_label }}</x-badge>
                @if ($user->isLocked()) <x-badge color="rose" dot>Đã khoá</x-badge> @else <x-badge color="emerald" dot>Hoạt động</x-badge> @endif
            </div>
            <dl class="mt-6 space-y-3 text-left text-sm">
                @foreach ([
                    'Email' => $user->email.($user->email_verified_at ? ' ✓' : ' (chưa xác thực)'),
                    'Điện thoại' => $user->phone ?: '—',
                    'Đăng nhập Google' => $user->google_id ? 'Có' : 'Không',
                    'Tham gia' => $user->created_at->format('d/m/Y H:i'),
                ] as $label => $value)
                    <div class="flex justify-between gap-3"><dt class="text-muted">{{ $label }}</dt><dd class="text-right font-medium">{{ $value }}</dd></div>
                @endforeach
            </dl>
            <div class="mt-6 grid grid-cols-2 gap-3 text-left">
                @foreach ([['Đã chi', vnd($spent)], ['Khoá đã học', $user->enrollments_count], ['Chứng chỉ', $user->certificates_count], ['Đánh giá', $user->reviews_count]] as [$label, $value])
                    <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-900/40"><p class="text-xs text-muted">{{ $label }}</p><p class="font-bold">{{ $value }}</p></div>
                @endforeach
            </div>
        </aside>

        <div class="space-y-6 lg:col-span-2">
            @if ($user->courses_count)
                <div class="card overflow-hidden">
                    <h2 class="border-b border-line p-5 font-semibold dark:border-line-dark">Khoá học đang dạy ({{ $user->courses_count }})</h2>
                    <ul class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($courses as $course)
                            <li class="flex items-center gap-3 px-5 py-3 text-sm">
                                <a href="{{ route('admin.courses.show', $course) }}" class="flex-1 truncate font-medium hover:text-violet-600">{{ $course->title }}</a>
                                <span class="text-xs text-muted">{{ $course->students_count }} học viên</span>
                                <x-badge :color="$course->status_color" size="xs">{{ $course->status_label }}</x-badge>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($application)
                <div class="card p-5 text-sm">
                    <h2 class="font-semibold">Đơn đăng ký giảng viên</h2>
                    <p class="mt-2"><span class="text-muted">Trạng thái:</span> {{ ['pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'rejected' => 'Đã từ chối'][$application->status] }} · gửi {{ $application->created_at->format('d/m/Y') }}</p>
                    <p class="mt-1"><span class="text-muted">Lĩnh vực:</span> {{ $application->expertise }}</p>
                    @if ($application->status === 'pending')
                        <x-button :href="route('admin.instructor-requests.index')" size="sm" variant="secondary" class="mt-3">Xử lý đơn</x-button>
                    @endif
                </div>
            @endif

            <div class="card overflow-hidden">
                <h2 class="border-b border-line p-5 font-semibold dark:border-line-dark">Khoá học đã ghi danh</h2>
                @forelse ($enrollments as $e)
                    <div class="flex items-center gap-4 border-b border-line px-5 py-3 text-sm last:border-0 dark:border-line-dark">
                        <span class="flex-1 truncate font-medium">{{ $e->course?->title ?? 'Khoá học đã xoá' }}</span>
                        <x-progress-bar :value="$e->progress_percent" size="sm" class="w-32" />
                        <span class="w-20 text-right text-xs text-muted">{{ $e->created_at->format('d/m/Y') }}</span>
                    </div>
                @empty
                    <x-empty-state compact icon="book-open" title="Chưa ghi danh khoá nào" />
                @endforelse
            </div>

            <div class="card overflow-hidden">
                <h2 class="border-b border-line p-5 font-semibold dark:border-line-dark">Đơn hàng gần đây</h2>
                @forelse ($orders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="flex items-center gap-4 border-b border-line px-5 py-3 text-sm last:border-0 hover:bg-slate-50 dark:border-line-dark dark:hover:bg-slate-800/40">
                        <span class="font-mono text-xs font-semibold">#{{ $order->code }}</span>
                        <span class="flex-1 text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                        <span class="font-semibold">{{ vnd($order->total) }}</span>
                        <x-badge :color="$order->status_color" size="xs">{{ $order->status_label }}</x-badge>
                    </a>
                @empty
                    <x-empty-state compact icon="receipt" title="Chưa có đơn hàng" />
                @endforelse
            </div>
        </div>
    </div>
</x-dashboard-layout>
