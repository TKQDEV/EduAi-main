<?php

namespace App\Http\Requests\Instructor;

/** Câu hỏi trắc nghiệm: 2–6 đáp án, đúng 1 đáp án đúng (quyền kiểm tra ở QuizLessonRequest) */
class QuestionRequest extends QuizLessonRequest
{
    protected function prepareForValidation(): void
    {
        $answers = array_values(array_filter(
            array_map(fn ($a) => trim((string) $a), (array) $this->input('answers', [])),
            fn ($a) => $a !== ''
        ));

        $this->merge(['answers' => $answers]);
    }

    public function rules(): array
    {
        return [
            'content' => ['required', 'string', 'max:2000'],
            'answers' => ['required', 'array', 'min:2', 'max:6'],
            'answers.*' => ['string', 'max:255', 'distinct'],
            'correct' => ['required', 'integer', 'min:0', 'lt:'.max(count($this->input('answers', [])), 1)],
            'explanation' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return ['content' => 'nội dung câu hỏi', 'answers' => 'đáp án', 'answers.*' => 'đáp án', 'correct' => 'đáp án đúng', 'explanation' => 'giải thích'];
    }

    public function messages(): array
    {
        return [
            'answers.min' => 'Cần ít nhất 2 đáp án.',
            'answers.*.distinct' => 'Các đáp án không được trùng nhau.',
            'correct.required' => 'Vui lòng chọn đáp án đúng.',
            'correct.lt' => 'Đáp án đúng không hợp lệ.',
        ];
    }
}
