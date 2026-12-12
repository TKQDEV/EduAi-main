<?php

namespace App\Http\Requests\Student;

use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/** Mở trang học: chưa có quyền học -> quay về trang giới thiệu khoá kèm cảnh báo */
class LearnShowRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('learn', $this->route('course'));
    }

    protected function failedAuthorization(): void
    {
        /** @var Course $course */
        $course = $this->route('course');

        throw new HttpResponseException(
            redirect()->route('courses.show', $course)->with('warning', __('learning.messages.enrollment_required'))
        );
    }

    public function rules(): array
    {
        return [
            'tab' => ['nullable', 'string', 'max:20'],
        ];
    }

    /** Tab đang mở (chưa lọc theo danh sách tab hợp lệ) */
    public function tab(): ?string
    {
        return $this->validated('tab');
    }
}
