<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewQuestionNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Comment $comment,
        public bool $isReply = false
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $lesson = $this->comment->lesson;
        $course = $lesson->section->course;
        $key = $this->isReply ? 'question_replied' : 'new_question';

        return [
            'type' => $key,
            'icon' => 'chat-bubble',
            'title' => __('notifications.events.'.$key.'.title', [
                'name' => $this->comment->user->name,
            ]),
            'message' => __('notifications.events.'.$key.'.message', [
                'excerpt' => Str::limit($this->comment->content, 100),
                'lesson' => $lesson->title,
            ]),
            'url' => route('learn.show', [$course, $lesson]).'?tab=qa#comment-'.($this->comment->parent_id ?? $this->comment->id),
        ];
    }
}