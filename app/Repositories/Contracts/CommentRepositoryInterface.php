<?php

namespace App\Repositories\Contracts;

use App\Models\Comment;
use App\Models\Lesson;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Truy vấn dữ liệu Comment.
 */
interface CommentRepositoryInterface extends BaseRepositoryInterface
{
    /* ---------------- Hỏi đáp trong trang học ---------------- */

    /**
     * Câu hỏi của bài học, mới nhất trước, kèm người viết + câu trả lời (replies_count).
     *
     * @return LengthAwarePaginator<int, Comment>
     */
    public function paginateLessonQuestions(Lesson $lesson, int $perPage, string $pageName): LengthAwarePaginator;

    /** Bình luận thuộc bài học (kèm người viết, câu hỏi gốc + người hỏi), 404 nếu không có */
    public function findInLessonOrFail(Lesson $lesson, int $id): Comment;

    /* ---------------- Kiểm duyệt AI ---------------- */

    /**
     * Lưu kết quả kiểm duyệt (không bắn sự kiện model).
     *
     * @param  array<string, mixed>  $attributes
     */
    public function saveModeration(Comment $comment, array $attributes): void;

    /**
     * Bình luận chưa được AI kiểm duyệt, mới nhất trước.
     *
     * @return Collection<int, Comment>
     */
    public function latestUnmoderated(int $limit): Collection;

    /* ---------------- Admin ---------------- */

    /** Số bình luận bị AI đánh dấu */
    public function countFlagged(): int;

    /**
     * Bình luận bị AI đánh dấu, mới nhất trước (kèm người viết, bài học -> chương -> khoá học).
     *
     * @return Collection<int, Comment>
     */
    public function flaggedWithContext(int $limit): Collection;

    public function countUnmoderated(): int;

    //

    /* ---------------- Giảng viên: hỏi đáp ---------------- */

    /**
     * Câu hỏi trong khoá của giảng viên mà giảng viên chưa trả lời (không tính câu do chính giảng viên hỏi).
     *
     * @return Builder<Comment>
     */
    public function unansweredQuestionsQuery(int $instructorId): Builder;

    /**
     * Câu hỏi chưa trả lời mới nhất (kèm người hỏi, bài học) cho dashboard.
     *
     * @return Collection<int, Comment>
     */
    public function latestUnansweredQuestions(int $instructorId, int $limit): Collection;

    /**
     * Câu hỏi trong các khoá của giảng viên (chỉ câu chưa trả lời hoặc tất cả), lọc theo khoá, mới nhất trước.
     *
     * @return LengthAwarePaginator<int, Comment>
     */
    public function paginateInstructorQuestions(int $instructorId, bool $onlyUnanswered, ?int $courseId, int $perPage): LengthAwarePaginator;

    /** Thêm câu trả lời cho câu hỏi gốc */
    public function createReply(Comment $question, int $userId, string $content): Comment;
}
