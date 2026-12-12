{{-- Checkout result page (/checkout/result/{code}) --}}
@php
    $state = $order->isPaid() ? 'success' : ($order->status === 'failed' ? 'failed' : 'pending');
@endphp

<x-app-layout :title="$state === 'success' ? __('checkout.result.success_title') : __('checkout.result.page_title')">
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
                    <h1 class="heading-2 mt-6">{{ __('checkout.result.success_heading') }}</h1>
                    <p class="mx-auto mt-3 max-w-md text-muted">
                        {{ __('checkout.result.success_message', ['email' => $order->user->email]) }}
                    </p>
                @elseif ($state === 'pending')
                    <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-amber-100 text-amber-600 dark:bg-amber-500/15">
                        <x-icon name="clock" class="h-12 w-12" />
                    </span>
                    <h1 class="heading-2 mt-6">{{ __('checkout.result.pending_heading') }}</h1>
                    <p class="mx-auto mt-3 max-w-md text-muted">
                        @if (session('error'))
                            {{ session('error') }}
                        @endif
                        {{ __('checkout.result.pending_message') }}
                    </p>
                @else
                    <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-rose-100 text-danger dark:bg-rose-500/15">
                        <x-icon name="x-circle" class="h-12 w-12" />
                    </span>
                    <h1 class="heading-2 mt-6">{{ __('checkout.result.failed_heading') }}</h1>
                    <p class="mx-auto mt-3 max-w-md text-muted">
                        {{ session('error') ?? \App\Services\VNPayService::message($order->payment_data['vnp_ResponseCode'] ?? null) }}
                        {{ __('checkout.result.failure_note') }}
                    </p>
                @endif

                <dl class="mx-auto mt-8 grid max-w-md grid-cols-2 gap-3 text-left text-sm">
                    <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/60">
                        <dt class="text-xs text-muted">{{ __('checkout.details.order_code') }}</dt>
                        <dd class="mt-0.5 font-mono font-semibold">{{ $order->code }}</dd>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/60">
                        <dt class="text-xs text-muted">{{ __('checkout.details.amount') }}</dt>
                        <dd class="mt-0.5 font-semibold">{{ vnd($order->total) }}</dd>
                    </div>
                    @if ($order->transaction_no)
                        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/60">
                            <dt class="text-xs text-muted">{{ __('checkout.details.transaction_code') }}</dt>
                            <dd class="mt-0.5 font-mono font-semibold">{{ $order->transaction_no }}</dd>
                        </div>
                    @endif
                    <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/60">
                        <dt class="text-xs text-muted">{{ __('checkout.details.status') }}</dt>
                        <dd class="mt-1"><x-badge :color="$order->status_color" dot>{{ __('checkout.status.'.$state) }}</x-badge></dd>
                    </div>
                </dl>
            </div>

            {{-- Courses in this order --}}
            <ul class="divide-y divide-line border-t border-line text-left dark:divide-line-dark dark:border-line-dark">
                @foreach ($order->items as $item)
                    <li class="flex items-center gap-4 px-6 py-4 sm:px-10">
                        <img src="{{ $item->course?->thumbnail_url }}" alt="" class="aspect-video w-20 shrink-0 rounded-lg object-cover">
                        <p class="line-clamp-2 min-w-0 flex-1 font-medium">{{ $item->course_title }}</p>
                        @if ($state === 'success' && $item->course)
                            <x-button :href="route('learn.show', $item->course)" size="sm" variant="secondary" icon="play-circle">{{ __('checkout.course.learn_now') }}</x-button>
                        @else
                            <span class="text-sm font-semibold">{{ vnd($item->price) }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>

            <div class="flex flex-col justify-center gap-3 border-t border-line bg-slate-50 px-6 py-6 sm:flex-row dark:border-line-dark dark:bg-slate-800/40">
                @if ($state === 'success')
                    <x-button :href="route('student.my-courses')" icon="book-open">{{ __('checkout.buttons.my_courses') }}</x-button>
                    <x-button :href="route('orders.show', $order)" variant="outline" icon="receipt">{{ __('checkout.buttons.view_invoice') }}</x-button>
                @elseif ($state === 'failed')
                    <form method="POST" action="{{ route('orders.pay', $order) }}">
                        @csrf
                        <x-button icon="arrow-path">{{ __('checkout.buttons.retry_payment') }}</x-button>
                    </form>
                    <x-button :href="route('cart.index')" variant="outline" icon="shopping-cart">{{ __('checkout.buttons.back_to_cart') }}</x-button>
                @else
                    <x-button :href="request()->fullUrl()" icon="arrow-path">{{ __('checkout.buttons.reload') }}</x-button>
                    <x-button :href="route('orders.index')" variant="outline" icon="receipt">{{ __('checkout.buttons.order_history') }}</x-button>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
