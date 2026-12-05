{{-- Quản lý đơn hàng --}}
<x-dashboard-layout area="admin" title="Đơn hàng" subtitle="Theo dõi thanh toán VNPay và đối soát giao dịch">
    <x-slot:actions>
        <x-button :href="route('admin.orders.export', request()->query())" variant="outline" icon="arrow-down-tray">Xuất Excel</x-button>
    </x-slot:actions>

    <div class="card overflow-hidden">
        <div class="space-y-4 border-b border-line p-5 dark:border-line-dark">
            <x-filter-tabs param="status" :active="$status" :tabs="['' => ['Tất cả', $counts->sum()]]
                + collect(config('eduverse.order_statuses'))->map(fn ($s, $k) => [$s['label'], $counts[$k] ?? 0])->all()" />
            <form method="GET" class="grid gap-3 md:grid-cols-6" data-no-loading>
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="relative md:col-span-2">
                    <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Mã đơn, mã giao dịch, email..." aria-label="Tìm đơn hàng" class="form-control py-2 pl-11">
                </div>
                <input type="date" name="from" value="{{ request('from') }}" class="form-control py-2" aria-label="Từ ngày">
                <input type="date" name="to" value="{{ request('to') }}" class="form-control py-2" aria-label="Đến ngày">
                <select name="method" class="form-control py-2 pr-10" aria-label="Phương thức">
                    <option value="">Mọi phương thức</option>
                    <option value="vnpay" @selected(request('method') === 'vnpay')>VNPay</option>
                    <option value="free" @selected(request('method') === 'free')>Miễn phí</option>
                </select>
                <x-button variant="secondary" icon="magnifying-glass">Lọc</x-button>
            </form>
            <p class="text-sm text-muted">Doanh thu (đơn đã thanh toán) theo bộ lọc: <span class="font-semibold text-ink dark:text-white">{{ vnd($paidTotal) }}</span></p>
        </div>

        @if ($orders->isEmpty())
            <x-empty-state compact icon="receipt" title="Không có đơn hàng phù hợp" />
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Mã đơn</th>
                            <th class="px-5 py-3 font-semibold">Học viên</th>
                            <th class="px-5 py-3 text-right font-semibold">Khoá</th>
                            <th class="px-5 py-3 text-right font-semibold">Thành tiền</th>
                            <th class="px-5 py-3 font-semibold">Thanh toán</th>
                            <th class="px-5 py-3 font-semibold">Trạng thái</th>
                            <th class="px-5 py-3 font-semibold">Ngày tạo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($orders as $order)
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                <td class="px-5 py-3"><a href="{{ route('admin.orders.show', $order) }}" class="font-mono text-xs font-semibold text-violet-700 hover:underline dark:text-violet-300">#{{ $order->code }}</a></td>
                                <td class="px-5 py-3">
                                    <p class="font-medium">{{ $order->user?->name ?? '—' }}</p>
                                    <p class="text-xs text-muted">{{ $order->user?->email }}</p>
                                </td>
                                <td class="px-5 py-3 text-right">{{ $order->items_count }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <span class="font-semibold">{{ vnd($order->total) }}</span>
                                    @if ($order->discount) <span class="block text-xs text-emerald-600">-{{ vnd($order->discount) }} ({{ $order->coupon_code }})</span> @endif
                                </td>
                                <td class="px-5 py-3 text-xs">{{ $order->payment_method === 'free' ? 'Miễn phí' : 'VNPay' }}@if ($order->bank_code) · {{ $order->bank_code }} @endif</td>
                                <td class="px-5 py-3"><x-badge :color="$order->status_color" dot>{{ $order->status_label }}</x-badge></td>
                                <td class="whitespace-nowrap px-5 py-3 text-muted">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($orders->hasPages())
                <div class="border-t border-line p-5 dark:border-line-dark">{{ $orders->links() }}</div>
            @endif
        @endif
    </div>
</x-dashboard-layout>
