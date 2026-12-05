<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email xác nhận thanh toán đơn hàng.
 */
class OrderPaidMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "[EduVerse] Xác nhận thanh toán đơn hàng {$this->order->code}");
    }

    public function content(): Content
    {
        $this->order->loadMissing('user', 'items.course:id,slug');

        return new Content(markdown: 'mail.orders.paid', with: [
            'order' => $this->order,
            'user' => $this->order->user,
        ]);
    }
}
