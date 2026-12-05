<?php

namespace App\Services\Admin;

use App\Models\Category;
use App\Models\Course;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Services\CourseManagementService;
use App\Services\ModerationService;

/**
 * Quản lý & duyệt khoá học ở trang quản trị.
 */
class CourseService
{
    public function __construct(
        private readonly CourseRepositoryInterface $courses,
        private readonly CategoryRepositoryInterface $categories,
        private readonly ModerationService $moderation,
        private readonly CourseManagementService $manager,
    ) {}

    /**
     * Dữ liệu trang danh sách khoá học (khoá chờ duyệt lâu nhất lên đầu).
     *
     * @param  array{q: string, status: string, category: int, featured: bool}  $filters
     * @return array<string, mixed>
     */
    public function index(array $filters): array
    {
        $statuses = config('eduverse.course_statuses');
        $categoryId = $filters['category'];

        $courses = $this->courses->paginateForAdmin([
            'q' => $filters['q'] ?: null,
            'status' => array_key_exists($filters['status'], $statuses) ? $filters['status'] : null,
            'category_ids' => $categoryId ? $this->categoryIds($categoryId) : null,
            'featured' => $filters['featured'],
        ]);

        return [
            'courses' => $courses,
            'status' => $filters['status'],
            'counts' => $this->courses->countByStatus(),
            'categories' => $this->categories->rootNames(),
            'categoryId' => $categoryId,
        ];
    }

    /**
     * Lọc theo danh mục cha thì gồm cả danh mục con.
     *
     * @return array<int, int>
     */
    private function categoryIds(int $categoryId): array
    {
        /** @var Category|null $category */
        $category = $this->categories->find($categoryId);

        return $category ? $this->categories->descendantIds($category) : [$categoryId];
    }

    /** Chi tiết để duyệt: thông tin, giáo trình, checklist, doanh thu. @return array<string, mixed> */
    public function detail(Course $course): array
    {
        return [
            'course' => $this->courses->loadForAdminReview($course),
            'checklist' => $this->manager->checklist($course),
            'revenue' => $this->courses->paidRevenue($course),
        ];
    }

    public function approve(Course $course): void
    {
        $this->moderation->approveCourse($course);
    }

    /** Khoá đang bán thì gỡ xuống, khoá chờ duyệt thì từ chối */
    public function reject(Course $course, string $reason): void
    {
        $course->status === Course::STATUS_PUBLISHED
            ? $this->moderation->unpublishCourse($course, $reason)
            : $this->moderation->rejectCourse($course, $reason);
    }

    /** Bật / tắt nổi bật. Chỉ khoá đã xuất bản (giữ mã lỗi 422 như trước). */
    public function toggleFeatured(Course $course): Course
    {
        abort_unless($course->isPublished(), 422, 'Chỉ khoá đã xuất bản mới được đặt nổi bật.');

        /** @var Course */
        return $this->courses->forceSave($course, ['is_featured' => ! $course->is_featured]);
    }
}
