<?php

namespace App\Http\Requests\Student;

use App\Models\Lesson;
use App\Models\Note;
use Illuminate\Foundation\Http\FormRequest;

/** Thêm ghi chú (phải được học khoá của bài) hoặc sửa ghi chú (phải là chủ ghi chú) */
class NoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Note|null $note */
        $note = $this->route('note');
        if ($note) {
            return $this->user()->can('update', $note);
        }

        /** @var Lesson $lesson */
        $lesson = $this->route('lesson');

        return $this->user()->can('learn', $lesson->section->course);
    }

    public function rules(): array
    {
        return [
            'content' => ['required', 'string', 'max:2000'],
            'timestamp' => ['nullable', 'integer', 'min:0', 'max:86400'],
        ];
    }

    public function attributes(): array
    {
        return ['content' => 'nội dung ghi chú', 'timestamp' => 'mốc thời gian'];
    }

    public function noteContent(): string
    {
        return $this->string('content')->trim()->toString();
    }

    public function timestamp(): int
    {
        return $this->integer('timestamp');
    }
}
