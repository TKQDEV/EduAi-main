<?php

namespace App\Http\Requests\Instructor;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Lưu thứ tự giáo trình sau khi kéo thả (AJAX).
 * Body: { sections: [ { id: 1, lessons: [5, 3, 9] }, ... ] } — bài có thể được kéo sang chương khác.
 */
class CurriculumReorderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('course'));
    }

    public function rules(): array
    {
        return [
            'sections' => ['required', 'array'],
            'sections.*.id' => ['required', 'integer'],
            'sections.*.lessons' => ['present', 'array'],
            'sections.*.lessons.*' => ['integer'],
        ];
    }
}
