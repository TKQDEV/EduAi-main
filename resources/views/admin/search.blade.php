{{-- Kết quả tìm kiếm nhanh --}}
<x-dashboard-layout area="admin" title="Tìm kiếm" :subtitle="$q ? 'Kết quả cho “'.$q.'”' : 'Nhập từ khoá ở ô tìm kiếm phía trên'">
    @if (! $q)
        <div class="card"><x-empty-state icon="magnifying-glass" title="Tìm người dùng, khoá học hoặc đơn hàng" description="Hỗ trợ tên, email, tên khoá học, mã đơn và mã giao dịch VNPay." /></div>
    @elseif ($users->isEmpty() && $courses->isEmpty() && $orders->isEmpty())
        <div class="card"><x-empty-state icon="magnifying-glass" title="Không tìm thấy kết quả" description="Thử từ khoá khác hoặc kiểm tra lại chính tả." /></div>
    @else
        <div class="grid gap-6 xl:grid-cols-3">
            @foreach ([
                ['Người dùng', 'users', $users, route('admin.users.index', ['q' => $q])],
                ['Khoá học', 'rectangle-stack', $courses, route('admin.courses.index', ['q' => $q])],
                ['Đơn hàng', 'receipt', $orders, route('admin.orders.index', ['q' => $q])],
            ] as [$label, $icon, $items, $more])
                <section class="card overflow-hidden">
                    <div class="flex items-center justify-between border-b border-line p-4 dark:border-line-dark">
                        <h2 class="flex items-center gap-2 font-semibold"><x-icon :name="$icon" class="h-5 w-5 text-violet-500" /> {{ $label }} <span class="text-sm font-normal text-muted">({{ $items->count() }})</span></h2>
                        @if ($items->count() >= 8) <a href="{{ $more }}" class="text-sm text-violet-600 hover:underline">Xem thêm</a> @endif
                    </div>
                    <ul class="divide-y divide-line dark:divide-line-dark">
                        @forelse ($items as $item)
                            <li>
                                @if ($item instanceof \App\Models\User)
                                    <a href="{{ route('admin.users.show', $item) }}" class="flex items-center gap-3 px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                        <x-avatar :src="$item->avatar_url" :name="$item->name" size="sm" />
                                        <span class="min-w-0"><span class="block truncate text-sm font-medium">{{ $item->name }}</span><span class="block truncate text-xs text-muted">{{ $item->email }} · {{ $item->role_label }}</span></span>
                                    </a>
                                @elseif ($item instanceof \App\Models\Course)
                                    <a href="{{ route('admin.courses.show', $item) }}" class="block px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                        <span class="block truncate text-sm font-medium">{{ $item->title }}</span>
                                        <span class="text-xs text-muted">{{ $item->instructor?->name }} · {{ $item->status_label }}</span>
                                    </a>
                                @else
                                    <a href="{{ route('admin.orders.show', $item) }}" class="flex items-center justify-between gap-3 px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                        <span class="min-w-0"><span class="block font-mono text-xs font-semibold">#{{ $item->code }}</span><span class="block truncate text-xs text-muted">{{ $item->user?->name }}</span></span>
                                        <span class="text-right text-sm font-semibold">{{ vnd($item->total) }}<span class="block text-xs font-normal text-muted">{{ $item->status_label }}</span></span>
                                    </a>
                                @endif
                            </li>
                        @empty
                            <li class="px-4 py-6 text-center text-sm text-muted">Không có kết quả.</li>
                        @endforelse
                    </ul>
                </section>
            @endforeach
        </div>
    @endif
</x-dashboard-layout>
