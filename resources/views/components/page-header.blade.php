{{--
    Tiêu đề trang khu vực học viên.
    <x-page-header title="Giỏ hàng" subtitle="3 khoá học" :breadcrumb="['Giỏ hàng' => null]" icon="shopping-cart">
        <x-slot:actions>...</x-slot:actions>
    </x-page-header>
--}}
@props(['title', 'subtitle' => null, 'breadcrumb' => [], 'icon' => null, 'actions' => null])

<section class="border-b border-line bg-white dark:border-line-dark dark:bg-surface-dark-card">
    <div class="container-app py-8">
        @if ($breadcrumb)
            <x-breadcrumb :items="$breadcrumb" />
        @endif

        <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                @if ($icon)
                    <span class="hidden h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-gradient text-white sm:flex">
                        <x-icon :name="$icon" class="h-6 w-6" />
                    </span>
                @endif
                <div>
                    <h1 class="heading-2">{{ $title }}</h1>
                    @if ($subtitle)
                        <p class="mt-1 text-muted">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>

            @if ($actions)
                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
            @endif
        </div>
    </div>
</section>
