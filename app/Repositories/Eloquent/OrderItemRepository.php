<?php

namespace App\Repositories\Eloquent;

use App\Models\OrderItem;
use App\Repositories\Contracts\OrderItemRepositoryInterface;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;

class OrderItemRepository extends BaseRepository implements OrderItemRepositoryInterface
{
    protected function model(): string
    {
        return OrderItem::class;
    }

    /* ---------------- Giảng viên: doanh thu ---------------- */

    public function paidSalesForInstructor(int $instructorId, ?CarbonInterface $from = null, ?CarbonInterface $to = null): Collection
    {
        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('users', 'users.id', '=', 'orders.user_id')
            ->where('orders.status', 'paid')
            ->where('order_items.instructor_id', $instructorId)
            ->when($from, fn ($q) => $q->where('orders.paid_at', '>=', $from))
            ->when($to, fn ($q) => $q->where('orders.paid_at', '<', $to))
            ->orderByDesc('orders.paid_at')
            ->get([
                'order_items.course_id', 'order_items.course_title', 'order_items.price',
                'orders.subtotal', 'orders.total', 'orders.paid_at', 'orders.code as order_code', 'users.name as buyer',
            ]);
    }
}
