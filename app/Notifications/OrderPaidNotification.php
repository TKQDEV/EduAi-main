<?php

namespace App\Notifications;

use App\Mail\OrderPaidMail;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderPaidNotification extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): OrderPaidMail
    {
        return (new OrderPaidMail($this->order))->to($notifiable->email, $notifiable->name);
    }

    /** Dữ liệu lưu vào bảng notifications (hiển thị ở chuông thông báo) */
    public function toArray(object $notifiable): array
    {
        $count = $this->order->items->count();

        return [
            'type' => 'order_paid',
            'icon' => 'receipt',
            'title' => 'Thanh toán thành công',
            'message' => "Đơn hàng {$this->order->code} ({$count} khoá học, ".vnd($this->order->total).') đã được xác nhận. Chúc bạn học tốt!',
            'url' => route('orders.show', $this->order),
        ];
    }
}
