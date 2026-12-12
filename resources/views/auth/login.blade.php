<x-guest-layout :title="__('auth.ui.login.page_title')">
    <h1 class="text-3xl font-bold">
        {{ __('auth.ui.login.heading') }}
    </h1>

    <p class="mt-2 text-muted">
        {{ __('auth.ui.login.description') }}
    </p>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <div class="mt-8">
        @include('auth.partials.google-button', [
            'label' => __('auth.ui.login.google')
        ])

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <x-input
                name="email"
                type="email"
                :label="__('auth.ui.login.email')"
                icon="user"
                :placeholder="__('auth.ui.login.email_placeholder')"
                required
                autofocus
                autocomplete="username"
            />

            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="password" class="text-sm font-medium">
                        {{ __('auth.ui.login.password') }}
                    </label>

                    <a
                        href="{{ route('password.request') }}"
                        class="text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-400"
                    >
                        {{ __('auth.ui.login.forgot_password') }}
                    </a>
                </div>

                <x-input
                    name="password"
                    type="password"
                    icon="lock-closed"
                    :placeholder="__('auth.ui.login.password_placeholder')"
                    required
                    autocomplete="current-password"
                />
            </div>

            <label for="remember_me" class="flex items-center gap-2">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="rounded border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-900"
                >

                <span class="text-sm text-muted">
                    {{ __('auth.ui.login.remember') }}
                </span>
            </label>

            <x-button block size="lg">
                {{ __('auth.ui.login.submit') }}
            </x-button>
        </form>
    </div>

    <p class="mt-8 text-center text-sm text-muted">
        {{ __('auth.ui.login.no_account') }}

        <a
            href="{{ route('register') }}"
            class="font-semibold text-primary-600 hover:text-primary-700 dark:text-primary-400"
        >
            {{ __('auth.ui.login.register') }}
        </a>
    </p>

    @if (app()->environment('local'))
        <div class="mt-8 rounded-2xl border border-dashed border-line p-4 text-xs text-muted dark:border-line-dark">
            <p class="font-semibold text-ink dark:text-slate-200">
                {{ __('auth.ui.login.demo_title') }}
            </p>

            <div class="mt-2 flex flex-wrap gap-2" x-data>
                @foreach ([
                    __('auth.ui.login.demo_roles.admin') => 'admin@eduverse.test',
                    __('auth.ui.login.demo_roles.instructor') => 'instructor@eduverse.test',
                    __('auth.ui.login.demo_roles.student') => 'student@eduverse.test',
                ] as $label => $email)
                    <button
                        type="button"
                        class="rounded-lg bg-slate-100 px-2.5 py-1 font-medium hover:bg-primary-50 hover:text-primary-700 dark:bg-slate-800"
                        @click="document.getElementById('email').value = @js($email); document.getElementById('password').value = 'password'"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>
        </div>
    @endif
</x-guest-layout>