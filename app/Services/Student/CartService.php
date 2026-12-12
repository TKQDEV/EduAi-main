<?php

namespace App\Services\Student;

use App\Models\Coupon;
use App\Models\Course;
use App\Models\User;
use App\Repositories\Contracts\CartRepositoryInterface;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\WishlistRepositoryInterface;
use App\Services\CheckoutService;
use App\Services\CouponService;
use App\Services\EnrollmentService;
use Illuminate\Validation\ValidationException;

/**
 * Giỏ hàng của học viên: xem, thêm/bớt khoá học, chuyển sang yêu thích, áp mã giảm giá.
 */
class CartService
{
    public function __construct(
        private readonly CheckoutService $checkout,
        private readonly CouponService $coupons,
        private readonly EnrollmentService $enrollments,
        private readonly CartRepositoryInterface $cart,
        private readonly WishlistRepositoryInterface $wishlist,
        private readonly CourseRepositoryInterface $courses,
    ) {}

    /**
     * Dữ liệu trang giỏ hàng (kèm cảnh báo khi mã giảm giá bị gỡ / khoá học bị loại khỏi giỏ).
     *
     * @return array<string, mixed>
     */
    public function page(User $user): array
    {
        $summary = $this->checkout->sessionSummary($user);

        if ($summary['removed'] > 0) {
            session()->now('info', __('cart.messages.unavailable_removed', ['count' => $summary['removed']]));
        }

        return $summary + ['wishlistIds' => wishlist_ids()];
    }

    /**
     * Thêm khoá học vào giỏ. Không thêm được thì "redirect" là trang khoá học (null = quay lại trang trước).
     *
     * @return array{ok: bool, message: string, redirect: ?string, count: int}
     */
    public function add(User $user, int $courseId): array
    {
        /** @var Course $course */
        $course = $this->courses->findOrFail($courseId);

        $reason = $this->enrollments->denyReason($user, $course)
            ?? ($course->is_free  ? __('enrollment.reasons.free_course') : null);

        if (! $reason) {
            $this->cart->add($user, $course->id);
        }

        return [
            'ok' => ! $reason,
            'message' => $reason ?? __('cart.messages.added', [
                'title' => $course->title,
            ]),
            'redirect' => $reason ? route('courses.show', $course) : null,
            'count' => $this->cart->countFor($user),
        ];
    }

    public function remove(User $user, Course $course): void
    {
        $this->cart->remove($user, $course->id);
    }

    /** Chuyển khoá học từ giỏ sang danh sách yêu thích ("Để dành mua sau") */
    public function moveToWishlist(User $user, Course $course): void
    {
        $this->cart->remove($user, $course->id);
        $this->wishlist->add($user, $course->id);
    }

    /**
     * Áp mã giảm giá cho giỏ hàng hiện tại và lưu vào session.
     *
     * @return array{coupon: Coupon, discount: int}
     *
     * @throws ValidationException mã không hợp lệ (trường "coupon")
     */
    public function applyCoupon(User $user, string $code): array
    {
        $summary = $this->checkout->summary($user);
        $coupon = $this->coupons->validate($code, $summary['subtotal']);

        $this->checkout->rememberCoupon($coupon->code);

        return ['coupon' => $coupon, 'discount' => $coupon->discountFor($summary['subtotal'])];
    }

    public function removeCoupon(): void
    {
        $this->checkout->forgetCoupon();
    }
}
