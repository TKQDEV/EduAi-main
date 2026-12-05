<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

/**
 * Báo giảng viên có câu hỏi mới / học viên có câu trả lời mới trong mục Hỏi đáp.
 */
class NewQuestionNotification extends Notification
{
    use Queueable;

    public function __construct(public Comment $comment, public bool $isReply = false) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $lesson = $this->comment->lesson;
        $course = $lesson->section->course;

        return [
            'type' => $this->isReply ? 'question_replied' : 'new_question',
            'icon' => 'chat-bubble',
            'title' => $this->isReply
                ? $this->comment->user->name.' đã trả lời câu hỏi của bạn'
                : $this->comment->user->name.' vừa đặt câu hỏi',
            'message' => '"'.Str::limit($this->comment->content, 100).'" — bài "'.$lesson->title.'"',
            'url' => route('learn.show', [$course, $lesson]).'?tab=qa#comment-'.($this->comment->parent_id ?? $this->comment->id),
        ];
    }
}
