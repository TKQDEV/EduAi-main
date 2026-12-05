<?php

namespace App\Services\Instructor;

use App\Models\Comment;
use App\Models\User;
use App\Notifications\NewQuestionNotification;
use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Services\InstructorStatsService;

/** Hỏi đáp: giảng viên xem và trả lời câu hỏi của học viên ngay trong khu vực quản lý */
class DiscussionService
{
    public function __construct(
        private readonly CommentRepositoryInterface $comments,
        private readonly CourseRepositoryInterface $courses,
        private readonly InstructorStatsService $stats,
    ) {}

    /**
     * Dữ liệu trang hỏi đáp.
     *
     * @param  array{filter: string, course: int}  $filters
     * @return array<string, mixed>
     */
    public function index(int $instructorId, array $filters): array
    {
        return [
            'questions' => $this->comments->paginateInstructorQuestions($instructorId, $filters['filter'] !== 'all', $filters['course'] ?: null, 10),
            'courses' => $this->courses->titlesByInstructor($instructorId),
            'courseId' => $filters['course'],
            'filter' => $filters['filter'],
            'unansweredCount' => $this->stats->unansweredQuestionCount($instructorId),
        ];
    }

    /** Trả lời câu hỏi và báo cho người hỏi (trừ khi tự trả lời câu của mình) */
    public function reply(Comment $question, User $author, string $content): Comment
    {
        $reply = $this->comments->createReply($question, $author->id, trim($content));
        $reply->setRelation('lesson', $question->lesson)->setRelation('user', $author);

        if ($question->user_id !== $author->id) {
            $question->user?->notify(new NewQuestionNotification($reply, isReply: true));
        }

        return $reply;
    }
}
