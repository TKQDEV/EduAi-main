<x-guest-layout title="Xác nhận mật khẩu">
    <h1 class="text-3xl font-bold">Xác nhận mật khẩu</h1>
    <p class="mt-2 text-muted">Đây là khu vực bảo mật. Vui lòng nhập lại mật khẩu để tiếp tục.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-8 space-y-5">
        @csrf
        <x-input name="password" type="password" label="Mật khẩu" icon="lock-closed" required autocomplete="current-password" />
        <x-button block size="lg">Xác nhận</x-button>
    </form>
</x-guest-layout>
