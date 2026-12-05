{{-- Danh sách mã giảm giá --}}
<x-dashboard-layout area="admin" title="Mã giảm giá" subtitle="Tạo mã theo % hoặc số tiền, giới hạn thời gian và số lượt">
    <x-slot:actions>
        <x-button :href="route('admin.coupons.create')" icon="plus">Tạo mã giảm giá</x-button>
    </x-slot:actions>

    <div class="card overflow-hidden">
        <div class="flex flex-col gap-4 border-b border-line p-5 dark:border-line-dark lg:flex-row lg:items-center lg:justify-between">
            <x-filter-tabs param="state" :active="$state" :tabs="['' => ['Tất cả'], 'usable' => ['Đang dùng được'], 'expired' => ['Hết hạn'], 'inactive' => ['Đã tắt']]" />
            <form method="GET" class="relative lg:w-64" data-no-loading>
                <input type="hidden" name="state" value="{{ $state }}">
                <x-icon name="magnifying-glass" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm mã..." aria-label="Tìm mã giảm giá" class="form-control py-2 pl-11">
            </form>
        </div>

        @if ($coupons->isEmpty())
            <x-empty-state compact icon="ticket" title="Chưa có mã giảm giá" action="Tạo mã đầu tiên" :href="route('admin.coupons.create')" />
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-muted dark:bg-slate-900/40">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Mã</th>
                            <th class="px-5 py-3 font-semibold">Ưu đãi</th>
                            <th class="px-5 py-3 font-semibold">Đã dùng</th>
                            <th class="px-5 py-3 font-semibold">Thời hạn</th>
                            <th class="px-5 py-3 font-semibold">Trạng thái</th>
                            <th class="px-5 py-3 text-right font-semibold"><span class="sr-only">Hành động</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($coupons as $coupon)
                            @php
                                [$stateLabel, $stateColor] = match (true) {
                                    ! $coupon->is_active => ['Đã tắt', 'gray'],
                                    $coupon->expires_at?->isPast() => ['Hết hạn', 'rose'],
                                    $coupon->starts_at?->isFuture() => ['Chưa bắt đầu', 'sky'],
                                    ! is_null($coupon->max_uses) && $coupon->used_count >= $coupon->max_uses => ['Hết lượt', 'amber'],
                                    default => ['Đang dùng được', 'emerald'],
                                };
                            @endphp
                            <tr class="hover:bg-slate-50 dark:hover:bg-slate-800/40">
                                <td class="px-5 py-3">
                                    <span class="rounded-lg border border-dashed border-violet-300 bg-violet-50 px-2 py-1 font-mono text-sm font-bold text-violet-700 dark:border-violet-500/40 dark:bg-violet-500/10 dark:text-violet-300">{{ $coupon->code }}</span>
                                    @if ($coupon->description) <p class="mt-1.5 max-w-56 truncate text-xs text-muted">{{ $coupon->description }}</p> @endif
                                </td>
                                <td class="px-5 py-3">
                                    <p class="font-semibold">{{ $coupon->label() }}</p>
                                    <p class="text-xs text-muted">
                                        @if ($coupon->max_discount) tối đa {{ vnd($coupon->max_discount) }} · @endif
                                        {{ $coupon->min_order ? 'đơn từ '.vnd($coupon->min_order) : 'mọi đơn' }}
                                    </p>
                                </td>
                                <td class="px-5 py-3">
                                    <p class="font-medium">{{ $coupon->used_count }}{{ $coupon->max_uses ? ' / '.$coupon->max_uses : '' }}</p>
                                    @if ($coupon->max_uses)
                                        <div class="mt-1 h-1.5 w-24 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800"><div class="h-full rounded-full bg-violet-500" style="width: {{ min(100, round($coupon->used_count * 100 / $coupon->max_uses)) }}%"></div></div>
                                    @endif
                                    @if ($coupon->discount_given) <p class="mt-1 text-xs text-muted">Đã giảm {{ vnd($coupon->discount_given) }}</p> @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-3 text-xs text-muted">
                                    {{ $coupon->starts_at?->format('d/m/Y') ?? 'Ngay' }} → {{ $coupon->expires_at?->format('d/m/Y') ?? 'Không hạn' }}
                                </td>
                                <td class="px-5 py-3"><x-badge :color="$stateColor" dot>{{ $stateLabel }}</x-badge></td>
                                <td class="whitespace-nowrap px-5 py-3 text-right">
                                    <form method="POST" action="{{ route('admin.coupons.toggle', $coupon) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button class="rounded-lg px-2.5 py-1.5 text-xs font-semibold hover:bg-slate-100 dark:hover:bg-slate-800 {{ $coupon->is_active ? 'text-slate-600' : 'text-emerald-600' }}">{{ $coupon->is_active ? 'Tắt' : 'Bật' }}</button>
                                    </form>
                                    <a href="{{ route('admin.coupons.edit', $coupon) }}" class="inline-flex rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-violet-600 dark:hover:bg-slate-800" aria-label="Sửa mã {{ $coupon->code }}"><x-icon name="pencil" class="h-4 w-4" /></a>
                                    <button type="button" class="rounded-lg p-2 text-slate-500 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-rose-500/10" aria-label="Xoá mã {{ $coupon->code }}"
                                            x-data x-on:click="$dispatch('confirm', { url: @js(route('admin.coupons.destroy', $coupon)), method: 'DELETE', title: @js('Xoá mã '.$coupon->code.'?'),
                                                message: @js($coupon->used_count ? 'Mã đã được dùng nên sẽ chỉ bị tắt để giữ lịch sử đơn hàng.' : 'Thao tác không thể hoàn tác.'), confirmText: 'Xoá' })">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($coupons->hasPages())
                <div class="border-t border-line p-5 dark:border-line-dark">{{ $coupons->links() }}</div>
            @endif
        @endif
    </div>
</x-dashboard-layout>
