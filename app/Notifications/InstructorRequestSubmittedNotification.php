<?php

namespace App\Notifications;

use App\Models\InstructorRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

/** Báo admin có đơn đăng ký giảng viên mới */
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
            'type' => 'instructor_request',
            'icon' => 'academic-cap',
            'title' => $this->application->user->name.' muốn trở thành giảng viên',
            'message' => 'Lĩnh vực: '.$this->application->expertise,
            'url' => route('admin.instructor-requests.index'),
        ];
    }
}
