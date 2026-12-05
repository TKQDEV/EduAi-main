<?php

namespace App\Http\Requests\Instructor;

use App\Services\AiService;

/** Lưu các câu hỏi AI gợi ý mà giảng viên đã duyệt trong modal xem trước */
class AiQuizStoreRequest extends QuizLessonRequest
{
    public function authorize(): bool
    {
        abort_unless(app(AiService::class)->enabled(), 404);

        return parent::authorize();
    }

    public function rules(): array
    {
        return [
            'questions' => ['required', 'array', 'min:1', 'max:20'],
            'questions.*.question' => ['required', 'string', 'max:2000'],
            'questions.*.answers' => ['required', 'array', 'min:2', 'max:6'],
            'questions.*.answers.*' => ['required', 'string', 'max:255', 'distinct'],
            'questions.*.correct_index' => ['required', 'integer', 'min:0'],
            'questions.*.explanation' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'questions.*.answers.*.required' => 'Đáp án không được để trống.',
            'questions.*.answers.*.distinct' => 'Các đáp án trong một câu không được trùng nhau.',
            'questions.*.question.required' => 'Nội dung câu hỏi không được để trống.',
        ];
    }
}
