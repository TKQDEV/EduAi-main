<x-guest-layout title="Xác thực email">
    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-primary-50 text-primary-600 dark:bg-primary-500/15 dark:text-primary-300">
        <x-icon name="chat-bubble" class="h-7 w-7" />
    </div>
    <h1 class="mt-6 text-3xl font-bold">Kiểm tra hộp thư của bạn</h1>
    <p class="mt-2 text-muted">
        Chúng tôi đã gửi liên kết xác thực tới <strong class="text-ink dark:text-white">{{ auth()->user()->email }}</strong>.
        Vui lòng bấm vào liên kết trong email để kích hoạt tài khoản.
    </p>

    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status class="mt-6" status="Đã gửi lại liên kết xác thực mới tới email của bạn." />
    @endif

    <div class="mt-8 space-y-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-button block size="lg">Gửi lại email xác thực</x-button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-button variant="ghost" block>Đăng xuất</x-button>
        </form>
    </div>

    @if (app()->environment('local'))
        <p class="mt-6 text-center text-xs text-muted">Môi trường local: xem email tại <a href="http://localhost:7003" target="_blank" class="font-semibold text-primary-600">Mailpit (localhost:7003)</a></p>
    @endif
</x-guest-layout>
