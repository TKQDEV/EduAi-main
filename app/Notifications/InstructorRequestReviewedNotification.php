<?php

namespace App\Notifications;

use App\Models\InstructorRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InstructorRequestReviewedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public InstructorRequest $application) {}

    private function approved(): bool
    {
        return $this->application->status === 'approved';
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->greeting(__('notifications.mail.greeting', ['name' => $notifiable->name]));

        if ($this->approved()) {
            return $mail
                ->subject(__('notifications.mail.instructor_request.approved_subject'))
                ->line(__('notifications.mail.instructor_request.approved_body', [
                    'site' => setting('site_name', 'EduVerse'),
                ]))
                ->action(
                    __('notifications.mail.instructor_request.approved_action'),
                    route('instructor.courses.create')
                );
        }

        return $mail
            ->subject(__('notifications.mail.instructor_request.rejected_subject'))
            ->line(__('notifications.mail.instructor_request.rejected_body'))
            ->line(__('notifications.mail.instructor_request.reason', [
                'reason' => $this->application->note ?: __('notifications.fallback_title'),
            ]))
            ->action(
                __('notifications.mail.instructor_request.reapply_action'),
                route('become-instructor')
            );
    }

    public function toArray(object $notifiable): array
    {
        $key = $this->approved() ? 'instructor_approved' : 'instructor_rejected';

        return [
            'type' => $key,
            'icon' => $this->approved() ? 'academic-cap' : 'exclamation-triangle',
            'title' => __('notifications.events.'.$key.'.title'),
            'message' => __('notifications.events.'.$key.'.message', [
                'reason' => $this->application->note ?: __('notifications.fallback_title'),
            ]),
            'url' => $this->approved()
                ? route('instructor.courses.create')
                : route('become-instructor'),
        ];
    }
}