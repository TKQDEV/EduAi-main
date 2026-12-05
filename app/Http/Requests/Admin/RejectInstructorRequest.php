<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** Từ chối đơn đăng ký giảng viên: bắt buộc ghi lý do */
class RejectInstructorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['note' => ['required', 'string', 'min:10', 'max:1000']];
    }

    public function attributes(): array
    {
        return ['note' => 'lý do'];
    }
}
