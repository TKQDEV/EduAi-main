<?php

namespace App\Services\Student;

use App\Models\Comment;
use App\Models\Lesson;
use App\Models\User;
use App\Notifications\NewQuestionNotification;
use App\Repositories\Contracts\CommentRepositoryInterface;

/**
 * Hỏi đáp theo bài học. Câu trả lời chỉ lồng 1 cấp (trả lời một câu trả lời -> gắn vào câu hỏi gốc).
 */
class CommentService
{
    public function __construct(private readonly CommentRepositoryInterface $comments) {}

    /**
     * Đặt câu hỏi (không có $parentId) hoặc trả lời. Bình luận cha phải thuộc bài học (404).
     * Thông báo: câu hỏi mới -> giảng viên; câu trả lời -> người hỏi.
     */
    public function post(User $user, Lesson $lesson, string $content, ?int $parentId): Comment
    {
        $course = $lesson->section->course;
        $parent = null;

        if ($parentId !== null) {
            $parent = $this->comments->findInLessonOrFail($lesson, $parentId);
            $parent = $parent->parent ?? $parent; // giữ tối đa 1 cấp
        }

        /** @var Comment $comment */
        $comment = $this->comments->create([
            'lesson_id' => $lesson->id,
            'user_id' => $user->id,
            'parent_id' => $parent?->id,
            'content' => $content,
        ]);
        $comment->setRelation('lesson', $lesson)->setRelation('user', $user);

        if (! $parent && $course->instructor_id !== $user->id) {
            $course->instructor?->notify(new NewQuestionNotification($comment));
        } elseif ($parent && $parent->user_id !== $user->id) {
            $parent->user?->notify(new NewQuestionNotification($comment, isReply: true));
        }

        return $comment;
    }

    /** Xoá câu hỏi / câu trả lời, trả về bài học chứa nó */
    public function delete(Comment $comment): Lesson
    {
        $lesson = $comment->lesson;
        $this->comments->delete($comment);

        return $lesson;
    }
}
