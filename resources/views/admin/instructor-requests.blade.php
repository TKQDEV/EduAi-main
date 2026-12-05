{{-- Duyệt đơn đăng ký giảng viên --}}
<x-dashboard-layout area="admin" title="Duyệt giảng viên" subtitle="Xem xét đơn đăng ký trở thành giảng viên">
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <x-filter-tabs param="status" :active="$status" :tabs="[
            'pending' => ['Chờ duyệt', $counts['pending'] ?? 0, 'rose'],
            'approved' => ['Đã duyệt', $counts['approved'] ?? 0],
            'rejected' => ['Đã từ chối', $counts['rejected'] ?? 0],
            'all' => ['Tất cả', $counts->sum()],
        ]" />
        <form method="GET" class="relative sm:w-72" data-no-loading>
            <input type="hidden" name="status" value="{{ $status }}">
            <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Tên hoặc email..." aria-label="Tìm đơn" class="form-control py-2 pl-11">
        </form>
    </div>

    <div class="space-y-4">
        @forelse ($applications as $app)
            <article class="card p-5">
                <div class="flex flex-col gap-4 lg:flex-row">
                    <div class="flex min-w-0 flex-1 gap-4">
                        <x-avatar :src="$app->user?->avatar_url" :name="$app->user?->name ?? '?'" size="lg" />
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ $app->user ? route('admin.users.show', $app->user) : '#' }}" class="font-semibold hover:text-violet-600">{{ $app->user?->name ?? 'Người dùng đã xoá' }}</a>
                                <x-badge :color="['pending' => 'amber', 'approved' => 'emerald', 'rejected' => 'rose'][$app->status]" size="xs">
                                    {{ ['pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'rejected' => 'Đã từ chối'][$app->status] }}
                                </x-badge>
                            </div>
                            <p class="text-sm text-muted">{{ $app->user?->email }} · thành viên từ {{ $app->user?->created_at?->format('m/Y') }} · gửi {{ $app->created_at->diffForHumans() }}</p>
                            <dl class="mt-3 space-y-2 text-sm">
                                <div><dt class="font-semibold">Lĩnh vực</dt><dd>{{ $app->expertise }}</dd></div>
                                <div><dt class="font-semibold">Kinh nghiệm</dt><dd class="whitespace-pre-line text-muted" x-data="{ more: false }">
                                    <span x-show="!more">{{ \Illuminate\Support\Str::limit($app->experience, 280) }}</span>
                                    <span x-show="more" x-cloak>{{ $app->experience }}</span>
                                    @if (mb_strlen($app->experience) > 280)
                                        <button type="button" x-on:click="more = !more" class="ml-1 font-medium text-violet-600" x-text="more ? 'Thu gọn' : 'Xem thêm'"></button>
                                    @endif
                                </dd></div>
                                @if ($app->cv_url)
                                    <div><dt class="font-semibold">CV / Hồ sơ</dt><dd><a href="{{ $app->cv_url }}" target="_blank" rel="noopener noreferrer" class="break-all text-violet-600 hover:underline">{{ $app->cv_url }}</a></dd></div>
                                @endif
                                @if ($app->status === 'rejected' && $app->note)
                                    <div class="rounded-lg bg-rose-50 p-3 text-rose-800 dark:bg-rose-500/10 dark:text-rose-200"><dt class="font-semibold">Lý do từ chối</dt><dd>{{ $app->note }}</dd></div>
                                @endif
                            </dl>
                        </div>
                    </div>
                    @if ($app->status === 'pending')
                        <div class="flex shrink-0 gap-2 lg:flex-col">
                            <form method="POST" action="{{ route('admin.instructor-requests.approve', $app) }}">
                                @csrf
                                <x-button variant="success" icon="check" class="w-full">Chấp nhận</x-button>
                            </form>
                            <x-button type="button" variant="outline" icon="x-mark"
                                      x-on:click="$dispatch('confirm', {
                                          url: @js(route('admin.instructor-requests.reject', $app)),
                                          title: @js('Từ chối đơn của '.$app->user?->name),
                                          message: 'Người đăng ký sẽ nhận email kèm lý do và có thể gửi lại đơn.',
                                          field: 'note', fieldLabel: 'Lý do từ chối', placeholder: 'VD: Vui lòng bổ sung kinh nghiệm giảng dạy hoặc link portfolio...',
                                          confirmText: 'Từ chối đơn' })">Từ chối</x-button>
                        </div>
                    @elseif ($app->reviewed_at)
                        <p class="shrink-0 text-xs text-muted">Xử lý {{ $app->reviewed_at->format('d/m/Y H:i') }}</p>
                    @endif
                </div>
            </article>
        @empty
            <div class="card"><x-empty-state icon="academic-cap" title="Không có đơn nào" description="Đơn đăng ký giảng viên mới sẽ xuất hiện tại đây." /></div>
        @endforelse
    </div>
    @if ($applications->hasPages())
        <div class="mt-6">{{ $applications->links() }}</div>
    @endif
</x-dashboard-layout>
