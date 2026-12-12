<?php

namespace App\Services;

use App\Models\Coupon;
use App\Repositories\Contracts\CouponRepositoryInterface;
use Illuminate\Validation\ValidationException;

/**
 * Kiểm tra mã giảm giá: tồn tại, đang kích hoạt, trong thời hạn, còn lượt, đủ giá trị đơn tối thiểu.
 */
class CouponService
{
    public function __construct(private readonly CouponRepositoryInterface $coupons) {}

    /**
     * Trả về coupon hợp lệ cho đơn có tổng $subtotal, nếu không hợp lệ ném lỗi validation (trường "coupon").
     *
     * @throws ValidationException
     */
    public function validate(string $code, int $subtotal): Coupon
    {
        $coupon = $this->coupons->findByCode(mb_strtoupper(trim($code)));

        $error = match (true) {
            ! $coupon =>
            __('coupon.errors.not_found'),

            ! $coupon->is_active =>
            __('coupon.errors.inactive'),

            $coupon->starts_at && $coupon->starts_at->isFuture() =>
            __('coupon.errors.not_started', [
                'date' => app()->getLocale() === 'vi'
                    ? $coupon->starts_at->format('d/m/Y')
                    : $coupon->starts_at->locale('en')->translatedFormat('M j, Y'),
            ]),

            $coupon->expires_at && $coupon->expires_at->isPast() =>
            __('coupon.errors.expired'),

            ! is_null($coupon->max_uses) && $coupon->used_count >= $coupon->max_uses =>
            __('coupon.errors.exhausted'),

            $subtotal <= 0 =>
            __('coupon.errors.empty_cart'),

            $subtotal < $coupon->min_order =>
            __('coupon.errors.minimum_order', [
                'amount' => vnd($coupon->min_order),
            ]),

            default => null,
        };

        if ($error) {
            throw ValidationException::withMessages(['coupon' => $error]);
        }

        return $coupon;
    }

    /** Như validate() nhưng trả null thay vì ném lỗi (dùng khi tính lại giỏ hàng) */
    public function tryValidate(?string $code, int $subtotal): array
    {
        if (blank($code)) {
            return [null, null];
        }

        try {
            return [$this->validate($code, $subtotal), null];
        } catch (ValidationException $e) {
            return [
                null,
                $e->errors()['coupon'][0] ?? __('coupon.errors.invalid'),
            ];
        }
    }

    /** Tăng số lượt đã dùng của mã giảm giá (khi đơn được thanh toán) */
    public function recordUsage(int $couponId): void
    {
        $this->coupons->incrementUsage($couponId);
    }
}
