<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function __construct(private readonly AuthService $auth) {}

    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request. Không gửi được -> ValidationException quay lại form.
     */
    public function store(ForgotPasswordRequest $request): RedirectResponse
    {
        return back()->with('status', $this->auth->sendResetLink($request->validated('email')));
    }
}
