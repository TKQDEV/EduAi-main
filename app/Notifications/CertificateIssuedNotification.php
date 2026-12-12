<?php

namespace App\Notifications;

use App\Models\Certificate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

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
            ->subject(__('notifications.mail.certificate.subject', ['course' => $course->title]))
            ->greeting(__('notifications.mail.greeting', ['name' => $notifiable->name]))
            ->line(__('notifications.mail.certificate.body', ['course' => $course->title]))
            ->line(__('notifications.mail.certificate.code', ['code' => $this->certificate->code]))
            ->action(__('notifications.mail.certificate.action'), route('certificates.show', $this->certificate))
            ->line(__('notifications.mail.certificate.verify', ['url' => $this->certificate->verifyUrl()]));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'certificate_issued',
            'icon' => 'trophy',
            'title' => __('notifications.events.certificate_issued.title'),
            'message' => __('notifications.events.certificate_issued.message', [
                'course' => $this->certificate->course->title,
            ]),
            'url' => route('certificates.show', $this->certificate),
        ];
    }
}