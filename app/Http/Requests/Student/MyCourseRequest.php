<?php

namespace App\Http\Requests\Student;

use App\Services\Student\MyCourseService;
use Illuminate\Foundation\Http\FormRequest;

/** Tab (?tab=) và từ khoá tìm kiếm (?q=) của trang "Khoá học của tôi" */
class MyCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route yêu cầu đăng nhập
    }

    protected function prepareForValidation(): void
    {
        $tab = $this->query('tab');

        // Tab không hợp lệ -> về tab mặc định "Đang học"
        $this->merge([
            'tab' => is_string($tab) && array_key_exists($tab, MyCourseService::TABS) ? $tab : 'learning',
            'q' => is_string($this->query('q')) ? trim($this->query('q')) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'tab' => ['required', 'string'],
            'q' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['q' => 'từ khoá'];
    }

    public function tab(): string
    {
        return $this->validated('tab');
    }

    public function search(): string
    {
        return (string) $this->validated('q');
    }
}
