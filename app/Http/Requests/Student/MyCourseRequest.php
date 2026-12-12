<?php

namespace App\Http\Requests\Student;

use App\Services\Student\MyCourseService;
use Illuminate\Foundation\Http\FormRequest;

/** Tab (?tab=) and search keyword (?q=) for the My Courses page. */
class MyCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // The route requires authentication.
    }

    protected function prepareForValidation(): void
    {
        $tab = $this->query('tab');

        // Invalid tab -> fall back to the default "learning" tab.
        $this->merge([
            'tab' => is_string($tab) && array_key_exists($tab, MyCourseService::TABS) ? $tab : 'learning',
            'q' => is_string($this->query('q')) ? trim($this->query('q')) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'tab' => ['required', 'string'],
            'q' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return ['q' => __('my_courses.fields.search')];
    }

    public function tab(): string
    {
        return $this->validated('tab');
    }

    public function search(): string
    {
        return (string) $this->validated('q');
    }
}
