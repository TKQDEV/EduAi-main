<x-guest-layout :title="__('auth.ui.confirm.page_title')">
    <h1 class="text-3xl font-bold">
        {{ __('auth.ui.confirm.heading') }}
    </h1>

    <p class="mt-2 text-muted">
        {{ __('auth.ui.confirm.description') }}
    </p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-8 space-y-5">
        @csrf

        <x-input
            name="password"
            type="password"
            :label="__('auth.ui.confirm.password')"
            icon="lock-closed"
            required
            autocomplete="current-password"
        />

        <x-button block size="lg">
            {{ __('auth.ui.confirm.submit') }}
        </x-button>
    </form>
</x-guest-layout>