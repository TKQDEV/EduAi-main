{{-- Order details and printable invoice (/orders/{code}). --}}
@php
    $orderTitle = __('order.detail.title', [
        'code' => $order->code,
    ]);

    $orderBreadcrumb = [
        __('order.history.breadcrumb') => route('orders.index'),
        $order->code => null,
    ];

    $dateFormat = app()->getLocale() === 'vi'
        ? 'H:i d/m/Y'
        : 'M j, Y H:i';
@endphp

<x-app-layout :title="$orderTitle">
    @push('head')
        <style>
            @media print {
                header,
                footer,
                nav[aria-label="Breadcrumb"],
                .no-print {
                    display: none !important;
                }

                body {
                    background: #fff !important;
                }

                .card {
                    box-shadow: none !important;
                    border: 1px solid #e2e8f0;
                }
            }
        </style>
    @endpush

    {{-- Page actions --}}
    <div class="no-print">
        <x-page-header
            :title="$orderTitle"
            icon="receipt"
            :breadcrumb="$orderBreadcrumb"
        >
            <x-slot:actions>

                <x-button
                    type="button"
                    variant="outline"
                    size="sm"
                    icon="printer"
                    onclick="window.print()"
                >
                    {{ __('order.detail.print') }}
                </x-button>

                @if ($order->isPaid())
                    <x-button
                        :href="route('orders.invoice', $order)"
                        size="sm"
                        icon="arrow-down-tray"
                    >
                        {{ __('order.detail.download_pdf') }}
                    </x-button>
                @elseif ($order->total > 0 && auth()->id() === $order->user_id)
                    <form method="POST" action="{{ route('orders.pay', $order) }}">
                        @csrf

                        <x-button size="sm" icon="credit-card">
                            {{ __('order.detail.retry_payment') }}
                        </x-button>
                    </form>
                @endif

            </x-slot:actions>
        </x-page-header>
    </div>

    <div class="container-app max-w-4xl py-8 lg:py-10">

        <article class="card p-6 sm:p-10">

            {{-- Invoice header --}}
            <div class="flex flex-col justify-between gap-6 sm:flex-row">

                <div>
                    <x-logo />

                    <p class="mt-3 text-sm text-muted">
                        {{ __('order.detail.platform_name') }}
                        <br>
                        support@eduverse.test
                    </p>
                </div>

                <div class="sm:text-right">
                    <h2 class="text-2xl font-bold uppercase tracking-wide">
                        {{ __('order.detail.invoice_title') }}
                    </h2>

                    <p class="mt-1 font-mono text-sm">
                        #{{ $order->code }}
                    </p>

                    <div class="mt-2">
                        <x-badge :color="$order->status_color" dot>
                            {{ __('order.statuses.'.$order->status) }}
                        </x-badge>
                    </div>
                </div>
            </div>

            {{-- Customer and transaction information --}}
            <dl class="mt-8 grid gap-6 rounded-2xl bg-slate-50 p-5 text-sm sm:grid-cols-3 dark:bg-slate-800/50">

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-muted">
                        {{ __('order.detail.customer') }}
                    </dt>

                    <dd class="mt-1 font-semibold">
                        {{ $order->user->name }}
                    </dd>

                    <dd class="text-muted">
                        {{ $order->user->email }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-muted">
                        {{ __('order.detail.created_at') }}
                    </dt>

                    <dd class="mt-1">
                        {{ $order->created_at->format($dateFormat) }}
                    </dd>

                    @if ($order->paid_at)
                        <dt class="mt-2 text-xs font-semibold uppercase tracking-wider text-muted">
                            {{ __('order.detail.paid_at') }}
                        </dt>

                        <dd class="mt-1">
                            {{ $order->paid_at->format($dateFormat) }}
                        </dd>
                    @endif
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-muted">
                        {{ __('order.detail.payment_method') }}
                    </dt>

                    <dd class="mt-1">
                        {{ $order->payment_method === 'free'
                            ? __('order.detail.free_payment')
                            : __('order.detail.vnpay') }}
                    </dd>

                    @if ($order->transaction_no)
                        <dd class="text-muted">
                            {{ __('order.detail.transaction_no') }}:

                            <span class="font-mono">
                                {{ $order->transaction_no }}
                            </span>
                        </dd>
                    @endif

                    @if ($order->bank_code)
                        <dd class="text-muted">
                            {{ __('order.detail.bank_code') }}:
                            {{ $order->bank_code }}
                        </dd>
                    @endif
                </div>
            </dl>

            {{-- Purchased courses --}}
            <div class="mt-8 overflow-x-auto">
                <table class="w-full text-left text-sm">

                    <thead>
                        <tr class="border-b border-line text-xs uppercase tracking-wider text-muted dark:border-line-dark">
                            <th scope="col" class="py-3 pr-4 font-semibold">
                                {{ __('order.detail.columns.number') }}
                            </th>

                            <th scope="col" class="py-3 pr-4 font-semibold">
                                {{ __('order.detail.columns.course') }}
                            </th>

                            <th scope="col" class="py-3 pr-4 font-semibold">
                                {{ __('order.detail.columns.instructor') }}
                            </th>

                            <th scope="col" class="py-3 text-right font-semibold">
                                {{ __('order.detail.columns.amount') }}
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-line dark:divide-line-dark">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="py-4 pr-4 text-muted">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="py-4 pr-4 font-medium">
                                    @if ($item->course && ! $item->course->trashed())
                                        <a
                                            href="{{ route('courses.show', $item->course) }}"
                                            class="hover:text-primary-600"
                                        >
                                            {{ $item->course_title }}
                                        </a>
                                    @else
                                        {{ $item->course_title }}
                                    @endif
                                </td>

                                <td class="py-4 pr-4 text-muted">
                                    {{ $item->instructor?->name }}
                                </td>

                                <td class="py-4 text-right font-medium">
                                    {{ vnd($item->price) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Order totals --}}
            <dl class="ml-auto mt-6 max-w-xs space-y-2 border-t border-line pt-4 text-sm dark:border-line-dark">

                <div class="flex justify-between">
                    <dt class="text-muted">
                        {{ __('order.detail.subtotal') }}
                    </dt>

                    <dd>
                        {{ vnd($order->subtotal) }}
                    </dd>
                </div>

                @if ($order->discount > 0)
                    <div class="flex justify-between">
                        <dt class="text-muted">
                            {{ __('order.detail.discount', [
                                'code' => $order->coupon_code,
                            ]) }}
                        </dt>

                        <dd class="text-success">
                            -{{ vnd($order->discount) }}
                        </dd>
                    </div>
                @endif

                <div class="flex justify-between border-t border-line pt-2 text-base font-bold dark:border-line-dark">
                    <dt>
                        {{ __('order.detail.total') }}
                    </dt>

                    <dd class="text-primary-700 dark:text-primary-300">
                        {{ vnd($order->total) }}
                    </dd>
                </div>
            </dl>

            <p class="mt-10 text-center text-xs text-muted">
                {{ __('order.detail.thank_you') }}
            </p>
        </article>

        {{-- Back --}}
        <a
            href="{{ route('orders.index') }}"
            class="no-print mt-6 inline-flex items-center gap-2 text-sm font-medium text-primary-600 hover:underline dark:text-primary-400"
        >
            <x-icon name="arrow-left" class="h-4 w-4" />
            {{ __('order.detail.back') }}
        </a>
    </div>
</x-app-layout>