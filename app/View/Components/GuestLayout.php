<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Layout xác thực chia đôi (đăng nhập, đăng ký, quên mật khẩu...): <x-guest-layout title="Đăng nhập">
 */
class GuestLayout extends Component
{
    public function __construct(public ?string $title = null) {}

    public function render(): View
    {
        return view('layouts.auth');
    }
}
