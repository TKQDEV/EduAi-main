<x-guest-layout title="Đăng nhập">
    <h1 class="text-3xl font-bold">Chào mừng trở lại 👋</h1>
    <p class="mt-2 text-muted">Đăng nhập để tiếp tục hành trình học tập của bạn.</p>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <div class="mt-8">
        @include('auth.partials.google-button', ['label' => 'Đăng nhập với Google'])

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <x-input name="email" type="email" label="Email" icon="user" placeholder="ban@email.com" required autofocus autocomplete="username" />

            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="password" class="text-sm font-medium">Mật khẩu</label>
                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-primary-600 hover:text-primary-700 dark:text-primary-400">Quên mật khẩu?</a>
                </div>
                <x-input name="password" type="password" icon="lock-closed" placeholder="••••••••" required autocomplete="current-password" />
            </div>

            <label for="remember_me" class="flex items-center gap-2">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-900">
                <span class="text-sm text-muted">Ghi nhớ đăng nhập</span>
            </label>

            <x-button block size="lg">Đăng nhập</x-button>
        </form>
    </div>

    <p class="mt-8 text-center text-sm text-muted">
        Chưa có tài khoản?
        <a href="{{ route('register') }}" class="font-semibold text-primary-600 hover:text-primary-700 dark:text-primary-400">Đăng ký miễn phí</a>
    </p>

    @if (app()->environment('local'))
        <div class="mt-8 rounded-2xl border border-dashed border-line p-4 text-xs text-muted dark:border-line-dark">
            <p class="font-semibold text-ink dark:text-slate-200">Tài khoản demo (mật khẩu: password)</p>
            <div class="mt-2 flex flex-wrap gap-2" x-data>
                @foreach (['Admin' => 'admin@eduverse.test', 'Giảng viên' => 'instructor@eduverse.test', 'Học viên' => 'student@eduverse.test'] as $label => $email)
                    <button type="button" class="rounded-lg bg-slate-100 px-2.5 py-1 font-medium hover:bg-primary-50 hover:text-primary-700 dark:bg-slate-800"
                            @click="document.getElementById('email').value = '{{ $email }}'; document.getElementById('password').value = 'password'">{{ $label }}</button>
                @endforeach
            </div>
        </div>
    @endif
</x-guest-layout>
