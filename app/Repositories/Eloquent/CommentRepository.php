<?php

namespace App\Repositories\Eloquent;

use App\Models\Comment;
use App\Models\Lesson;
use App\Repositories\Contracts\CommentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class CommentRepository extends BaseRepository implements CommentRepositoryInterface
{
    protected function model(): string
    {
        return Comment::class;
    }

    /* ---------------- Hỏi đáp trong trang học ---------------- */

    public function paginateLessonQuestions(Lesson $lesson, int $perPage, string $pageName): LengthAwarePaginator
    {
        return Comment::questions()->where('lesson_id', $lesson->id)
            ->with(['user:id,name,avatar,role', 'replies.user:id,name,avatar,role'])
            ->withCount('replies')
            ->latest()
            ->paginate($perPage, pageName: $pageName);
    }

    public function findInLessonOrFail(Lesson $lesson, int $id): Comment
    {
        return Comment::where('lesson_id', $lesson->id)->with(['user', 'parent.user'])->findOrFail($id);
    }

    /* ---------------- Kiểm duyệt AI ---------------- */

    public function saveModeration(Comment $comment, array $attributes): void
    {
        $comment->forceFill($attributes)->saveQuietly();
    }

    public function latestUnmoderated(int $limit): Collection
    {
        return Comment::whereNull('moderated_at')->latest()->take($limit)->get();
    }

    /* ---------------- Admin ---------------- */

    public function countFlagged(): int
    {
        return Comment::where('is_flagged', true)->count();
    }

    public function flaggedWithContext(int $limit): Collection
    {
        return Comment::where('is_flagged', true)
            ->with(['user:id,name,avatar', 'lesson:id,title,section_id', 'lesson.section:id,course_id', 'lesson.section.course:id,title,slug'])
            ->latest()->take($limit)->get();
    }

    public function countUnmoderated(): int
    {
        return Comment::whereNull('moderated_at')->count();
    }

    /* ---------------- Giảng viên: hỏi đáp ---------------- */

    public function unansweredQuestionsQuery(int $instructorId): Builder
    {
        return Comment::questions()
            ->whereHas('lesson.section.course', fn ($q) => $q->where('instructor_id', $instructorId))
            ->whereDoesntHave('replies', fn ($q) => $q->where('user_id', $instructorId))
            ->where('user_id', '!=', $instructorId);
    }

    public function latestUnansweredQuestions(int $instructorId, int $limit): Collection
    {
        return $this->unansweredQuestionsQuery($instructorId)
            ->with(['user:id,name,avatar', 'lesson:id,title'])->latest()->take($limit)->get();
    }

    public function paginateInstructorQuestions(int $instructorId, bool $onlyUnanswered, ?int $courseId, int $perPage): LengthAwarePaginator
    {
        $query = $onlyUnanswered
            ? $this->unansweredQuestionsQuery($instructorId)
            : Comment::questions()->whereHas('lesson.section.course', fn ($q) => $q->where('instructor_id', $instructorId));

        return $query
            ->when($courseId, fn ($q) => $q->whereHas('lesson.section', fn ($s) => $s->where('course_id', $courseId)))
            ->with(['user:id,name,avatar', 'lesson:id,title,section_id', 'lesson.section:id,course_id', 'lesson.section.course:id,title,slug', 'replies.user:id,name,avatar,role'])
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function createReply(Comment $question, int $userId, string $content): Comment
    {
        return $question->replies()->create([
            'user_id' => $userId,
            'lesson_id' => $question->lesson_id,
            'content' => $content,
        ]);
    }
}
