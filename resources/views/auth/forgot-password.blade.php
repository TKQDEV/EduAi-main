<x-guest-layout :title="__('auth.ui.forgot.page_title')">
    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-primary-50 text-primary-600 dark:bg-primary-500/15 dark:text-primary-300">
        <x-icon name="lock-closed" class="h-7 w-7" />
    </div>

    <h1 class="mt-6 text-3xl font-bold">
        {{ __('auth.ui.forgot.heading') }}
    </h1>

    <p class="mt-2 text-muted">
        {{ __('auth.ui.forgot.description') }}
    </p>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5">
        @csrf

        <x-input
            name="email"
            type="email"
            :label="__('auth.ui.forgot.email')"
            icon="user"
            :placeholder="__('auth.ui.login.email_placeholder')"
            required
            autofocus
        />

        <x-button block size="lg">
            {{ __('auth.ui.forgot.submit') }}
        </x-button>
    </form>

    <a
        href="{{ route('login') }}"
        class="mt-8 flex items-center justify-center gap-2 text-sm font-semibold text-primary-600 hover:text-primary-700 dark:text-primary-400"
    >
        <x-icon name="arrow-left" class="h-4 w-4" />
        {{ __('auth.ui.forgot.back_to_login') }}
    </a>
</x-guest-layout>