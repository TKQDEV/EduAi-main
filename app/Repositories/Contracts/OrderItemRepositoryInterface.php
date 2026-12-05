<?php

namespace App\Repositories\Contracts;

use App\Models\OrderItem;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * Truy vấn dữ liệu OrderItem.
 */
interface OrderItemRepositoryInterface extends BaseRepositoryInterface
{
    /* ---------------- Giảng viên: doanh thu ---------------- */

    /**
     * Dòng bán đã thanh toán của giảng viên trong khoảng [$from, $to), mới nhất trước. Mỗi dòng có:
     * course_id, course_title, price, subtotal, total, paid_at, order_code, buyer.
     *
     * @return Collection<int, OrderItem>
     */
    public function paidSalesForInstructor(int $instructorId, ?CarbonInterface $from = null, ?CarbonInterface $to = null): Collection;
}
