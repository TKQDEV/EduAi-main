<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

/** Lọc lịch sử đơn hàng theo trạng thái (?status=) */
class OrderIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route yêu cầu đăng nhập, chỉ xem đơn của chính mình
    }

    public function rules(): array
    {
        return [
            // Trạng thái không thuộc danh sách thì bỏ qua bộ lọc (không báo lỗi)
            'status' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function status(): ?string
    {
        return $this->validated('status');
    }
}
