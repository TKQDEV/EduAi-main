{{-- Custom pagination - supports vi/en --}}
@if ($paginator->hasPages())
    @php
        $total = number_format(
            $paginator->total(),
            0,
            __('pagination.decimal_separator'),
            __('pagination.thousands_separator')
        );

        $base = 'inline-flex h-10 min-w-10 items-center justify-center rounded-xl px-3 text-sm font-medium transition';
    @endphp

    <nav
        role="navigation"
        aria-label="{{ __('pagination.navigation') }}"
        class="flex flex-col items-center justify-between gap-4 sm:flex-row"
    >
        <p class="text-sm text-muted">
            {{ __('pagination.results', [
                'first' => $paginator->firstItem(),
                'last' => $paginator->lastItem(),
                'total' => $total,
            ]) }}
        </p>

        <ul class="flex flex-wrap items-center gap-1.5">
            <li>
                @if ($paginator->onFirstPage())
                    <span
                        class="{{ $base }} cursor-not-allowed text-slate-300 dark:text-slate-600"
                        aria-disabled="true"
                        aria-label="{{ __('pagination.previous_page') }}"
                    >
                        <x-icon name="chevron-left" class="h-4 w-4" />
                    </span>
                @else
                    <a
                        href="{{ $paginator->previousPageUrl() }}"
                        rel="prev"
                        aria-label="{{ __('pagination.previous_page') }}"
                        class="{{ $base }} border border-line bg-white hover:border-primary-300 hover:text-primary-600 dark:border-line-dark dark:bg-surface-dark-card"
                    >
                        <x-icon name="chevron-left" class="h-4 w-4" />
                    </a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li>
                        <span class="{{ $base }} text-muted">
                            {{ $element }}
                        </span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span
                                    aria-current="page"
                                    aria-label="{{ __('pagination.page', ['page' => $page]) }}"
                                    class="{{ $base }} bg-brand-gradient text-white shadow-sm"
                                >
                                    {{ $page }}
                                </span>
                            @else
                                <a
                                    href="{{ $url }}"
                                    aria-label="{{ __('pagination.page', ['page' => $page]) }}"
                                    class="{{ $base }} border border-line bg-white hover:border-primary-300 hover:text-primary-600 dark:border-line-dark dark:bg-surface-dark-card"
                                >
                                    {{ $page }}
                                </a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a
                        href="{{ $paginator->nextPageUrl() }}"
                        rel="next"
                        aria-label="{{ __('pagination.next_page') }}"
                        class="{{ $base }} border border-line bg-white hover:border-primary-300 hover:text-primary-600 dark:border-line-dark dark:bg-surface-dark-card"
                    >
                        <x-icon name="chevron-right" class="h-4 w-4" />
                    </a>
                @else
                    <span
                        class="{{ $base }} cursor-not-allowed text-slate-300 dark:text-slate-600"
                        aria-disabled="true"
                        aria-label="{{ __('pagination.next_page') }}"
                    >
                        <x-icon name="chevron-right" class="h-4 w-4" />
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif