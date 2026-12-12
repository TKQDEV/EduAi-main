<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_id' => ['required', 'integer', 'exists:courses,id'],
            'buy_now' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'course_id' => __('cart.fields.course'),
        ];
    }
}
