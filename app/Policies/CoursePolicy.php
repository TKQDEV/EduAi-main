<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

/**
 * Quyền trên từng khoá học (khác Middleware: Middleware chặn theo vai trò cho cả nhóm route,
 * Policy kiểm tra quyền trên một bản ghi cụ thể).
 */
class CoursePolicy
{
    /** Admin được làm mọi thao tác */
    public function before(User $user, string $ability): ?bool
    {
        // Admin có mọi quyền quản lý, nhưng chỉ được đánh giá khi thực sự học khoá đó
        return $user->isAdmin() && $ability !== 'rate' ? true : null;
    }

    /** Xem trang chi tiết: khoá đã xuất bản, hoặc chủ khoá xem trước */
    public function view(?User $user, Course $course): bool
    {
        return $course->isPublished() || ($user && $user->id === $course->instructor_id);
    }

    public function create(User $user): bool
    {
        return $user->isInstructor();
    }

    /** Giảng viên chỉ sửa khoá của mình, và không sửa khi đang chờ duyệt */
    public function update(User $user, Course $course): bool
    {
        return $user->id === $course->instructor_id && $course->isEditable();
    }

    /** Không cho xoá khoá đã có học viên để bảo toàn quyền học */
    public function delete(User $user, Course $course): bool
    {
        return $user->id === $course->instructor_id && $course->students_count === 0;
    }

    public function submitForReview(User $user, Course $course): bool
    {
        return $user->id === $course->instructor_id
            && in_array($course->status, [Course::STATUS_DRAFT, Course::STATUS_REJECTED], true);
    }

    /** Duyệt / từ chối: chỉ admin (đã xử lý ở before) */
    public function review(User $user, Course $course): bool
    {
        return false;
    }

    /** Vào trang học: học viên đã ghi danh hoặc giảng viên của khoá (admin xử lý ở before) */
    public function learn(User $user, Course $course): bool
    {
        return $user->id === $course->instructor_id || $user->hasEnrolled($course);
    }

    /** Học viên được đánh giá khi đã ghi danh */
    public function rate(User $user, Course $course): bool
    {
        return $user->hasEnrolled($course);
    }
}
