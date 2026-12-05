<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    /** Người viết, giảng viên của khoá hoặc admin được xoá câu hỏi / câu trả lời */
    public function delete(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id
            || $user->isAdmin()
            || $user->id === $comment->lesson->section->course->instructor_id;
    }
}
