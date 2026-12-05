<?php

namespace App\Http\Requests\Instructor;

use Illuminate\Foundation\Http\FormRequest;

/** Bộ lọc hỏi đáp: chưa trả lời / tất cả, theo khoá học */
class QuestionIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route đã giới hạn role:instructor,admin
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['course' => $this->integer('course')]);
    }

    public function rules(): array
    {
        return ['filter' => ['nullable', 'string', 'max:20'], 'course' => ['integer']];
    }

    /** @return array{filter: string, course: int} */
    public function filters(): array
    {
        return [
            'filter' => $this->string('filter', 'unanswered')->toString(),
            'course' => (int) $this->validated('course'),
        ];
    }
}
