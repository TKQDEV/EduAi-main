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
        return (new OrderPaidMail($this->order))
            ->to($notifiable->email, $notifiable->name);
    }

    public function toArray(object $notifiable): array
    {
        $count = $this->order->items->count();

        return [
            'type' => 'order_paid',
            'icon' => 'receipt',
            'title' => __('notifications.events.order_paid.title'),
            'message' => __('notifications.events.order_paid.message', [
                'code' => $this->order->code,
                'count' => $count,
                'amount' => vnd($this->order->total),
            ]),
            'url' => route('orders.show', $this->order),
        ];
    }
}