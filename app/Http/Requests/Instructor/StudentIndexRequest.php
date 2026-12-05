<?php

namespace App\Http\Requests\Instructor;

use Illuminate\Foundation\Http\FormRequest;

/** Bộ lọc danh sách học viên: khoá học, tiến độ, từ khoá (tên / email) */
class StudentIndexRequest extends FormRequest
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
        return [
            'course' => ['integer'],
            'progress' => ['nullable', 'string', 'max:20'],
            'q' => ['nullable', 'string', 'max:255'],
        ];
    }

    /** @return array{course: int, progress: string, q: string} */
    public function filters(): array
    {
        return [
            'course' => (int) $this->validated('course'),
            'progress' => $this->string('progress')->toString(),
            'q' => $this->string('q')->trim()->toString(),
        ];
    }
}
