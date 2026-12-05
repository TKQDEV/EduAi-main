<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Repositories\Contracts\LessonProgressRepositoryInterface;

/**
 * Tiến độ học: progress_percent = số bài hoàn thành / tổng số bài × 100 (làm tròn xuống,
 * nên chỉ đạt 100% khi hoàn thành mọi bài). Cập nhật mỗi khi đánh dấu hoàn thành.
 */
class ProgressService
{
    public function __construct(
        private readonly CertificateService $certificates,
        private readonly LessonProgressRepositoryInterface $progress,
        private readonly EnrollmentRepositoryInterface $enrollments,
        private readonly CourseRepositoryInterface $courses,
    ) {}

    /**
     * Đánh dấu / bỏ đánh dấu hoàn thành một bài, tính lại tiến độ khoá học.
     *
     * @return array{progress: int, completed: bool, certificate: ?Certificate}
     */
    public function setCompleted(User $user, Lesson $lesson, bool $completed = true): array
    {
        $progress = $this->progress->firstOrNewFor($user, $lesson);
        $progress->is_completed = $completed;
        $progress->completed_at = $completed ? ($progress->completed_at ?? now()) : null;
        $this->progress->save($progress);

        $course = $lesson->section->course;
        $percent = $this->recalculate($user, $course);

        // Hoàn thành 100% + đạt mọi quiz -> tự cấp chứng chỉ
        $certificate = $percent >= 100 ? $this->certificates->issueIfEligible($user, $course) : null;

        return ['progress' => $percent, 'completed' => $completed, 'certificate' => $certificate];
    }

    /** Lưu vị trí đang xem video (giây), gửi định kỳ từ trình phát */
    public function savePosition(User $user, Lesson $lesson, int $seconds): void
    {
        $seconds = max(0, $lesson->duration > 0 ? min($seconds, $lesson->duration) : $seconds);

        $this->progress->savePosition($user, $lesson, $seconds);
    }

    /** Tính lại % hoàn thành và cập nhật bảng enrollments */
    public function recalculate(User $user, Course $course): int
    {
        $lessonIds = $this->courses->lessonIds($course);
        $total = count($lessonIds);

        $done = $total ? $this->progress->countCompleted($user, $lessonIds) : 0;

        $percent = $total ? intdiv($done * 100, $total) : 0;

        $enrollment = $this->enrollments->findForUserAndCourse($user, $course);

        if ($enrollment) {
            $this->enrollments->update($enrollment, [
                'progress_percent' => $percent,
                'completed_at' => $percent >= 100 ? ($enrollment->completed_at ?? now()) : null,
            ]);
        }

        return $percent;
    }

    /**
     * ID các bài đã hoàn thành của học viên trong khoá.
     *
     * @return array<int, int>
     */
    public function completedLessonIds(User $user, Course $course): array
    {
        return $this->progress->completedLessonIdsInCourse($user, $course);
    }
}
