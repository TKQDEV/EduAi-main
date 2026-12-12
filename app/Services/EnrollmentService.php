<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\User;
use App\Repositories\Contracts\CartRepositoryInterface;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Repositories\Contracts\WishlistRepositoryInterface;

/**
 * Cấp quyền học khoá học cho học viên.
 */
class EnrollmentService
{
    public function __construct(
        private readonly EnrollmentRepositoryInterface $enrollments,
        private readonly CartRepositoryInterface $cart,
        private readonly WishlistRepositoryInterface $wishlist,
    ) {}

    /** Ghi danh (không tạo trùng nhờ unique user_id + course_id), dọn khoá học khỏi giỏ và danh sách yêu thích */
    public function enroll(User $user, Course $course, ?Order $order = null): Enrollment
    {
        $enrollment = $this->enrollments->firstOrCreateFor($user, $course, $order);

        $this->cart->remove($user, $course->id);
        $this->wishlist->remove($user, $course->id);

        return $enrollment;
    }

    /** Lý do không thể mua/đăng ký khoá học, null nếu được phép */
    public function denyReason(User $user, Course $course): ?string
    {
        return match (true) {
            ! $course->isPublished() =>
            __('enrollment.reasons.unavailable'),

            $course->instructor_id === $user->id =>
            __('enrollment.reasons.own_course'),

            $this->enrollments->isEnrolled($user, $course->id) =>
            __('enrollment.reasons.already_owned'),

            default => null,
        };
    }

    /**
     * Đăng ký học ngay khoá học miễn phí (không qua giỏ hàng / thanh toán).
     *
     * @return string|null lý do không đăng ký được (null = đã đăng ký thành công)
     */
    public function enrollFree(User $user, Course $course): ?string
    {
        if ($reason = $this->denyReason($user, $course)) {
            return $reason;
        }

        if (! $course->is_free) {
            return __('enrollment.reasons.paid_requires_cart');
        }

        $this->enroll($user, $course);

        return null;
    }
}
