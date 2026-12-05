{{--
    Thanh tiến trình nhiều bước.
    <x-stepper :steps="[1 => ['label' => 'Thông tin', 'icon' => 'pencil'], ...]" :current="2" :done="[1]" :url="fn ($n) => route(..., $n)" />
    url = null thì các bước không bấm được (VD: khi khoá học chưa được tạo).
--}}
@props(['steps', 'current' => 1, 'done' => [], 'url' => null])

<nav aria-label="Các bước tạo khoá học" {{ $attributes->merge(['class' => 'card p-4 sm:p-5']) }}>
    <ol class="flex items-center">
        @foreach ($steps as $n => $step)
            @php
                $isCurrent = $n === $current;
                $isDone = in_array($n, $done, true) && ! $isCurrent;
                $href = $url ? $url($n) : null;
                $tag = $href ? 'a' : 'span';
            @endphp
            <li @class(['flex items-center', 'flex-1' => ! $loop->last])>
                <{{ $tag }} @if ($href) href="{{ $href }}" @endif @if ($isCurrent) aria-current="step" @endif
                    class="group flex items-center gap-3 rounded-xl p-1 {{ $href ? 'hover:bg-slate-50 dark:hover:bg-slate-800/50' : '' }}">
                    <span @class([
                        'flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-sm font-bold ring-4 transition',
                        'bg-brand-gradient text-white ring-primary-100 dark:ring-primary-500/20' => $isCurrent,
                        'bg-emerald-500 text-white ring-emerald-50 dark:ring-emerald-500/15' => $isDone,
                        'bg-slate-100 text-slate-500 ring-transparent dark:bg-slate-800' => ! $isCurrent && ! $isDone,
                    ])>
                        @if ($isDone) <x-icon name="check" class="h-5 w-5" /> @else {{ $n }} @endif
                    </span>
                    <span class="hidden md:block">
                        <span class="block text-xs text-muted">Bước {{ $n }}</span>
                        <span @class(['block whitespace-nowrap text-sm font-semibold', 'text-primary-700 dark:text-primary-300' => $isCurrent])>{{ $step['label'] }}</span>
                    </span>
                </{{ $tag }}>
                @unless ($loop->last)
                    <span @class(['mx-2 h-0.5 flex-1 rounded sm:mx-4', 'bg-emerald-400' => $isDone, 'bg-line dark:bg-line-dark' => ! $isDone]) aria-hidden="true"></span>
                @endunless
            </li>
        @endforeach
    </ol>
</nav>
