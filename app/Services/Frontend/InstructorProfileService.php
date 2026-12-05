<?php

namespace App\Services\Frontend;

use App\Models\User;
use App\Repositories\Contracts\CourseRepositoryInterface;

/**
 * Hồ sơ công khai của giảng viên: danh sách khoá đã xuất bản + thống kê.
 */
class InstructorProfileService
{
    private const PER_PAGE = 8;

    public function __construct(private readonly CourseRepositoryInterface $courses) {}

    /**
     * Biến truyền cho view frontend.instructors.show. Người dùng không phải giảng viên -> 404.
     *
     * @return array<string, mixed>
     */
    public function pageData(User $instructor): array
    {
        abort_unless($instructor->isInstructor(), 404);

        return [
            'instructor' => $instructor,
            'courses' => $this->courses->paginatePublishedByInstructor($instructor, self::PER_PAGE),
            'stats' => $this->courses->publishedStatsForInstructor($instructor),
        ];
    }
}
