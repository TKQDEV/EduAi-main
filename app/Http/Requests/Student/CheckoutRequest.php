<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_method' => ['required', 'in:vnpay'],
            'terms' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            'payment_method' => 'phương thức thanh toán',
            'terms' => 'điều khoản sử dụng',
        ];
    }

    public function messages(): array
    {
        return ['terms.accepted' => 'Vui lòng đồng ý với điều khoản sử dụng trước khi thanh toán.'];
    }
}
