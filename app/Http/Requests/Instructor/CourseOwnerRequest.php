<?php

namespace App\Http\Requests\Instructor;

use Illuminate\Foundation\Http\FormRequest;

/** Chủ khoá (hoặc admin) mới được mở trình chỉnh sửa / rút yêu cầu duyệt, kể cả khi đang chờ duyệt */
class CourseOwnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin() || $this->route('course')->instructor_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [];
    }
}
