<?php

namespace App\Http\Requests\Instructor;

use App\Services\AiService;
use Illuminate\Validation\Rule;

/** AI sinh câu hỏi trắc nghiệm cho bài (ẩn khi tắt AI) */
class AiQuizGenerateRequest extends QuizLessonRequest
{
    public function authorize(): bool
    {
        abort_unless(app(AiService::class)->enabled(), 404);

        return parent::authorize();
    }

    public function rules(): array
    {
        return [
            'count' => ['required', 'integer', 'between:5,20'],
            'difficulty' => ['required', Rule::in(['easy', 'medium', 'hard'])],
            'notes' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
