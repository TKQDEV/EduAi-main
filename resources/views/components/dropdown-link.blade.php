@props(['icon' => null, 'danger' => false])

<a {{ $attributes->merge(['class' => 'mx-1.5 flex items-center gap-3 rounded-lg px-3 py-2 text-start text-sm transition focus:outline-none '
    .($danger
        ? 'text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-500/10'
        : 'text-slate-700 hover:bg-slate-100 hover:text-ink focus:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 dark:hover:text-white dark:focus:bg-slate-800')]) }}>
    @if ($icon) <x-icon :name="$icon" class="h-4 w-4 opacity-70" /> @endif
    {{ $slot }}
</a>
