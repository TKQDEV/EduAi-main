<?php

namespace App\Http\Requests\Instructor;

use App\Models\Course;
use App\Models\Section;
use Illuminate\Foundation\Http\FormRequest;

/** Thao tác trên chương của khoá: chương phải thuộc khoá (404), người dùng phải có quyền sửa khoá */
class ManageSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Course $course */
        $course = $this->route('course');
        /** @var Section|null $section */
        $section = $this->route('section');

        abort_if($section && $section->course_id !== $course->id, 404);

        return $this->user()->can('update', $course);
    }

    public function rules(): array
    {
        return [];
    }
}
