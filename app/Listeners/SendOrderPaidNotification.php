<?php

namespace App\Listeners;

use App\Events\OrderPaid;
use App\Notifications\OrderPaidNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

/**
 * Gửi email xác nhận + thông báo trong hệ thống cho học viên khi đơn hàng thanh toán thành công.
 * Chạy qua queue (driver database) để không làm chậm trang kết quả thanh toán.
 */
class SendOrderPaidNotification implements ShouldQueue
{
    public int $tries = 3;

    public function handle(OrderPaid $event): void
    {
        $order = $event->order->loadMissing('user', 'items');

        $order->user?->notify(new OrderPaidNotification($order));
    }
}
