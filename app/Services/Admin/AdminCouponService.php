<?php

namespace App\Services\Admin;

use App\Models\Coupon;
use App\Repositories\Contracts\CouponRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Quản lý mã giảm giá ở trang quản trị.
 * (Đặt tên AdminCouponService để không nhầm với App\Services\CouponService - áp mã khi thanh toán.)
 */
class AdminCouponService
{
    public function __construct(private readonly CouponRepositoryInterface $coupons) {}

    /** @param  array{q: string, state: string}  $filters */
    public function paginate(array $filters): LengthAwarePaginator
    {
        return $this->coupons->paginateForAdmin($filters['q'], $filters['state']);
    }

    /** Mã mới cho form tạo (giá trị mặc định) */
    public function blank(): Coupon
    {
        return new Coupon(['type' => 'percent', 'is_active' => true, 'min_order' => 0]);
    }

    /** @param  array<string, mixed>  $data */
    public function create(array $data): Coupon
    {
        /** @var Coupon */
        return $this->coupons->create($data);
    }

    /** @param  array<string, mixed>  $data */
    public function update(Coupon $coupon, array $data): Coupon
    {
        /** @var Coupon */
        return $this->coupons->update($coupon, $data);
    }

    public function toggle(Coupon $coupon): Coupon
    {
        /** @var Coupon */
        return $this->coupons->update($coupon, ['is_active' => ! $coupon->is_active]);
    }

    /**
     * Xoá mã. Mã đã dùng trong đơn chỉ được tắt để giữ lịch sử đối soát.
     *
     * @return bool true nếu đã xoá, false nếu chỉ tắt
     */
    public function delete(Coupon $coupon): bool
    {
        if ($this->coupons->hasOrders($coupon)) {
            $this->coupons->update($coupon, ['is_active' => false]);

            return false;
        }

        $this->coupons->delete($coupon);

        return true;
    }
}
