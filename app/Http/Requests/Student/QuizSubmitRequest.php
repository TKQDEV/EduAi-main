<?php

namespace App\Http\Requests\Student;

/** Nộp bài trắc nghiệm: answers dạng [question_id => answer_id] */
class QuizSubmitRequest extends QuizAttemptRequest
{
    public function rules(): array
    {
        return [
            'answers' => ['nullable', 'array'],
            'answers.*' => ['integer'],
        ];
    }

    /** @return array<int|string, mixed> */
    public function answers(): array
    {
        return $this->validated('answers') ?? [];
    }
}
