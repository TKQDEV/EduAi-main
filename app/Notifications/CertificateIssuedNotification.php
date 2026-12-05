<?php

namespace App\Notifications;

use App\Models\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Báo học viên đã nhận chứng chỉ (email qua queue + thông báo trong hệ thống).
 */
class CertificateIssuedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Certificate $certificate) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $course = $this->certificate->course;

        return (new MailMessage)
            ->subject('[EduVerse] Chúc mừng! Bạn đã nhận chứng chỉ "'.$course->title.'"')
            ->greeting('Chúc mừng '.$notifiable->name.'!')
            ->line('Bạn đã hoàn thành xuất sắc khoá học **'.$course->title.'** và được cấp chứng chỉ hoàn thành.')
            ->line('Mã xác minh: '.$this->certificate->code)
            ->action('Xem chứng chỉ', route('certificates.show', $this->certificate))
            ->line('Bạn có thể chia sẻ đường dẫn xác minh công khai để nhà tuyển dụng kiểm tra: '.$this->certificate->verifyUrl());
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'certificate_issued',
            'icon' => 'trophy',
            'title' => 'Bạn đã nhận chứng chỉ',
            'message' => 'Chúc mừng bạn đã hoàn thành khoá học "'.$this->certificate->course->title.'".',
            'url' => route('certificates.show', $this->certificate),
        ];
    }
}
