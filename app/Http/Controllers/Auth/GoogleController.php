<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\GoogleAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Đăng nhập / đăng ký bằng Google (Laravel Socialite).
 * Lỗi (chưa cấu hình, Google lỗi, tài khoản bị khoá) -> SocialLoginException tự quay về trang đăng nhập.
 */
class GoogleController extends Controller
{
    public function __construct(private readonly GoogleAuthService $google) {}

    public function redirect(): RedirectResponse
    {
        return $this->google->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        $user = $this->google->resolveUser();

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false))
            ->with('success', 'Chào mừng '.$user->name.'!');
    }
}
