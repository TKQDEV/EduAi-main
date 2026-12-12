<?php

namespace App\Notifications;

use App\Models\InstructorRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class InstructorRequestSubmittedNotification extends Notification
{
    use Queueable;

    public function __construct(public InstructorRequest $application) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            // Preserve the existing type consumed by any older notification UI.
            'type' => 'instructor_request',
            'icon' => 'academic-cap',
            'title' => __('notifications.events.instructor_request_submitted.title', [
                'name' => $this->application->user->name,
            ]),
            'message' => __('notifications.events.instructor_request_submitted.message', [
                'expertise' => $this->application->expertise,
            ]),
            'url' => route('admin.instructor-requests.index'),
        ];
    }
}