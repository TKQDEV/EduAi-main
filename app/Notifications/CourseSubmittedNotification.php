<?php

namespace App\Notifications;

use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/**
 * Báo admin có khoá học mới chờ duyệt.
 */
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
            'title' => 'Khoá học mới chờ duyệt',
            'message' => '"'.$this->course->title.'" của '.$this->course->instructor->name,
            'url' => route('admin.courses.show', $this->course),
        ];
    }
}
