<?php

namespace App\Notifications;

use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CourseSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(public Course $course) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'course_submitted',
            'icon' => 'rectangle-stack',
            'title' => __('notifications.events.course_submitted.title'),
            'message' => __('notifications.events.course_submitted.message', [
                'course' => $this->course->title,
                'instructor' => $this->course->instructor->name,
            ]),
            'url' => route('admin.courses.show', $this->course),
        ];
    }
}