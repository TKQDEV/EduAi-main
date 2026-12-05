<?php

namespace App\Services\Instructor;

use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\ReviewRepositoryInterface;

/** Đánh giá học viên dành cho các khoá của giảng viên */
class ReviewService
{
    public function __construct(
        private readonly CourseRepositoryInterface $courses,
        private readonly ReviewRepositoryInterface $reviews,
    ) {}

    /**
     * Dữ liệu trang đánh giá: danh sách (lọc theo khoá / số sao), phân bố số sao, điểm trung bình.
     *
     * @param  array{course: int, rating: int}  $filters
     * @return array<string, mixed>
     */
    public function index(int $instructorId, array $filters): array
    {
        $courses = $this->courses->titlesByInstructor($instructorId);
        $courseId = $filters['course'];
        $rating = $filters['rating'];
        $courseIds = $courseId && $courses->has($courseId) ? [$courseId] : $courses->keys()->all();

        $distribution = $this->reviews->visibleRatingDistribution($courseIds);
        $total = $distribution->sum();

        return [
            'reviews' => $this->reviews->paginateVisibleForCourses($courseIds, $rating >= 1 && $rating <= 5 ? $rating : null, 10),
            'courses' => $courses,
            'courseId' => $courseId,
            'rating' => $rating,
            'distribution' => $distribution,
            'total' => $total,
            'average' => $total ? round($this->reviews->visibleAverageRating($courseIds), 1) : 0,
        ];
    }
}
