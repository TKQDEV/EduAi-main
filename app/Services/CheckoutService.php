<?php

namespace App\Services;

use App\Events\OrderPaid;
use App\Models\Coupon;
use App\Models\Course;
use App\Models\Order;
use App\Models\User;
use App\Repositories\Contracts\CartRepositoryInterface;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Giỏ hàng -> đơn hàng -> xác nhận thanh toán.
 */
class CheckoutService
{
    /** Khoá session lưu mã giảm giá đang áp cho giỏ hàng */
    public const COUPON_SESSION_KEY = 'checkout.coupon';

    public function __construct(
        private readonly CouponService $coupons,
        private readonly EnrollmentService $enrollments,
        private readonly VNPayService $vnpay,
        private readonly CartRepositoryInterface $cart,
        private readonly EnrollmentRepositoryInterface $enrollmentRecords,
        private readonly OrderRepositoryInterface $orders,
    ) {}

    /**
     * Tính toán giỏ hàng của người dùng.
     * Tự loại khỏi giỏ các khoá không còn mua được (đã sở hữu, ngừng bán, khoá của chính mình).
     *
     * @return array{items: Collection<int, Course>, removed: int, original: int, subtotal: int,
     *               coupon: ?Coupon, couponError: ?string, discount: int, total: int}
     */
    public function summary(User $user, ?string $couponCode = null): array
    {
        $courses = $this->cart->coursesFor($user);

        $enrolledIds = $this->enrollmentRecords->enrolledCourseIds($user, $courses->pluck('id'));

        [$items, $invalid] = $courses->partition(fn(Course $c) => $c->isPublished()
            && $c->instructor_id !== $user->id
            && ! in_array($c->id, $enrolledIds));

        if ($invalid->isNotEmpty()) {
            $this->cart->removeMany($user, $invalid->pluck('id'));
        }

        $subtotal = (int) $items->sum('final_price');
        [$coupon, $couponError] = $this->coupons->tryValidate($couponCode, $subtotal);
        $discount = $coupon?->discountFor($subtotal) ?? 0;

        return [
            'items' => $items->values(),
            'removed' => $invalid->count(),
            'original' => (int) $items->sum('price'),
            'subtotal' => $subtotal,
            'coupon' => $coupon,
            'couponError' => $couponError,
            'discount' => $discount,
            'total' => $subtotal - $discount,
        ];
    }

    /* ---------------- Mã giảm giá lưu trong session ---------------- */

    public function sessionCouponCode(): ?string
    {
        return session(self::COUPON_SESSION_KEY);
    }

    public function rememberCoupon(string $code): void
    {
        session([self::COUPON_SESSION_KEY => $code]);
    }

    public function forgetCoupon(): void
    {
        session()->forget(self::COUPON_SESSION_KEY);
    }

    /**
     * Tính giỏ hàng với mã giảm giá đang lưu trong session.
     * Mã không còn hợp lệ thì tự gỡ và cảnh báo ngay trên trang hiện tại.
     *
     * @return array<string, mixed> như summary()
     */
    public function sessionSummary(User $user): array
    {
        $summary = $this->summary($user, $this->sessionCouponCode());

        if ($summary['couponError']) {
            $this->forgetCoupon();
            session()->now(
                'warning',
                __('cart.messages.coupon_removed_reason', [
                    'reason' => $summary['couponError'],
                ])
            );
        }

        return $summary;
    }

