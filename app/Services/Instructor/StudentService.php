<?php

namespace App\Services\Instructor;

use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;

/** Học viên trong các khoá của giảng viên, kèm tiến độ học */
class StudentService
{
    public function __construct(
        private readonly CourseRepositoryInterface $courses,
        private readonly EnrollmentRepositoryInterface $enrollments,
    ) {}

    /**
     * Dữ liệu trang học viên.
     *
     * @param  array{course: int, progress: string, q: string}  $filters
     * @return array<string, mixed>
     */
    public function index(int $instructorId, array $filters): array
    {
        $courses = $this->courses->titlesByInstructor($instructorId);
        $courseId = $filters['course'];
        $allIds = $courses->keys()->all();

        return [
            'enrollments' => $this->enrollments->paginateForCourses(
                $courseId && $courses->has($courseId) ? [$courseId] : $allIds,
                $filters['q'] ?: null,
                $filters['progress'],
                15,
            ),
            'courses' => $courses,
            'courseId' => $courseId,
            'progress' => $filters['progress'],
            'stats' => $this->enrollments->progressStatsForCourses($allIds),
        ];
    }
}
