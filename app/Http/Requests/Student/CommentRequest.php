<?php

namespace App\Http\Requests\Student;

use App\Models\Lesson;
use Illuminate\Foundation\Http\FormRequest;

/** Đặt câu hỏi / trả lời trong bài học: phải có quyền học khoá của bài */
class CommentRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Lesson $lesson */
        $lesson = $this->route('lesson');

        return $this->user()->can('learn', $lesson->section->course);
    }

    public function rules(): array
    {
        return [
            'content' => ['required', 'string', 'min:5', 'max:3000'],
            'parent_id' => ['nullable', 'integer'],
        ];
    }

    public function attributes(): array
    {
        return ['content' => 'nội dung'];
    }

    public function commentContent(): string
    {
        return $this->string('content')->trim()->toString();
    }

    public function parentId(): ?int
    {
        return $this->filled('parent_id') ? $this->integer('parent_id') : null;
    }
}
