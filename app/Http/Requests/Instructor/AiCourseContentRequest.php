<?php

namespace App\Http\Requests\Instructor;

use App\Services\AiService;
use Illuminate\Foundation\Http\FormRequest;

/** AI viết mô tả, "Bạn sẽ học được gì", yêu cầu đầu vào (ẩn khi tắt AI) */
class AiCourseContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        abort_unless(app(AiService::class)->enabled(), 404);

        return $this->user()->can('update', $this->route('course'));
    }

    public function rules(): array
    {
        return ['key_points' => ['nullable', 'string', 'max:3000']];
    }
}
