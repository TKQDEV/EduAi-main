<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /** Chủ đơn hàng hoặc quản trị viên mới xem được đơn / hoá đơn */
    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id || $user->isAdmin();
    }

    /** Chỉ chủ đơn được thanh toán lại đơn đang chờ thanh toán / thất bại */
    public function pay(User $user, Order $order): bool
    {
        return $user->id === $order->user_id && ! $order->isPaid() && $order->total > 0;
    }
}
