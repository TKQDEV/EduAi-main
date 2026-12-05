<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** Từ chối khoá chờ duyệt / gỡ khoá đang bán: bắt buộc nêu lý do */
class RejectCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['reason' => ['required', 'string', 'min:10', 'max:2000']];
    }

    public function attributes(): array
    {
        return ['reason' => 'lý do'];
    }
}
