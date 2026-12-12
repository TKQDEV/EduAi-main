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
            'payment_method' => __('checkout.validation.payment_method'),
            'terms' => __('checkout.validation.terms'),
        ];
    }

    public function messages(): array
    {
        return [
            'terms.accepted' => __('checkout.validation.terms_accepted'),
        ];
    }
}
