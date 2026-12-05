{{--
    Vùng hiển thị toast góc phải trên. Đặt 1 lần trong mỗi layout: <x-toast />
    - Tự hiện thông báo flash: session('success' | 'error' | 'info' | 'warning' | 'status')
    - Gọi từ JS: window.toast('Đã lưu', 'success')
--}}
@php
    $flashes = collect(['success', 'error', 'info', 'warning'])
        ->filter(fn ($type) => session()->has($type))
        ->map(fn ($type) => ['type' => $type, 'message' => session($type)])
        ->values();

    // Thông báo trạng thái mặc định của Breeze
    $statusMessages = [
        'profile-updated' => 'Đã cập nhật hồ sơ.',
        'password-updated' => 'Đã đổi mật khẩu.',
        'verification-link-sent' => 'Đã gửi lại email xác thực.',
    ];
    if (session('status') && isset($statusMessages[session('status')])) {
        $flashes->push(['type' => 'success', 'message' => $statusMessages[session('status')]]);
    }
@endphp

<div x-data x-init="@js($flashes).forEach(f => $store.toasts.push(f.message, f.type))"
     class="pointer-events-none fixed inset-x-4 top-4 z-[70] flex flex-col items-end gap-3 sm:inset-x-auto sm:right-6 sm:top-6 sm:w-96"
     aria-live="polite">
    <template x-for="t in $store.toasts.items" :key="t.id">
        <div x-show="true" x-transition:enter="transform ease-out duration-300"
             x-transition:enter-start="translate-y-2 opacity-0 sm:translate-x-4 sm:translate-y-0"
             x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
             class="pointer-events-auto flex w-full items-start gap-3 rounded-2xl border bg-white p-4 shadow-xl dark:bg-surface-dark-card"
             :class="{
                'border-emerald-200 dark:border-emerald-500/30': t.type === 'success',
                'border-rose-200 dark:border-rose-500/30': t.type === 'error',
                'border-amber-200 dark:border-amber-500/30': t.type === 'warning',
                'border-primary-200 dark:border-primary-500/30': t.type === 'info',
             }"
             role="status">
            <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full"
                  :class="{
                    'bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15': t.type === 'success',
                    'bg-rose-100 text-rose-600 dark:bg-rose-500/15': t.type === 'error',
                    'bg-amber-100 text-amber-600 dark:bg-amber-500/15': t.type === 'warning',
                    'bg-primary-100 text-primary-600 dark:bg-primary-500/15': t.type === 'info',
                  }">
                <template x-if="t.type === 'success'"><x-icon name="check-circle" class="h-5 w-5" /></template>
                <template x-if="t.type === 'error'"><x-icon name="x-circle" class="h-5 w-5" /></template>
                <template x-if="t.type === 'warning'"><x-icon name="exclamation-triangle" class="h-5 w-5" /></template>
                <template x-if="t.type === 'info'"><x-icon name="information-circle" class="h-5 w-5" /></template>
            </span>
            <p class="flex-1 pt-1 text-sm font-medium text-ink dark:text-slate-100" x-text="t.message"></p>
            <button type="button" @click="$store.toasts.remove(t.id)" class="rounded-lg p-1 text-slate-400 hover:text-ink dark:hover:text-white" aria-label="Đóng thông báo">
                <x-icon name="x-mark" class="h-4 w-4" />
            </button>
        </div>
    </template>
</div>
