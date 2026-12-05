<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Dữ liệu VNPay gửi về (Return URL / IPN) qua query string.
 * Không validate từng trường: tính hợp lệ được bảo đảm bằng chữ ký vnp_SecureHash (VNPayService::verify).
 */
class VNPayCallbackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // VNPay / trình duyệt người dùng gọi về, không cần đăng nhập
    }

    public function rules(): array
    {
        return [];
    }

    /** @return array<string, mixed> toàn bộ tham số vnp_* đã ký */
    public function params(): array
    {
        return $this->query();
    }
}
