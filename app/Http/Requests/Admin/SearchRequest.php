<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** Tìm kiếm nhanh trên thanh trên cùng của trang quản trị (?q=) */
class SearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['q' => ['nullable', 'string', 'max:255']];
    }

    public function keyword(): string
    {
        return trim((string) $this->validated('q'));
    }
}
