<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** Bộ lọc đánh giá (?visibility=hidden|visible&rating=1..5&q=); giá trị lạ được bỏ qua */
class ReviewIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:255'],
            'visibility' => ['nullable', 'string', 'max:20'],
            'rating' => ['nullable'],
        ];
    }

    /** @return array{q: string, visibility: string, rating: int} */
    public function filters(): array
    {
        return [
            'q' => trim((string) $this->validated('q')),
            'visibility' => (string) $this->validated('visibility'),
            'rating' => $this->integer('rating'),
        ];
    }
}
