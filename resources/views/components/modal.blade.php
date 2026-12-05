{{--
    Hộp thoại. Mở bằng: $dispatch('open-modal', 'ten-modal'); đóng: $dispatch('close-modal', 'ten-modal').
    <x-modal name="confirm-delete" title="Xoá khoá học?" max-width="md">
        ...nội dung...
        <x-slot:footer> ...nút... </x-slot:footer>
    </x-modal>
    Không truyền title thì nội dung tự bố cục (tương thích các trang Breeze).
--}}
@props([
    'name',
    'show' => false,
    'maxWidth' => '2xl',
    'title' => null,
    'footer' => null,
])

@php
    $maxWidth = [
        'sm' => 'sm:max-w-sm',
        'md' => 'sm:max-w-md',
        'lg' => 'sm:max-w-lg',
        'xl' => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
        '4xl' => 'sm:max-w-4xl',
        '5xl' => 'sm:max-w-5xl',
    ][$maxWidth] ?? 'sm:max-w-2xl';
@endphp

<div
    x-data="{
        show: @js($show),
        focusables() {
            let selector = 'a, button, input:not([type=\'hidden\']), textarea, select, details, [tabindex]:not([tabindex=\'-1\'])'
            return [...$el.querySelectorAll(selector)].filter(el => ! el.hasAttribute('disabled'))
        },
        firstFocusable() { return this.focusables()[0] },
        lastFocusable() { return this.focusables().slice(-1)[0] },
        nextFocusable() { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable() },
        prevFocusable() { return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable() },
        nextFocusableIndex() { return (this.focusables().indexOf(document.activeElement) + 1) % (this.focusables().length + 1) },
        prevFocusableIndex() { return Math.max(0, this.focusables().indexOf(document.activeElement)) - 1 },
    }"
    x-init="$watch('show', value => {
        if (value) {
            document.body.classList.add('overflow-y-hidden');
            {{ $attributes->has('focusable') ? 'setTimeout(() => firstFocusable()?.focus(), 100)' : '' }}
        } else {
            document.body.classList.remove('overflow-y-hidden');
            $dispatch('modal-closed', '{{ $name }}');
        }
    })"
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? show = false : null"
    x-on:close.stop="show = false"
    x-on:keydown.escape.window="show = false"
    x-on:keydown.tab.prevent="$event.shiftKey || nextFocusable().focus()"
    x-on:keydown.shift.tab.prevent="prevFocusable().focus()"
    x-show="show"
    class="fixed inset-0 z-[60] overflow-y-auto px-4 py-6 sm:px-0"
    role="dialog" aria-modal="true" @if ($title) aria-labelledby="modal-{{ $name }}-title" @endif
    style="display: {{ $show ? 'block' : 'none' }};"
>
    {{-- Lớp nền mờ --}}
    <div x-show="show" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" x-on:click="show = false"
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

    <div x-show="show"
         class="relative mb-6 overflow-hidden rounded-2xl bg-white shadow-2xl dark:bg-surface-dark-card sm:mx-auto sm:mt-16 sm:w-full {{ $maxWidth }}"
         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

        @if ($title)
            <div class="flex items-center justify-between border-b border-line px-6 py-4 dark:border-line-dark">
                <h2 id="modal-{{ $name }}-title" class="text-lg font-semibold">{{ $title }}</h2>
                <button type="button" x-on:click="show = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-ink dark:hover:bg-slate-800" aria-label="Đóng">
                    <x-icon name="x-mark" class="h-5 w-5" />
                </button>
            </div>
            <div class="px-6 py-5">
                {{ $slot }}
            </div>
            @if ($footer)
                <div class="flex flex-col-reverse gap-2 border-t border-line bg-slate-50 px-6 py-4 dark:border-line-dark dark:bg-slate-900/40 sm:flex-row sm:justify-end">
                    {{ $footer }}
                </div>
            @endif
        @else
            {{ $slot }}
        @endif
    </div>
</div>
