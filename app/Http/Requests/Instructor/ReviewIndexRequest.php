<?php

namespace App\Http\Requests\Instructor;

use Illuminate\Foundation\Http\FormRequest;

/** Bộ lọc đánh giá: khoá học, số sao */
class ReviewIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route đã giới hạn role:instructor,admin
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['course' => $this->integer('course'), 'rating' => $this->integer('rating')]);
    }

    public function rules(): array
    {
        return ['course' => ['integer'], 'rating' => ['integer']];
    }

    /** @return array{course: int, rating: int} */
    public function filters(): array
    {
        return ['course' => (int) $this->validated('course'), 'rating' => (int) $this->validated('rating')];
    }
}
