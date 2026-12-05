<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/** Đơn đăng ký trở thành giảng viên */
class InstructorApplicationRequest extends FormRequest
{
    /** Chỉ học viên mới gửi đơn; giảng viên / admin được chuyển về khu vực giảng viên */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isStudent();
    }

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(redirect()->route('instructor.dashboard'));
    }

    public function rules(): array
    {
        return [
            'expertise' => ['required', 'string', 'min:5', 'max:255'],
            'experience' => ['required', 'string', 'min:50', 'max:5000'],
            'cv_url' => ['nullable', 'url', 'max:255'],
            'agree' => ['accepted'],
        ];
    }

    /** Dữ liệu lưu vào đơn (bỏ ô cam kết) */
    public function applicationData(): array
    {
        return $this->safe()->only(['expertise', 'experience', 'cv_url']);
    }

    public function attributes(): array
    {
        return ['expertise' => 'lĩnh vực chuyên môn', 'experience' => 'kinh nghiệm', 'cv_url' => 'link CV / hồ sơ'];
    }

    public function messages(): array
    {
        return ['agree.accepted' => 'Vui lòng cam kết nội dung giảng dạy là của bạn.'];
    }
}
