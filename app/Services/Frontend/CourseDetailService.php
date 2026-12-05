<?php

namespace App\Services\Frontend;

use App\Models\Course;
use App\Models\User;
use App\Repositories\Contracts\CartRepositoryInterface;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\ReviewRepositoryInterface;

/**
 * Dữ liệu trang chi tiết khoá học công khai.
 */
class CourseDetailService
{
    public function __construct(
        private readonly CourseRepositoryInterface $courses,
        private readonly ReviewRepositoryInterface $reviews,
        private readonly CartRepositoryInterface $carts,
    ) {}

    /**
     * Toàn bộ biến truyền cho view frontend.courses.show.
     *
     * @return array<string, mixed>
     */
    public function pageData(Course $course, ?User $user): array
    {
        $this->courses->loadDetail($course);

        return [
            'course' => $course,
            'reviews' => $this->reviews->latestVisibleForCourse($course, 10),
            'distribution' => $course->ratingDistribution(),
            'related' => $this->courses->relatedPublished($course, 4),
            'isEnrolled' => $user?->hasEnrolled($course) ?? false,
            'inCart' => $user ? $this->carts->userHasCourse($user, $course) : false,
            'inWishlist' => in_array($course->id, wishlist_ids(), true),
            'previewLessons' => $course->sections->flatMap->lessons
                ->where('is_preview', true)->where('type', 'video')->values(),
            'canRate' => $user?->can('rate', $course) ?? false,
            'myReview' => $user ? $this->reviews->findForUserAndCourse($user, $course) : null,
        ];
    }
}
