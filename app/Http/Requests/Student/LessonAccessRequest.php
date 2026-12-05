<?php

namespace App\Http\Requests\Student;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Foundation\Http\FormRequest;

/** Thao tác trên một bài của trang học: bài phải thuộc khoá (404) và người dùng phải có quyền học (403) */
class LessonAccessRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Course $course */
        $course = $this->route('course');
        /** @var Lesson $lesson */
        $lesson = $this->route('lesson');

        abort_unless($lesson->section->course_id === $course->id, 404);

        return $this->user()->can('learn', $course);
    }

    public function rules(): array
    {
        return [];
    }
}
