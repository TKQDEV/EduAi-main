<x-guest-layout :title="__('auth.ui.verify.page_title')">
    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-primary-50 text-primary-600 dark:bg-primary-500/15 dark:text-primary-300">
        <x-icon name="chat-bubble" class="h-7 w-7" />
    </div>

    <h1 class="mt-6 text-3xl font-bold">
        {{ __('auth.ui.verify.heading') }}
    </h1>

    <p class="mt-2 text-muted">
        {{ __('auth.ui.verify.description_before') }}

        <strong class="text-ink dark:text-white">
            {{ auth()->user()->email }}
        </strong>.

        {{ __('auth.ui.verify.description_after') }}
    </p>

    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status
            class="mt-6"
            :status="__('auth.ui.verify.resent')"
        />
    @endif

    <div class="mt-8 space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-button block size="lg">
                {{ __('auth.ui.verify.resend') }}
            </x-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <x-button variant="ghost" block>
                {{ __('auth.ui.verify.logout') }}
            </x-button>
        </form>
    </div>

    @if (app()->environment('local'))
        <p class="mt-6 text-center text-xs text-muted">
            {{ __('auth.ui.verify.local_notice') }}

            <a
                href="http://localhost:7003"
                target="_blank"
                rel="noopener noreferrer"
                class="font-semibold text-primary-600"
            >
                {{ __('auth.ui.verify.mailpit') }}
            </a>
        </p>
    @endif
</x-guest-layout>