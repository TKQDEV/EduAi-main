<x-guest-layout :title="__('auth.ui.register.page_title')">
    <h1 class="text-3xl font-bold">
        {{ __('auth.ui.register.heading') }}
    </h1>

    <p class="mt-2 text-muted">
        {{ __('auth.ui.register.description') }}
    </p>

    <div class="mt-8">
        @include('auth.partials.google-button', [
            'label' => __('auth.ui.register.google')
        ])

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <x-input
                name="name"
                :label="__('auth.ui.register.name')"
                icon="user"
                :placeholder="__('auth.ui.register.name_placeholder')"
                required
                autofocus
                autocomplete="name"
            />

            <x-input
                name="email"
                type="email"
                :label="__('auth.ui.register.email')"
                icon="chat-bubble"
                :placeholder="__('auth.ui.login.email_placeholder')"
                required
                autocomplete="username"
            />

            <x-input
                name="password"
                type="password"
                :label="__('auth.ui.register.password')"
                icon="lock-closed"
                :hint="__('auth.ui.register.password_hint')"
                required
                autocomplete="new-password"
            />

            <x-input
                name="password_confirmation"
                type="password"
                :label="__('auth.ui.register.password_confirmation')"
                icon="lock-closed"
                required
                autocomplete="new-password"
            />

            <p class="text-xs text-muted">
                {{ __('auth.ui.register.agreement') }}

                <a href="#" class="text-primary-600 hover:underline">
                    {{ __('auth.ui.register.terms') }}
                </a>

                {{ __('auth.ui.register.and') }}

                <a href="#" class="text-primary-600 hover:underline">
                    {{ __('auth.ui.register.privacy') }}
                </a>
                {{ __('auth.ui.register.of_site') }}
            </p>

            <x-button block size="lg">
                {{ __('auth.ui.register.submit') }}
            </x-button>
        </form>
    </div>

    <p class="mt-8 text-center text-sm text-muted">
        {{ __('auth.ui.register.have_account') }}

        <a
            href="{{ route('login') }}"
            class="font-semibold text-primary-600 hover:text-primary-700 dark:text-primary-400"
        >
            {{ __('auth.ui.register.login') }}
        </a>
    </p>
</x-guest-layout>