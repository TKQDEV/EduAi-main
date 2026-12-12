<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class ApplyCouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['coupon' => mb_strtoupper(trim((string) $this->input('coupon')))]);
    }

    public function rules(): array
    {
        return [
            'coupon' => ['required', 'string', 'max:50'],
        ];
    }

    public function attributes(): array
    {
        return [
            'coupon' => __('cart.fields.coupon'),
        ];
    }
}