    /**
     * Tạo đơn hàng (chờ thanh toán) từ giỏ hàng. Đơn 0đ (mã giảm 100%) được xác nhận ngay.
     *
     * @throws ValidationException
     */
    public function createOrder(User $user, ?string $couponCode = null): Order
    {
        $summary = $this->summary($user, $couponCode);

        if ($summary['items']->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => __('cart.errors.empty'),
            ]);
        }

        if ($summary['couponError']) {
            throw ValidationException::withMessages(['coupon' => $summary['couponError']]);
        }

        $order = DB::transaction(fn() => $this->orders->createWithItems(
            [
                'user_id' => $user->id,
                'subtotal' => $summary['subtotal'],
                'discount' => $summary['discount'],
                'total' => $summary['total'],
                'coupon_id' => $summary['coupon']?->id,
                'coupon_code' => $summary['coupon']?->code,
                'payment_method' => $summary['total'] > 0 ? 'vnpay' : 'free',
                'status' => Order::STATUS_PENDING,
            ],
            // Lưu tên và giá tại thời điểm mua để lịch sử đơn không đổi khi khoá học sửa giá
            $summary['items']->map(fn(Course $course) => [
                'course_id' => $course->id,
                'instructor_id' => $course->instructor_id,
                'course_title' => $course->title,
                'price' => $course->final_price,
            ])->all()
        ));

        if ($order->total === 0) {
            $this->markPaid($order);
        }

        return $this->orders->reload($order);
    }

    /**
     * Đặt hàng từ giỏ (dùng mã giảm giá trong session) và trả về URL chuyển tiếp:
     * trang kết quả nếu đơn 0đ đã được xác nhận, ngược lại là cổng VNPay.
     *
     * @throws ValidationException
     */
    public function placeOrder(User $user, string $ipAddress): string
    {
        $order = $this->createOrder($user, $this->sessionCouponCode());

        $this->forgetCoupon();

        if ($order->isPaid()) {
            return route('checkout.result', $order);
        }

        return $this->vnpay->createPaymentUrl($order, $ipAddress);
    }

    /** Thanh toán lại đơn: cấp mã giao dịch mới (VNPay yêu cầu vnp_TxnRef mới mỗi lần) và trả về URL cổng VNPay */
    public function retryPayment(Order $order, string $ipAddress): string
    {
        $this->orders->renewCode($order);

        return $this->vnpay->createPaymentUrl($order, $ipAddress);
    }

    /**
     * Xác nhận đơn đã thanh toán: cập nhật đơn, trừ lượt mã giảm giá, ghi danh các khoá học.
     * Chạy trong transaction và khoá dòng đơn hàng -> gọi nhiều lần (Return URL + IPN) vẫn chỉ xử lý 1 lần.
     *
     * @return bool true nếu lần gọi này đã chuyển đơn sang "đã thanh toán"
     */
    public function markPaid(Order $order, array $paymentData = []): bool
    {
        return DB::transaction(function () use ($order, $paymentData) {
            $order = $this->orders->findForUpdate($order->id);

            if ($order->isPaid()) {
                return false;
            }

            $this->orders->update($order, [
                'status' => Order::STATUS_PAID,
                'paid_at' => now(),
                'transaction_no' => $paymentData['vnp_TransactionNo'] ?? null,
                'bank_code' => $paymentData['vnp_BankCode'] ?? null,
                'payment_data' => $paymentData ?: null,
            ]);

            if ($order->coupon_id) {
                $this->coupons->recordUsage($order->coupon_id);
            }

            $this->orders->loadUserAndItems($order);

            foreach ($this->orders->purchasedCourses($order, withTrashed: true) as $course) {
                $this->enrollments->enroll($order->user, $course, $order);
            }

            // Sự kiện chỉ phát sau khi transaction commit (OrderPaid implements ShouldDispatchAfterCommit)
            OrderPaid::dispatch($order);

            return true;
        });
    }

    /** Đánh dấu thanh toán thất bại/huỷ (chỉ với đơn còn chờ thanh toán) */
    public function markFailed(Order $order, array $paymentData = []): void
    {
        $this->orders->markFailedIfPending($order, $paymentData);
    }

    /** Lý do một đơn chờ thanh toán không thể thanh toán lại được nữa (khoá học đã sở hữu / ngừng bán) */
    public function retryBlocker(Order $order): ?string
    {
        $this->orders->loadUserAndItems($order);
        $courses = $this->orders->purchasedCourses($order)->keyBy('id');

        foreach ($order->items as $item) {
            $course = $courses->get($item->course_id);
            $reason = $course ? $this->enrollments->denyReason($order->user, $course) : 'Khoá học không còn tồn tại.';

            if ($reason) {
                return "{$item->course_title}: {$reason}";
            }
        }

        return null;
    }
}
