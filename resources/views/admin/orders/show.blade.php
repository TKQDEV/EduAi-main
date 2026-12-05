{{-- Chi tiết đơn hàng + dữ liệu đối soát VNPay --}}
<x-dashboard-layout area="admin" :title="'Đơn hàng #'.$order->code" :subtitle="'Tạo lúc '.$order->created_at->format('H:i d/m/Y')">
    <x-slot:breadcrumb>
        <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-1 text-sm text-muted hover:text-violet-600"><x-icon name="arrow-left" class="h-4 w-4" /> Đơn hàng</a>
    </x-slot:breadcrumb>
    <x-slot:actions>
        <x-badge :color="$order->status_color" dot>{{ $order->status_label }}</x-badge>
        @if ($order->isPaid() && $order->payment_method !== 'free')
            <x-button type="button" variant="outline" icon="arrow-path"
                      x-on:click="$dispatch('confirm', {
                          url: @js(route('admin.orders.refund', $order)), title: 'Hoàn tiền đơn #{{ $order->code }}?',
                          message: 'Hệ thống chỉ ghi nhận trạng thái hoàn tiền; bạn cần hoàn tiền thực tế qua cổng VNPay. Quyền học các khoá trong đơn sẽ bị thu hồi.',
                          checkbox: 'confirm', checkboxLabel: 'Tôi xác nhận đã hoàn tiền cho học viên và đồng ý thu hồi quyền học.',
                          confirmText: 'Xác nhận hoàn tiền' })">Hoàn tiền</x-button>
        @endif
    </x-slot:actions>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="card overflow-hidden">
                <h2 class="border-b border-line p-5 font-semibold dark:border-line-dark">Khoá học trong đơn</h2>
                <ul class="divide-y divide-line dark:divide-line-dark">
                    @foreach ($order->items as $item)
                        <li class="flex items-center gap-4 px-5 py-4">
                            <img src="{{ $item->course?->thumbnail_url ?? 'https://picsum.photos/seed/x/160/90' }}" alt="" class="h-12 w-20 rounded-lg object-cover">
                            <div class="min-w-0 flex-1">
                                @if ($item->course)
                                    <a href="{{ route('admin.courses.show', $item->course) }}" class="truncate font-semibold hover:text-violet-600">{{ $item->course_title }}</a>
                                @else
                                    <p class="truncate font-semibold">{{ $item->course_title }}</p>
                                @endif
                                <p class="text-xs text-muted">Giảng viên: {{ $item->course?->instructor?->name ?? '—' }}
                                    @if ($order->isPaid())
                                        · {{ $order->enrollments->contains('course_id', $item->course_id) ? 'Đã ghi danh' : 'Chưa ghi danh' }}
                                    @endif
                                </p>
                            </div>
                            <span class="font-semibold">{{ vnd($item->price) }}</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="space-y-2 border-t border-line bg-slate-50 p-5 text-sm dark:border-line-dark dark:bg-slate-900/40">
                    <div class="flex justify-between"><dt class="text-muted">Tạm tính</dt><dd>{{ vnd($order->subtotal) }}</dd></div>
                    @if ($order->discount)
                        <div class="flex justify-between text-emerald-600"><dt>Giảm giá ({{ $order->coupon_code }})</dt><dd>-{{ vnd($order->discount) }}</dd></div>
                    @endif
                    <div class="flex justify-between text-base font-bold"><dt>Thành tiền</dt><dd>{{ vnd($order->total) }}</dd></div>
                </dl>
            </div>

            @if ($order->payment_data)
                <div class="card overflow-hidden" x-data="{ open: false }">
                    <button type="button" x-on:click="open = !open" class="flex w-full items-center justify-between p-5 text-left font-semibold" :aria-expanded="open">
                        Dữ liệu VNPay trả về (đối soát)
                        <x-icon name="chevron-down" class="h-5 w-5 transition" x-bind:class="open && 'rotate-180'" />
                    </button>
                    <div x-show="open" x-collapse class="border-t border-line dark:border-line-dark">
                        <dl class="divide-y divide-line text-sm dark:divide-line-dark">
                            @foreach ($order->payment_data as $key => $value)
                                @continue($key === 'vnp_SecureHash')
                                <div class="flex justify-between gap-4 px-5 py-2"><dt class="font-mono text-xs text-muted">{{ $key }}</dt><dd class="break-all text-right font-mono text-xs">{{ is_scalar($value) ? $value : json_encode($value) }}</dd></div>
                            @endforeach
                        </dl>
                    </div>
                </div>
            @endif
        </div>

        <aside class="space-y-6">
            <div class="card p-5">
                <h2 class="font-semibold">Học viên</h2>
                @if ($order->user)
                    <a href="{{ route('admin.users.show', $order->user) }}" class="mt-3 flex items-center gap-3 hover:text-violet-600">
                        <x-avatar :src="$order->user->avatar_url" :name="$order->user->name" />
                        <div class="min-w-0"><p class="truncate font-semibold">{{ $order->user->name }}</p><p class="truncate text-xs text-muted">{{ $order->user->email }}</p></div>
                    </a>
                @else
                    <p class="mt-2 text-sm text-muted">Người dùng đã bị xoá.</p>
                @endif
            </div>
            <div class="card p-5">
                <h2 class="font-semibold">Thanh toán</h2>
                <dl class="mt-3 space-y-2.5 text-sm">
                    @foreach ([
                        'Phương thức' => $order->payment_method === 'free' ? 'Miễn phí' : 'VNPay',
                        'Ngân hàng' => $order->bank_code ?: '—',
                        'Mã giao dịch' => $order->transaction_no ?: '—',
                        'Thanh toán lúc' => $order->paid_at?->format('H:i d/m/Y') ?? '—',
                        'Cập nhật' => $order->updated_at->format('H:i d/m/Y'),
                    ] as $label => $value)
                        <div class="flex justify-between gap-3"><dt class="text-muted">{{ $label }}</dt><dd class="text-right font-medium">{{ $value }}</dd></div>
                    @endforeach
                </dl>
            </div>
        </aside>
    </div>
</x-dashboard-layout>
