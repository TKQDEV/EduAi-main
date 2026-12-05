<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\RedirectResponse;

/**
 * Đăng nhập mạng xã hội (Google) thất bại: luôn quay về trang đăng nhập kèm thông báo lỗi (flash "error").
 * Không dùng back() vì trang trước có thể là trang của Google.
 */
class SocialLoginException extends Exception
{
    public function render(): RedirectResponse
    {
        return redirect()->route('login')->with('error', $this->getMessage());
    }

    /** Lỗi do người dùng / cấu hình, không ghi vào log lỗi */
    public function report(): bool
    {
        return true;
    }
}
