<?php

namespace App\Http\Requests\Student;

use App\Models\Course;
use App\Models\QuizAttempt;
use Illuminate\Foundation\Http\FormRequest;

/** Lượt làm quiz phải của chính người dùng (403) và thuộc khoá học trên URL (404) */
class QuizAttemptRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Course $course */
        $course = $this->route('course');
        /** @var QuizAttempt $attempt */
        $attempt = $this->route('attempt');

        if ($attempt->user_id !== $this->user()->id) {
            return false;
        }

        abort_unless($attempt->quiz->lesson?->section?->course_id === $course->id, 404);

        return true;
    }

    public function rules(): array
    {
        return [];
    }
}
