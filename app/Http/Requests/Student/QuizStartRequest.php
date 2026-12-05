<?php

namespace App\Http\Requests\Student;

use App\Models\Course;
use App\Models\Quiz;
use Illuminate\Foundation\Http\FormRequest;

/** Bắt đầu làm quiz: quiz phải thuộc khoá trên URL (404) và người dùng phải có quyền học (403) */
class QuizStartRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Course $course */
        $course = $this->route('course');
        /** @var Quiz $quiz */
        $quiz = $this->route('quiz');

        abort_unless($quiz->lesson?->section?->course_id === $course->id, 404);

        return $this->user()->can('learn', $course);
    }

    public function rules(): array
    {
        return [];
    }
}
