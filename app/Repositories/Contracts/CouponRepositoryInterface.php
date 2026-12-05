<?php

namespace App\Repositories\Contracts;

use App\Models\Coupon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Truy vấn dữ liệu Coupon.
 */
interface CouponRepositoryInterface extends BaseRepositoryInterface
{
    /** Tìm mã giảm giá theo mã (đã chuẩn hoá chữ hoa) */
    public function findByCode(string $code): ?Coupon;

    /** Tăng số lượt đã dùng của mã giảm giá */
    public function incrementUsage(int $couponId): void;

    /**
     * Danh sách mã cho trang quản trị, kèm số đơn đã thanh toán (paid_orders_count) và tổng tiền đã giảm (discount_given).
     *
     * @param  string  $state  usable | expired | inactive | '' (tất cả)
     * @return LengthAwarePaginator<int, Coupon>
     */
    public function paginateForAdmin(string $keyword, string $state, int $perPage = 15): LengthAwarePaginator;

    /** Mã đã được dùng trong đơn hàng nào chưa */
    public function hasOrders(Coupon $coupon): bool;
}
