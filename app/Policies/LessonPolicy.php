<?php

namespace App\Policies;

use App\Models\Lesson;
use App\Models\User;

/**
 * Chỉ học viên đã ghi danh (hoặc bài xem thử) mới xem được nội dung bài học.
 */
class LessonPolicy
{
    public function view(?User $user, Lesson $lesson): bool
    {
        if ($lesson->is_preview) {
            return true;
        }

        if (! $user) {
            return false;
        }

        $course = $lesson->section->course;

        return $user->isAdmin()
            || $user->id === $course->instructor_id
            || $user->hasEnrolled($course);
    }
}
