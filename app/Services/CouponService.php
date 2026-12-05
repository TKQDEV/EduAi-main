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
            ! $coupon => 'Mã giảm giá không tồn tại.',
            ! $coupon->is_active => 'Mã giảm giá đã ngừng áp dụng.',
            $coupon->starts_at && $coupon->starts_at->isFuture() => 'Mã giảm giá chưa đến thời gian áp dụng (từ '.$coupon->starts_at->format('d/m/Y').').',
            $coupon->expires_at && $coupon->expires_at->isPast() => 'Mã giảm giá đã hết hạn.',
            ! is_null($coupon->max_uses) && $coupon->used_count >= $coupon->max_uses => 'Mã giảm giá đã hết lượt sử dụng.',
            $subtotal <= 0 => 'Giỏ hàng trống, chưa thể áp mã.',
            $subtotal < $coupon->min_order => 'Mã này áp dụng cho đơn từ '.vnd($coupon->min_order).'.',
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
            return [null, $e->errors()['coupon'][0] ?? 'Mã giảm giá không hợp lệ.'];
        }
    }

    /** Tăng số lượt đã dùng của mã giảm giá (khi đơn được thanh toán) */
    public function recordUsage(int $couponId): void
    {
        $this->coupons->incrementUsage($couponId);
    }
}
