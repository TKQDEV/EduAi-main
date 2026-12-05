<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function __construct(private readonly AuthService $auth) {}

    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Đăng ký tài khoản học viên. Sự kiện Registered sẽ gửi email xác thực.
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = $this->auth->register($request->validated());

        Auth::login($user);

        return redirect(route('dashboard', absolute: false))
            ->with('success', 'Đăng ký thành công! Vui lòng kiểm tra email để xác thực tài khoản.');
    }
}
