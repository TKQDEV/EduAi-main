{{-- Order history (/orders). --}}
@php
    $statuses = config('eduverse.order_statuses');

    $tabs = [
        '' => [
            'label' => __('order.history.tabs.all'),
            'count' => $counts->sum(),
        ],
    ] + collect($statuses)->map(
        fn ($status, $key) => [
            'label' => __('order.statuses.'.$key),
            'count' => (int) ($counts[$key] ?? 0),
        ]
    )->all();
@endphp

<x-app-layout :title="__('order.history.title')">
    <x-page-header
        :title="__('order.history.title')"
        icon="receipt"
        :breadcrumb="[__('order.history.breadcrumb') => null]"
        :subtitle="__('order.history.subtitle')"
    />

    <div class="container-app py-8 lg:py-10">

        {{-- Status filters --}}
        <nav
            class="scrollbar-thin -mx-4 mb-6 flex gap-2 overflow-x-auto px-4 pb-1"
            aria-label="{{ __('order.history.filter_aria') }}"
        >
            @foreach ($tabs as $key => $tab)
                @php
                    $active = (string) $status === (string) $key;
                @endphp

                <a
                    href="{{ route('orders.index', $key ? ['status' => $key] : []) }}"
                    @if ($active) aria-current="page" @endif
                    class="flex shrink-0 items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition
                        {{ $active
                            ? 'bg-primary-600 text-white shadow-sm'
                            : 'bg-white text-slate-600 ring-1 ring-line hover:text-primary-700 dark:bg-surface-dark-card dark:text-slate-300 dark:ring-line-dark' }}"
                >
                    {{ $tab['label'] }}

                    <span class="rounded-full px-1.5 text-xs
                        {{ $active
                            ? 'bg-white/20'
                            : 'bg-slate-100 dark:bg-slate-800' }}">
                        {{ $tab['count'] }}
                    </span>
                </a>
            @endforeach
        </nav>

        {{-- Empty state --}}
        @if ($orders->isEmpty())
            <div class="card">
                <x-empty-state
                    icon="receipt"
                    :title="__('order.history.empty.title')"
                    :description="$status
                        ? __('order.history.empty.filtered_description')
                        : __('order.history.empty.description')"
                    :action="__('order.history.empty.action')"
                    :href="route('courses.index')"
                />
            </div>
        @else
            <div class="space-y-4">

                @foreach ($orders as $order)
                    <article class="card overflow-hidden">

                        {{-- Order header --}}
                        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-line bg-slate-50/70 px-5 py-3 text-sm dark:border-line-dark dark:bg-slate-800/40">

                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                                <span class="font-mono font-semibold">
                                    {{ $order->code }}
                                </span>

                                <span class="text-muted">
                                    {{ $order->created_at->format('H:i d/m/Y') }}
                                </span>
                            </div>

                            <x-badge :color="$order->status_color" dot>
                                {{ __('order.statuses.'.$order->status) }}
                            </x-badge>
                        </header>

                        {{-- Purchased courses --}}
                        <div class="flex flex-col gap-4 p-5 md:flex-row md:items-center">

                            <ul class="min-w-0 flex-1 space-y-3">
                                @foreach ($order->items as $item)
                                    <li class="flex items-center gap-3">

                                        <img
                                            src="{{ $item->course?->thumbnail_url }}"
                                            alt=""
                                            loading="lazy"
                                            class="aspect-video w-16 shrink-0 rounded-lg object-cover"
                                        >

                                        <p class="line-clamp-1 min-w-0 flex-1 text-sm font-medium">
                                            {{ $item->course_title }}
                                        </p>

                                        <span class="shrink-0 text-sm text-muted">
                                            {{ vnd($item->price) }}
                                        </span>
                                    </li>
                                @endforeach
                            </ul>

                            {{-- Order total and actions --}}
                            <div class="flex shrink-0 items-center justify-between gap-4 border-t border-line pt-4
                                        md:w-64 md:flex-col md:items-end md:border-l md:border-t-0 md:pl-6 md:pt-0
                                        dark:border-line-dark">

                                <div class="md:text-right">
                                    <p class="text-xs text-muted">
                                        {{ __('order.history.payment_total') }}
                                    </p>

                                    <p class="text-lg font-bold">
                                        {{ vnd($order->total) }}
                                    </p>
                                </div>

                                <div class="flex gap-2">
                                    @if (! $order->isPaid() && $order->total > 0)
                                        <form method="POST" action="{{ route('orders.pay', $order) }}">
                                            @csrf

                                            <x-button size="sm" icon="credit-card">
                                                {{ __('order.history.pay') }}
                                            </x-button>
                                        </form>
                                    @endif

                                    <x-button
                                        :href="route('orders.show', $order)"
                                        variant="outline"
                                        size="sm"
                                    >
                                        {{ __('order.history.details') }}
                                    </x-button>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</x-app-layout>