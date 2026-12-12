<x-guest-layout :title="__('auth.ui.reset.page_title')">
    <h1 class="text-3xl font-bold">
        {{ __('auth.ui.reset.heading') }}
    </h1>

    <p class="mt-2 text-muted">
        {{ __('auth.ui.reset.description') }}
    </p>

    <form method="POST" action="{{ route('password.store') }}" class="mt-8 space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-input
            name="email"
            type="email"
            :label="__('auth.ui.reset.email')"
            icon="user"
            :value="$request->email"
            required
            autocomplete="username"
        />

        <x-input
            name="password"
            type="password"
            :label="__('auth.ui.reset.password')"
            icon="lock-closed"
            :hint="__('auth.ui.reset.password_hint')"
            required
            autofocus
            autocomplete="new-password"
        />

        <x-input
            name="password_confirmation"
            type="password"
            :label="__('auth.ui.reset.password_confirmation')"
            icon="lock-closed"
            required
            autocomplete="new-password"
        />

        <x-button block size="lg">
            {{ __('auth.ui.reset.submit') }}
        </x-button>
    </form>
</x-guest-layout>