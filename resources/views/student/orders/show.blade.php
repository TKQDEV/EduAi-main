{{-- Chi tiết đơn hàng / hoá đơn (/orders/{code}) — in được bằng Ctrl+P --}}
<x-app-layout :title="'Đơn hàng '.$order->code">
    @push('head')
        <style>
            @media print {
                header, footer, nav[aria-label="Breadcrumb"], .no-print { display: none !important; }
                body { background: #fff !important; }
                .card { box-shadow: none !important; border: 1px solid #e2e8f0; }
            }
        </style>
    @endpush

    <div class="no-print">
        <x-page-header :title="'Đơn hàng '.$order->code" icon="receipt"
                       :breadcrumb="['Đơn hàng' => route('orders.index'), $order->code => null]">
            <x-slot:actions>
                <x-button type="button" variant="outline" size="sm" icon="printer" onclick="window.print()">In hoá đơn</x-button>
                @if ($order->isPaid())
                    <x-button :href="route('orders.invoice', $order)" size="sm" icon="arrow-down-tray">Tải PDF</x-button>
                @elseif ($order->total > 0 && auth()->id() === $order->user_id)
                    <form method="POST" action="{{ route('orders.pay', $order) }}">
                        @csrf
                        <x-button size="sm" icon="credit-card">Thanh toán ngay</x-button>
                    </form>
                @endif
            </x-slot:actions>
        </x-page-header>
    </div>

    <div class="container-app max-w-4xl py-8 lg:py-10">
        <article class="card p-6 sm:p-10">
            {{-- Đầu hoá đơn --}}
            <div class="flex flex-col justify-between gap-6 sm:flex-row">
                <div>
                    <x-logo />
                    <p class="mt-3 text-sm text-muted">Nền tảng học trực tuyến EduVerse<br>support@eduverse.test</p>
                </div>
                <div class="sm:text-right">
                    <h2 class="text-2xl font-bold uppercase tracking-wide">Hoá đơn</h2>
                    <p class="mt-1 font-mono text-sm">#{{ $order->code }}</p>
                    <div class="mt-2"><x-badge :color="$order->status_color" dot>{{ $order->status_label }}</x-badge></div>
                </div>
            </div>

            <dl class="mt-8 grid gap-6 rounded-2xl bg-slate-50 p-5 text-sm sm:grid-cols-3 dark:bg-slate-800/50">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-muted">Khách hàng</dt>
                    <dd class="mt-1 font-semibold">{{ $order->user->name }}</dd>
                    <dd class="text-muted">{{ $order->user->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-muted">Ngày tạo</dt>
                    <dd class="mt-1">{{ $order->created_at->format('H:i d/m/Y') }}</dd>
                    @if ($order->paid_at)
                        <dt class="mt-2 text-xs font-semibold uppercase tracking-wider text-muted">Ngày thanh toán</dt>
                        <dd class="mt-1">{{ $order->paid_at->format('H:i d/m/Y') }}</dd>
                    @endif
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-muted">Thanh toán</dt>
                    <dd class="mt-1">{{ $order->payment_method === 'free' ? 'Miễn phí (mã giảm giá)' : 'VNPay' }}</dd>
                    @if ($order->transaction_no)
                        <dd class="text-muted">Mã GD: <span class="font-mono">{{ $order->transaction_no }}</span></dd>
                    @endif
                    @if ($order->bank_code)
                        <dd class="text-muted">Ngân hàng: {{ $order->bank_code }}</dd>
                    @endif
                </div>
            </dl>

            {{-- Danh sách khoá học --}}
            <div class="mt-8 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs uppercase tracking-wider text-muted dark:border-line-dark">
                            <th scope="col" class="py-3 pr-4 font-semibold">#</th>
                            <th scope="col" class="py-3 pr-4 font-semibold">Khoá học</th>
                            <th scope="col" class="py-3 pr-4 font-semibold">Giảng viên</th>
                            <th scope="col" class="py-3 text-right font-semibold">Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="py-4 pr-4 text-muted">{{ $loop->iteration }}</td>
                                <td class="py-4 pr-4 font-medium">
                                    @if ($item->course && ! $item->course->trashed())
                                        <a href="{{ route('courses.show', $item->course) }}" class="hover:text-primary-600">{{ $item->course_title }}</a>
                                    @else
                                        {{ $item->course_title }}
                                    @endif
                                </td>
                                <td class="py-4 pr-4 text-muted">{{ $item->instructor?->name }}</td>
                                <td class="py-4 text-right font-medium">{{ vnd($item->price) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <dl class="ml-auto mt-6 max-w-xs space-y-2 border-t border-line pt-4 text-sm dark:border-line-dark">
                <div class="flex justify-between"><dt class="text-muted">Tạm tính</dt><dd>{{ vnd($order->subtotal) }}</dd></div>
                @if ($order->discount > 0)
                    <div class="flex justify-between"><dt class="text-muted">Giảm giá ({{ $order->coupon_code }})</dt><dd class="text-success">-{{ vnd($order->discount) }}</dd></div>
                @endif
                <div class="flex justify-between border-t border-line pt-2 text-base font-bold dark:border-line-dark">
                    <dt>Tổng cộng</dt><dd class="text-primary-700 dark:text-primary-300">{{ vnd($order->total) }}</dd>
                </div>
            </dl>

            <p class="mt-10 text-center text-xs text-muted">Cảm ơn bạn đã học tập cùng EduVerse!</p>
        </article>

        <a href="{{ route('orders.index') }}" class="no-print mt-6 inline-flex items-center gap-2 text-sm font-medium text-primary-600 hover:underline dark:text-primary-400">
            <x-icon name="arrow-left" class="h-4 w-4" /> Quay lại lịch sử đơn hàng
        </a>
    </div>
</x-app-layout>
