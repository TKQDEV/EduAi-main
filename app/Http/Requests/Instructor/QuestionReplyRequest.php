<?php

namespace App\Http\Requests\Instructor;

use App\Models\Comment;
use Illuminate\Foundation\Http\FormRequest;

/** Giảng viên của khoá (hoặc admin) trả lời câu hỏi gốc của học viên */
class QuestionReplyRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Comment $comment */
        $comment = $this->route('comment');
        $course = $comment->lesson->section->course;

        return $comment->parent_id === null
            && ($course->instructor_id === $this->user()->id || $this->user()->isAdmin());
    }

    public function rules(): array
    {
        return ['content' => ['required', 'string', 'min:2', 'max:5000']];
    }

    public function attributes(): array
    {
        return ['content' => 'câu trả lời'];
    }
}
