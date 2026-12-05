<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** Bộ lọc người dùng (?q=&role=&status=active|locked); giá trị lạ được bỏ qua */
class UserIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:255'],
            'role' => ['nullable', 'string', 'max:20'],
            'status' => ['nullable', 'string', 'max:20'],
        ];
    }

    /** @return array{q: string, role: string, status: string} */
    public function filters(): array
    {
        return [
            'q' => trim((string) $this->validated('q')),
            'role' => (string) $this->validated('role'),
            'status' => (string) $this->validated('status'),
        ];
    }
}
