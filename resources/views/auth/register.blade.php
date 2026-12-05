<x-guest-layout title="Đăng ký">
    <h1 class="text-3xl font-bold">Tạo tài khoản mới</h1>
    <p class="mt-2 text-muted">Miễn phí và chỉ mất chưa đầy 1 phút.</p>

    <div class="mt-8">
        @include('auth.partials.google-button', ['label' => 'Đăng ký với Google'])

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf
            <x-input name="name" label="Họ tên" icon="user" placeholder="Nguyễn Văn A" required autofocus autocomplete="name" />
            <x-input name="email" type="email" label="Email" icon="chat-bubble" placeholder="ban@email.com" required autocomplete="username" />
            <x-input name="password" type="password" label="Mật khẩu" icon="lock-closed" hint="Tối thiểu 8 ký tự." required autocomplete="new-password" />
            <x-input name="password_confirmation" type="password" label="Xác nhận mật khẩu" icon="lock-closed" required autocomplete="new-password" />

            <p class="text-xs text-muted">Bằng việc đăng ký, bạn đồng ý với <a href="#" class="text-primary-600 hover:underline">Điều khoản sử dụng</a> và <a href="#" class="text-primary-600 hover:underline">Chính sách bảo mật</a> của EduVerse.</p>

            <x-button block size="lg">Đăng ký</x-button>
        </form>
    </div>

    <p class="mt-8 text-center text-sm text-muted">
        Đã có tài khoản?
        <a href="{{ route('login') }}" class="font-semibold text-primary-600 hover:text-primary-700 dark:text-primary-400">Đăng nhập</a>
    </p>
</x-guest-layout>
