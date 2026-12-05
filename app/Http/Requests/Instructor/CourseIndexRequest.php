<?php

namespace App\Http\Requests\Instructor;

use Illuminate\Foundation\Http\FormRequest;

/** Bộ lọc danh sách khoá học của giảng viên (từ khoá, trạng thái) */
class CourseIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route đã giới hạn role:instructor,admin
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:50'],
        ];
    }

    /** @return array{q: ?string, status: string} */
    public function filters(): array
    {
        return [
            'q' => $this->string('q')->trim()->toString() ?: null,
            'status' => $this->string('status')->toString(),
        ];
    }
}
