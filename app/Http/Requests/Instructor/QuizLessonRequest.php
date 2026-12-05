<?php

namespace App\Http\Requests\Instructor;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Thao tác trên bài trắc nghiệm của khoá: bài phải là trắc nghiệm và thuộc khoá (404);
 * thao tác sửa cần quyền sửa khoá, chỉ xem thì chủ khoá hoặc admin; câu hỏi (nếu có) phải thuộc bài (404).
 */
class QuizLessonRequest extends FormRequest
{
    /** false: chỉ xem (chủ khoá / admin, kể cả khi khoá đang chờ duyệt) */
    protected bool $mustUpdate = true;

    public function authorize(): bool
    {
        /** @var Course $course */
        $course = $this->route('course');
        /** @var Lesson $lesson */
        $lesson = $this->route('lesson');

        abort_unless($lesson->type === 'quiz' && $lesson->section?->course_id === $course->id, 404);

        $allowed = $this->mustUpdate
            ? $this->user()->can('update', $course)
            : $this->user()->isAdmin() || $course->instructor_id === $this->user()->id;

        if ($allowed && ($question = $this->route('question')) instanceof Question) {
            abort_unless($lesson->quiz && $question->quiz_id === $lesson->quiz->id, 404);
        }

        return $allowed;
    }

    public function rules(): array
    {
        return [];
    }
}
