<?php

namespace App\Http\Requests\Instructor;

use App\Exceptions\BusinessException;
use Illuminate\Foundation\Http\FormRequest;

/** Xoá khoá học: không cho xoá khoá đã có học viên (báo lỗi thân thiện thay vì 403) */
class CourseDestroyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('delete', $this->route('course'));
    }

    public function rules(): array
    {
        return [];
    }

    protected function failedAuthorization(): void
    {
        throw new BusinessException('Không thể xoá khoá học đã có học viên. Bạn có thể ẩn bằng cách liên hệ quản trị viên.');
    }
}
