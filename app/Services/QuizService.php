<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Repositories\Contracts\QuizAttemptRepositoryInterface;
use App\Repositories\Contracts\QuizRepositoryInterface;
use Carbon\CarbonInterface;

/**
 * Làm bài trắc nghiệm: bắt đầu lượt, chấm điểm, cập nhật hoàn thành bài học khi đạt.
 */
class QuizService
{
    /** Thời gian cho phép nộp trễ (mạng chậm) sau khi hết giờ, tính bằng giây */
    public const GRACE_SECONDS = 60;

    public function __construct(
        private readonly ProgressService $progress,
        private readonly QuizRepositoryInterface $quizzes,
        private readonly QuizAttemptRepositoryInterface $attempts,
        private readonly EnrollmentRepositoryInterface $enrollments,
        private readonly CourseRepositoryInterface $courses,
    ) {}

    /** Lượt đang làm dở (chưa nộp, chưa hết giờ) hoặc tạo lượt mới. 404 nếu quiz chưa có câu hỏi */
    public function start(User $user, Quiz $quiz): QuizAttempt
    {
        abort_unless($this->quizzes->hasQuestions($quiz), 404, 'Bài trắc nghiệm chưa có câu hỏi.');

        $open = $this->attempts->latestOpenForUser($user, $quiz);

        if ($open && ! $this->isExpired($open, $quiz)) {
            return $open;
        }

        /** @var QuizAttempt */
        return $this->attempts->create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'started_at' => now(),
        ]);
    }

    /** Thời điểm hết giờ của lượt làm (null nếu quiz không giới hạn thời gian) */
    public function deadline(QuizAttempt $attempt, Quiz $quiz): ?CarbonInterface
    {
        return $quiz->time_limit ? $attempt->started_at->copy()->addMinutes($quiz->time_limit) : null;
    }

    public function isExpired(QuizAttempt $attempt, Quiz $quiz): bool
    {
        $deadline = $this->deadline($attempt, $quiz);

        return $deadline && now()->greaterThan($deadline->copy()->addSeconds(self::GRACE_SECONDS));
    }

    /**
     * Màn hình làm bài.
     * - submitted: lượt đã nộp -> chuyển sang kết quả
     * - expired: hết giờ khi đang rời trang -> đã chấm luôn những gì có, chuyển sang kết quả
     * - open: dữ liệu cho view learning.quiz
     *
     * @return array{status: 'submitted'|'expired'|'open', data?: array<string, mixed>}
     */
    public function takePage(User $user, Course $course, QuizAttempt $attempt): array
    {
        $quiz = $attempt->quiz;

        if ($attempt->submitted_at) {
            return ['status' => 'submitted'];
        }

        if ($this->isExpired($attempt, $quiz)) {
            $this->submit($attempt, []);

            return ['status' => 'expired'];
        }

        $this->quizzes->loadQuestionsForTaking($quiz);

        return ['status' => 'open', 'data' => [
            'course' => $course,
            'lesson' => $quiz->lesson,
            'quiz' => $quiz,
            'attempt' => $attempt,
            'deadline' => $this->deadline($attempt, $quiz),
            'progressPercent' => $this->enrollments->findForUserAndCourse($user, $course)?->progress_percent ?? 0,
        ]];
    }

    /**
     * Nộp bài từ màn hình làm bài. Lượt đã nộp thì không chấm lại (trả null).
     *
     * @param  array<int|string, mixed>  $answers
     * @return array{attempt: QuizAttempt, late: bool, progress: ?array}|null
     */
    public function submitIfOpen(QuizAttempt $attempt, array $answers): ?array
    {
        return $attempt->submitted_at ? null : $this->submit($attempt, $answers);
    }

    /**
     * Chấm điểm. $answers dạng [question_id => answer_id].
     * Nộp quá hạn (đã trừ thời gian ân hạn) thì không tính đáp án nào.
     *
     * @return array{attempt: QuizAttempt, late: bool, progress: ?array}
     */
    public function submit(QuizAttempt $attempt, array $answers): array
    {
        $quiz = $this->quizzes->loadForGrading($attempt->quiz);
        $late = $this->isExpired($attempt, $quiz);

        // Chỉ giữ đáp án hợp lệ thuộc đúng câu hỏi của quiz
        $chosen = [];
        if (! $late) {
            foreach ($quiz->questions as $question) {
                $answerId = (int) ($answers[$question->id] ?? 0);
                if ($question->answers->contains('id', $answerId)) {
                    $chosen[$question->id] = $answerId;
                }
            }
        }

        $total = $quiz->questions->count();
        $correct = $quiz->questions->filter(fn ($q) => isset($chosen[$q->id]) && $q->answers->firstWhere('is_correct', true)?->id === $chosen[$q->id])->count();
        $score = $total ? (int) round($correct * 100 / $total) : 0;
        $passed = $score >= $quiz->pass_score;

        $this->attempts->update($attempt, [
            'answers' => $chosen,
            'score' => $score,
            'passed' => $passed,
            'submitted_at' => now(),
        ]);

        // Đạt quiz -> bài học dạng quiz được tính là hoàn thành
        $progress = $passed ? $this->progress->setCompleted($attempt->user, $quiz->lesson) : null;

        return ['attempt' => $attempt, 'late' => $late, 'progress' => $progress];
    }

    /**
     * Dữ liệu màn hình kết quả (điểm, đáp án đúng, giải thích). Null nếu lượt chưa nộp.
     *
     * @return array<string, mixed>|null
     */
    public function resultPage(User $user, Course $course, QuizAttempt $attempt): ?array
    {
        if (! $attempt->submitted_at) {
            return null;
        }

        $quiz = $this->quizzes->loadQuestionsWithAnswersForResult($attempt->quiz);
        $this->courses->loadCurriculum($course);
        $lessons = $course->sections->flatMap->lessons->values();
        $index = $lessons->search(fn (Lesson $l) => $l->id === $quiz->lesson_id);

        return [
            'course' => $course,
            'lesson' => $quiz->lesson,
            'quiz' => $quiz,
            'attempt' => $attempt,
            'next' => $index !== false ? ($lessons[$index + 1] ?? null) : null,
            'correctCount' => $quiz->questions->filter(fn ($q) => ($attempt->answers[$q->id] ?? null) === $q->answers->firstWhere('is_correct', true)?->id)->count(),
            'progressPercent' => $this->enrollments->findForUserAndCourse($user, $course)?->progress_percent ?? 0,
            'completedIds' => $this->progress->completedLessonIds($user, $course),
        ];
    }
}
