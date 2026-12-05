<?php

namespace App\Services\Student;

use App\Exceptions\BusinessException;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use App\Repositories\Contracts\CertificateRepositoryInterface;
use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Repositories\Contracts\LessonProgressRepositoryInterface;
use App\Repositories\Contracts\NoteRepositoryInterface;
use App\Repositories\Contracts\QuizAttemptRepositoryInterface;
use App\Repositories\Contracts\QuizRepositoryInterface;
use App\Repositories\Contracts\ReviewRepositoryInterface;
use App\Services\AiService;
use App\Services\CertificateService;
use App\Services\ProgressService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Trang học: video/tài liệu/quiz, giáo trình, tiến độ, ghi chú, hỏi đáp, tài liệu đính kèm.
 */
class LearningService
{
    /** Các tab hợp lệ dưới trình phát */
    public const TABS = ['overview', 'qa', 'notes', 'files', 'ai', 'summary'];

    public function __construct(
        private readonly ProgressService $progress,
        private readonly CertificateService $certificateService,
        private readonly AiService $ai,
        private readonly CourseRepositoryInterface $courses,
        private readonly EnrollmentRepositoryInterface $enrollments,
        private readonly QuizRepositoryInterface $quizzes,
        private readonly QuizAttemptRepositoryInterface $attempts,
        private readonly CommentRepositoryInterface $comments,
        private readonly LessonProgressRepositoryInterface $lessonProgress,
        private readonly NoteRepositoryInterface $notes,
        private readonly CertificateRepositoryInterface $certificates,
        private readonly ReviewRepositoryInterface $reviews,
    ) {}

    /**
     * Dữ liệu trang học.
     * Không chỉ định bài -> trả về bài cần chuyển tới (bài đang học dở, hoặc bài đầu tiên chưa hoàn thành);
     * ngược lại trả về mảng biến cho view learning.show.
     *
     * @return Lesson|array<string, mixed>
     */
    public function lessonPage(User $user, Course $course, ?Lesson $lesson, ?string $tab): Lesson|array
    {
        $this->courses->loadLearningContent($course);
        $lessons = $course->sections->flatMap->lessons->values();

        abort_if($lessons->isEmpty(), 404, 'Khoá học chưa có bài học nào.');

        $enrollment = $this->enrollments->findForUserAndCourse($user, $course);
        $completedIds = $this->progress->completedLessonIds($user, $course);

        if (! $lesson) {
            return $lessons->firstWhere('id', $enrollment?->last_lesson_id)
                ?? $lessons->first(fn (Lesson $l) => ! in_array($l->id, $completedIds))
                ?? $lessons->first();
        }

        $index = $lessons->search(fn (Lesson $l) => $l->id === $lesson->id);
        abort_if($index === false, 404);
        $lesson = $lessons[$index];

        if ($enrollment) {
            $this->enrollments->update($enrollment, ['last_lesson_id' => $lesson->id]);
        }

        return [
            'course' => $course,
            'lesson' => $lesson,
            'lessons' => $lessons,
            'index' => $index,
            'prev' => $lessons[$index - 1] ?? null,
            'next' => $lessons[$index + 1] ?? null,
            'enrollment' => $enrollment,
            'progressPercent' => $enrollment?->progress_percent ?? 0,
            'completedIds' => $completedIds,
            'position' => $this->lessonProgress->lastPosition($user, $lesson),
            'notes' => $this->notes->forUserAndLesson($user, $lesson),
            'questions' => $this->questions($course, $lesson),
            'attachments' => $lessons->filter(fn (Lesson $l) => $l->attachment),
            'quizData' => $this->quizData($user, $lesson),
            'certificate' => $this->certificates->findForUserAndCourse($user, $course),
            'missing' => $enrollment ? $this->certificateService->missingRequirements($user, $course) : [],
            'myReview' => $this->reviews->findForUserAndCourse($user, $course),
            'canRate' => $user->can('rate', $course),
            // Tab "Tóm tắt AI" chỉ có ở bài video / tài liệu
            'aiSummaryState' => $this->ai->enabled() && $lesson->type !== 'quiz' ? $this->ai->summaryState($lesson) : null,
            'tab' => in_array($tab, self::TABS, true) ? $tab : 'overview',
        ];
    }

    /**
     * Đánh dấu / bỏ đánh dấu hoàn thành bài (bài trắc nghiệm chỉ hoàn thành khi làm đạt).
     *
     * @return array{progress: int, completed: bool, certificate: ?Certificate}
     *
     * @throws BusinessException bài trắc nghiệm
     */
    public function setCompleted(User $user, Lesson $lesson, bool $completed): array
    {
        if ($lesson->type === 'quiz') {
            throw new BusinessException('Bài trắc nghiệm được tính hoàn thành khi bạn làm đạt.');
        }

        return $this->progress->setCompleted($user, $lesson, $completed);
    }

    public function savePosition(User $user, Lesson $lesson, int $seconds): void
    {
        $this->progress->savePosition($user, $lesson, $seconds);
    }

    /** Tải tài liệu đính kèm: link ngoài -> chuyển hướng, file trong storage -> tải về, không có -> 404 */
    public function attachmentResponse(Lesson $lesson): Response
    {
        abort_unless($lesson->attachment, 404);

        if (str_starts_with($lesson->attachment, 'http')) {
            return redirect()->away($lesson->attachment);
        }

        abort_unless(Storage::disk('public')->exists($lesson->attachment), 404);

        return Storage::disk('public')->download($lesson->attachment);
    }

    /** Hỏi đáp của bài, 10 câu hỏi / trang */
    private function questions(Course $course, Lesson $lesson): LengthAwarePaginator
    {
        $questions = $this->comments->paginateLessonQuestions($lesson, 10, 'qa_page')
            ->withQueryString()
            ->fragment('qa');

        // CommentPolicy@delete cần lesson -> section -> course của từng bình luận. Gắn sẵn bản sao gọn
        // (không chứa quan hệ vòng) để không lazy load trong view (lỗi khi preventLazyLoading bật).
        $section = $course->sections->firstWhere('id', $lesson->section_id);
        $lessonRef = (clone $lesson)->setRelations([])->setRelation(
            'section', (clone $section)->setRelations([])->setRelation('course', (clone $course)->setRelations([]))
        );
        foreach ($questions as $question) {
            $question->setRelation('lesson', $lessonRef);
            $question->replies->each->setRelation('lesson', $lessonRef);
        }

        return $questions;
    }

    /**
     * Thông tin quiz của bài trắc nghiệm: các lượt đã nộp, điểm cao nhất, đã đạt chưa.
     *
     * @return array<string, mixed>|null
     */
    private function quizData(User $user, Lesson $lesson): ?array
    {
        if ($lesson->type !== 'quiz' || ! $lesson->quiz) {
            return null;
        }

        $attempts = $this->attempts->submittedForUser($user, $lesson->quiz);

        return [
            'quiz' => $this->quizzes->loadQuestionCount($lesson->quiz),
            'attempts' => $attempts,
            'best' => $attempts->max('score'),
            'passed' => $attempts->contains('passed', true),
        ];
    }
}
