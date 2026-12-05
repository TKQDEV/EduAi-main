<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Bộ lọc danh sách mã giảm giá (?q=...&state=usable|expired|inactive).
 * Giá trị trạng thái không hợp lệ được bỏ qua thay vì báo lỗi.
 */
class CouponIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:20'],
        ];
    }

    /** @return array{q: string, state: string} */
    public function filters(): array
    {
        return [
            'q' => trim((string) $this->validated('q')),
            'state' => (string) $this->validated('state'),
        ];
    }
}
