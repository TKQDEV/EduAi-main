{{--
    Tab lọc dạng nút bo tròn, giữ nguyên các tham số query khác.
    <x-filter-tabs param="status" :active="$status" :tabs="['' => ['Tất cả', 120], 'pending' => ['Chờ duyệt', 3, 'rose']]" />
    Mỗi tab: [nhãn, số lượng (tuỳ chọn), màu badge khi có số (tuỳ chọn)]
--}}
@props(['param' => 'status', 'active' => '', 'tabs' => []])

<nav {{ $attributes->merge(['class' => 'flex gap-1 overflow-x-auto pb-1']) }} aria-label="Bộ lọc">
    @foreach ($tabs as $key => $tab)
        @php
            [$label, $count, $color] = array_pad((array) $tab, 3, null);
            $isActive = (string) $active === (string) $key;
            $query = array_filter(array_merge(request()->except(['page', $param]), [$param => $key]), fn ($v) => $v !== '' && $v !== null);
        @endphp
        <a href="{{ request()->url().($query ? '?'.http_build_query($query) : '') }}" @if ($isActive) aria-current="page" @endif
           @class(['flex items-center gap-2 whitespace-nowrap rounded-xl px-3.5 py-2 text-sm font-medium transition',
                   'bg-primary-600 text-white shadow-sm' => $isActive,
                   'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800' => ! $isActive])>
            {{ $label }}
            @if (! is_null($count))
                <span @class(['rounded-full px-1.5 text-xs',
                              'bg-white/20' => $isActive,
                              'bg-rose-500 text-white' => ! $isActive && $color === 'rose' && $count > 0,
                              'bg-slate-100 dark:bg-slate-800' => ! $isActive && ! ($color === 'rose' && $count > 0)])>{{ $count }}</span>
            @endif
        </a>
    @endforeach
</nav>
