<?php

namespace App\Notifications;

use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Báo giảng viên kết quả duyệt khoá học (email + chuông thông báo) */
class CourseReviewedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Course $course, public bool $approved, public bool $unpublished = false) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    private function title(): string
    {
        return match (true) {
            $this->approved => 'Khoá học “'.$this->course->title.'” đã được duyệt 🎉',
            $this->unpublished => 'Khoá học “'.$this->course->title.'” đã bị gỡ khỏi hệ thống',
            default => 'Khoá học “'.$this->course->title.'” chưa được duyệt',
        };
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject($this->approved ? 'Khoá học của bạn đã được duyệt' : 'Kết quả duyệt khoá học')
            ->greeting('Xin chào '.$notifiable->name.'!');

        if ($this->approved) {
            return $mail->line('Khoá học **'.$this->course->title.'** đã được duyệt và đang hiển thị với học viên trên '.setting('site_name', 'EduVerse').'.')
                ->action('Xem trang khoá học', route('courses.show', $this->course))
                ->line('Chúc khoá học của bạn đắt khách!');
        }

        return $mail->line($this->unpublished
                ? 'Khoá học **'.$this->course->title.'** đã bị tạm gỡ khỏi trang bán. Học viên đã mua vẫn tiếp tục học bình thường.'
                : 'Khoá học **'.$this->course->title.'** chưa đáp ứng yêu cầu để xuất bản.')
            ->line('**Lý do:** '.$this->course->reject_reason)
            ->action('Chỉnh sửa khoá học', route('instructor.courses.edit', [$this->course, 4]))
            ->line('Sau khi chỉnh sửa, bạn có thể gửi duyệt lại.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => $this->approved ? 'course_approved' : 'course_rejected',
            'icon' => $this->approved ? 'check-circle' : 'exclamation-triangle',
            'title' => $this->title(),
            'message' => $this->approved ? 'Khoá học đã được xuất bản.' : 'Lý do: '.$this->course->reject_reason,
            'url' => $this->approved ? route('courses.show', $this->course) : route('instructor.courses.edit', [$this->course, 4]),
        ];
    }
}
