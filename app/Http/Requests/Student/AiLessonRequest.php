<?php

namespace App\Http\Requests\Student;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Foundation\Http\FormRequest;

/**
 * AI trong trang học: AI phải đang bật (404), người dùng phải có quyền học khoá (403)
 * và bài phải thuộc khoá (404).
 */
class AiLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Course $course */
        $course = $this->route('course');
        /** @var Lesson $lesson */
        $lesson = $this->route('lesson');

        abort_unless(ai_enabled(), 404);

        if ($this->user()->cannot('learn', $course)) {
            return false;
        }

        abort_unless($lesson->section?->course_id === $course->id, 404);

        return true;
    }

    public function rules(): array
    {
        return [];
    }
}
