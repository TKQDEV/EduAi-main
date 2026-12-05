<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Bộ lọc danh sách khoá học ở trang quản trị (?q=&status=&category=&featured=).
 * Trạng thái không hợp lệ được bỏ qua thay vì báo lỗi.
 */
class CourseIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:20'],
            'category' => ['nullable'],
            'featured' => ['nullable'],
        ];
    }

    /** @return array{q: string, status: string, category: int, featured: bool} */
    public function filters(): array
    {
        return [
            'q' => trim((string) $this->validated('q')),
            'status' => (string) $this->validated('status'),
            'category' => $this->integer('category'),
            'featured' => $this->boolean('featured'),
        ];
    }
}
