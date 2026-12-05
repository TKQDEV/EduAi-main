<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewPasswordController extends Controller
{
    public function __construct(private readonly AuthService $auth) {}

    /**
     * Display the password reset view.
     */
    public function create(Request $request): View
    {
        return view('auth.reset-password', ['request' => $request]);
    }

    /**
     * Handle an incoming new password request. Token / email sai -> ValidationException quay lại form.
     */
    public function store(ResetPasswordRequest $request): RedirectResponse
    {
        $status = $this->auth->resetPassword($request->credentials());

        return redirect()->route('login')->with('status', $status);
    }
}
