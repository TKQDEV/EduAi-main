<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

/** Đánh giá khoá học: chỉ người được đánh giá (đã mua) */
class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('rate', $this->route('course'));
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return ['rating' => 'số sao', 'comment' => 'nhận xét'];
    }

    public function messages(): array
    {
        return ['rating.required' => 'Vui lòng chọn số sao đánh giá.'];
    }
}
