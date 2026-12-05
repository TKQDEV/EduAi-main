<?php

namespace App\Http\Requests\Instructor;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Foundation\Http\FormRequest;

/** Thao tác trên bài học của khoá: bài phải thuộc khoá (404), người dùng phải có quyền sửa khoá */
class ManageLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Course $course */
        $course = $this->route('course');
        /** @var Lesson|null $lesson */
        $lesson = $this->route('lesson');

        abort_if($lesson && $lesson->section?->course_id !== $course->id, 404);

        return $this->user()->can('update', $course);
    }

    public function rules(): array
    {
        return [];
    }
}
