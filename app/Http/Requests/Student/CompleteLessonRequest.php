<?php

namespace App\Http\Requests\Student;

/** Đánh dấu / bỏ đánh dấu hoàn thành bài học (AJAX) */
class CompleteLessonRequest extends LessonAccessRequest
{
    public function rules(): array
    {
        return [
            'completed' => ['sometimes', 'boolean'],
        ];
    }

    /** Mặc định là đánh dấu hoàn thành */
    public function completed(): bool
    {
        return $this->boolean('completed', true);
    }
}
