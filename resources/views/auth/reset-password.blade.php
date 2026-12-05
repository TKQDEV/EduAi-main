<x-guest-layout title="Đặt lại mật khẩu">
    <h1 class="text-3xl font-bold">Đặt lại mật khẩu</h1>
    <p class="mt-2 text-muted">Nhập mật khẩu mới cho tài khoản của bạn.</p>

    <form method="POST" action="{{ route('password.store') }}" class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-input name="email" type="email" label="Email" icon="user" :value="$request->email" required autocomplete="username" />
        <x-input name="password" type="password" label="Mật khẩu mới" icon="lock-closed" hint="Tối thiểu 8 ký tự." required autofocus autocomplete="new-password" />
        <x-input name="password_confirmation" type="password" label="Xác nhận mật khẩu" icon="lock-closed" required autocomplete="new-password" />

        <x-button block size="lg">Đặt lại mật khẩu</x-button>
    </form>
</x-guest-layout>
