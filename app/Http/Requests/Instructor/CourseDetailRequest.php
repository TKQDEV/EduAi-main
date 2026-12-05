<?php

namespace App\Http\Requests\Instructor;

use Illuminate\Foundation\Http\FormRequest;

/** Bước 2 wizard: nội dung chi tiết */
class CourseDetailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Bỏ các dòng trống trong danh sách động */
    protected function prepareForValidation(): void
    {
        $clean = fn ($items) => array_values(array_filter(array_map('trim', (array) $items), fn ($v) => $v !== ''));

        $this->merge([
            'what_you_learn' => $clean($this->input('what_you_learn', [])),
            'requirements' => $clean($this->input('requirements', [])),
        ]);
    }

    public function rules(): array
    {
        return [
            'description' => ['required', 'string', 'min:50', 'max:50000'],
            'what_you_learn' => ['required', 'array', 'min:3', 'max:20'],
            'what_you_learn.*' => ['string', 'max:200'],
            'requirements' => ['nullable', 'array', 'max:20'],
            'requirements.*' => ['string', 'max:200'],
        ];
    }

    public function attributes(): array
    {
        return [
            'description' => 'mô tả chi tiết',
            'what_you_learn' => 'mục "Bạn sẽ học được gì"',
            'what_you_learn.*' => 'mục "Bạn sẽ học được gì"',
            'requirements' => 'yêu cầu',
            'requirements.*' => 'yêu cầu',
        ];
    }

    public function messages(): array
    {
        return ['what_you_learn.min' => 'Cần ít nhất 3 mục "Bạn sẽ học được gì".'];
    }
}
