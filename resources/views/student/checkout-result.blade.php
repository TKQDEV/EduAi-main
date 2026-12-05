{{-- Kết quả thanh toán (/checkout/result/{code}) --}}
@php
    $state = $order->isPaid() ? 'success' : ($order->status === 'failed' ? 'failed' : 'pending');
@endphp

<x-app-layout :title="$state === 'success' ? 'Thanh toán thành công' : 'Kết quả thanh toán'">
    <div class="container-app max-w-3xl py-12 lg:py-16"
         @if ($state === 'success')
             x-data x-init="setTimeout(() => {
                 confetti({ particleCount: 140, spread: 80, origin: { y: 0.35 } });
                 setTimeout(() => confetti({ particleCount: 80, angle: 60, spread: 60, origin: { x: 0 } }), 350);
                 setTimeout(() => confetti({ particleCount: 80, angle: 120, spread: 60, origin: { x: 1 } }), 550);
             }, 250)"
         @endif>
        <div class="card overflow-hidden text-center">
            <div class="px-6 pb-8 pt-10 sm:px-10">
                @if ($state === 'success')
                    <span class="mx-auto flex h-20 w-20 animate-fade-up items-center justify-center rounded-full bg-emerald-100 text-success dark:bg-emerald-500/15">
                        <x-icon name="check-circle" class="h-12 w-12" />
                    </span>
                    <h1 class="heading-2 mt-6">Thanh toán thành công!</h1>
                    <p class="mx-auto mt-3 max-w-md text-muted">
                        Cảm ơn bạn đã tin tưởng EduVerse. Các khoá học đã được thêm vào tài khoản, email xác nhận đã được gửi tới
                        <strong class="text-ink dark:text-white">{{ $order->user->email }}</strong>.
                    </p>
                @elseif ($state === 'pending')
                    <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-amber-100 text-amber-600 dark:bg-amber-500/15">
                        <x-icon name="clock" class="h-12 w-12" />
                    </span>
                    <h1 class="heading-2 mt-6">Đang chờ xác nhận thanh toán</h1>
                    <p class="mx-auto mt-3 max-w-md text-muted">Hệ thống đang chờ VNPay xác nhận giao dịch. Vui lòng tải lại trang sau ít phút.</p>
                @else
                    <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-rose-100 text-danger dark:bg-rose-500/15">
                        <x-icon name="x-circle" class="h-12 w-12" />
                    </span>
                    <h1 class="heading-2 mt-6">Thanh toán không thành công</h1>
                    <p class="mx-auto mt-3 max-w-md text-muted">
                        {{ session('error') ?? \App\Services\VNPayService::message($order->payment_data['vnp_ResponseCode'] ?? null) }}
                        Bạn chưa bị trừ tiền, vui lòng thử lại.
                    </p>
                @endif

                <dl class="mx-auto mt-8 grid max-w-md grid-cols-2 gap-3 text-left text-sm">
                    <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/60">
                        <dt class="text-xs text-muted">Mã đơn hàng</dt>
                        <dd class="mt-0.5 font-mono font-semibold">{{ $order->code }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/60">
                        <dt class="text-xs text-muted">Số tiền</dt>
                        <dd class="mt-0.5 font-semibold">{{ vnd($order->total) }}</dd>
                    </div>
                    @if ($order->transaction_no)
                        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/60">
                            <dt class="text-xs text-muted">Mã giao dịch</dt>
                            <dd class="mt-0.5 font-mono font-semibold">{{ $order->transaction_no }}</dd>
                        </div>
                    @endif
                    <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/60">
                        <dt class="text-xs text-muted">Trạng thái</dt>
                        <dd class="mt-1"><x-badge :color="$order->status_color" dot>{{ $order->status_label }}</x-badge></dd>
                    </div>
                </dl>
            </div>

            {{-- Khoá học trong đơn --}}
            <ul class="divide-y divide-line border-t border-line text-left dark:divide-line-dark dark:border-line-dark">
                @foreach ($order->items as $item)
                    <li class="flex items-center gap-4 px-6 py-4 sm:px-10">
                        <img src="{{ $item->course?->thumbnail_url }}" alt="" class="aspect-video w-20 shrink-0 rounded-lg object-cover">
                        <p class="line-clamp-2 min-w-0 flex-1 font-medium">{{ $item->course_title }}</p>
                        @if ($state === 'success' && $item->course)
                            <x-button :href="route('learn.show', $item->course)" size="sm" variant="secondary" icon="play-circle">Học ngay</x-button>
                        @else
                            <span class="text-sm font-semibold">{{ vnd($item->price) }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>

            <div class="flex flex-col justify-center gap-3 border-t border-line bg-slate-50 px-6 py-6 sm:flex-row dark:border-line-dark dark:bg-slate-800/40">
                @if ($state === 'success')
                    <x-button :href="route('student.my-courses')" icon="book-open">Vào khoá học của tôi</x-button>
                    <x-button :href="route('orders.show', $order)" variant="outline" icon="receipt">Xem hoá đơn</x-button>
                @elseif ($state === 'failed')
                    <form method="POST" action="{{ route('orders.pay', $order) }}">
                        @csrf
                        <x-button icon="arrow-path">Thanh toán lại</x-button>
                    </form>
                    <x-button :href="route('cart.index')" variant="outline" icon="shopping-cart">Về giỏ hàng</x-button>
                @else
                    <x-button :href="request()->fullUrl()" icon="arrow-path">Tải lại</x-button>
                    <x-button :href="route('orders.index')" variant="outline" icon="receipt">Lịch sử đơn hàng</x-button>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
