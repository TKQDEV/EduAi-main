<?php

namespace App\Http\Requests\Instructor;

/** Mở trình soạn câu hỏi: chủ khoá hoặc admin (xem được cả khi khoá không còn sửa được) */
class QuizViewRequest extends QuizLessonRequest
{
    protected bool $mustUpdate = false;
}
