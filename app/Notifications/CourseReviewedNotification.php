<?php

namespace App\Notifications;

use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseReviewedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Course $course,
        public bool $approved,
        public bool $unpublished = false
    ) {}

    private function eventKey(): string
    {
        return match (true) {
            $this->approved => 'course_approved',
            $this->unpublished => 'course_unpublished',
            default => 'course_rejected',
        };
    }

    private function replacements(): array
    {
        return [
            'course' => $this->course->title,
            'reason' => $this->course->reject_reason ?: __('notifications.fallback_title'),
        ];
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->approved
                ? __('notifications.mail.course_review.approved_subject')
                : __('notifications.mail.course_review.result_subject'))
            ->greeting(__('notifications.mail.greeting', ['name' => $notifiable->name]));

        if ($this->approved) {
            return $mail
                ->line(__('notifications.mail.course_review.approved_body', [
                    'course' => $this->course->title,
                    'site' => setting('site_name', 'EduVerse'),
                ]))
                ->action(__('notifications.mail.course_review.approved_action'), route('courses.show', $this->course))
                ->line(__('notifications.mail.course_review.approved_footer'));
        }

        $bodyKey = $this->unpublished
            ? 'unpublished_body'
            : 'rejected_body';

        return $mail
            ->line(__('notifications.mail.course_review.'.$bodyKey, ['course' => $this->course->title]))
            ->line(__('notifications.mail.course_review.reason', [
                'reason' => $this->course->reject_reason ?: __('notifications.fallback_title'),
            ]))
            ->action(
                __('notifications.mail.course_review.edit_action'),
                route('instructor.courses.edit', [$this->course, 4])
            )
            ->line(__('notifications.mail.course_review.resubmit'));
    }

    public function toArray(object $notifiable): array
    {
        $key = $this->eventKey();

        return [
            'type' => $this->approved ? 'course_approved' : 'course_rejected',
            'icon' => $this->approved ? 'check-circle' : 'exclamation-triangle',
            'title' => __('notifications.events.'.$key.'.title', $this->replacements()),
            'message' => __('notifications.events.'.$key.'.message', $this->replacements()),
            'url' => $this->approved
                ? route('courses.show', $this->course)
                : route('instructor.courses.edit', [$this->course, 4]),
        ];
    }
}