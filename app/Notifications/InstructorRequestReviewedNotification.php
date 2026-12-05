<?php

namespace App\Notifications;

use App\Models\InstructorRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Báo người dùng kết quả đơn đăng ký giảng viên (email + chuông thông báo) */
class InstructorRequestReviewedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public InstructorRequest $application) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    private function approved(): bool
    {
        return $this->application->status === 'approved';
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)->greeting('Xin chào '.$notifiable->name.'!');

        if ($this->approved()) {
            return $mail->subject('Chào mừng bạn trở thành giảng viên!')
                ->line('Đơn đăng ký giảng viên của bạn đã được chấp nhận. Từ giờ bạn có thể tạo và bán khoá học trên '.setting('site_name', 'EduVerse').'.')
                ->action('Tạo khoá học đầu tiên', route('instructor.courses.create'));
        }

        return $mail->subject('Kết quả đơn đăng ký giảng viên')
            ->line('Rất tiếc, đơn đăng ký giảng viên của bạn chưa được chấp nhận.')
            ->line('**Lý do:** '.$this->application->note)
            ->action('Gửi lại đơn', route('become-instructor'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => $this->approved() ? 'instructor_approved' : 'instructor_rejected',
            'icon' => $this->approved() ? 'academic-cap' : 'exclamation-triangle',
            'title' => $this->approved() ? 'Bạn đã trở thành giảng viên 🎉' : 'Đơn đăng ký giảng viên chưa được chấp nhận',
            'message' => $this->approved() ? 'Bắt đầu tạo khoá học đầu tiên ngay hôm nay.' : 'Lý do: '.$this->application->note,
            'url' => $this->approved() ? route('instructor.courses.create') : route('become-instructor'),
        ];
    }
}
