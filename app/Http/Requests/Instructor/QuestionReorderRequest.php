<?php

namespace App\Http\Requests\Instructor;

/** Kéo thả sắp xếp câu hỏi trắc nghiệm (AJAX) */
class QuestionReorderRequest extends QuizLessonRequest
{
    public function rules(): array
    {
        return ['ids' => ['required', 'array'], 'ids.*' => ['integer']];
    }
}
