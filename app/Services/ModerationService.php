<?php

namespace App\Services;

use App\Models\Course;
use App\Models\InstructorRequest;
use App\Models\User;
use App\Notifications\CourseReviewedNotification;
use App\Notifications\InstructorRequestReviewedNotification;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\InstructorRequestRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Nghiệp vụ kiểm duyệt của quản trị viên: duyệt khoá học, duyệt đơn giảng viên.
 * Mỗi quyết định đều gửi thông báo (email + chuông) cho người liên quan.
 */
class ModerationService
{
    public function __construct(
        private readonly CourseRepositoryInterface $courses,
        private readonly InstructorRequestRepositoryInterface $applications,
        private readonly UserRepositoryInterface $users,
    ) {}

    /* ---------------- Khoá học ---------------- */

    public function approveCourse(Course $course): void
    {
        $this->ensureStatus($course, [Course::STATUS_PENDING]);

        $this->courses->forceSave($course, [
            'status' => Course::STATUS_PUBLISHED,
            'reject_reason' => null,
            'published_at' => $course->published_at ?? now(),
        ]);

        $course->instructor?->notify(new CourseReviewedNotification($course, approved: true));
    }

    public function rejectCourse(Course $course, string $reason): void
    {
        $this->ensureStatus($course, [Course::STATUS_PENDING]);

        $this->courses->forceSave($course, ['status' => Course::STATUS_REJECTED, 'reject_reason' => $reason]);

        $course->instructor?->notify(new CourseReviewedNotification($course, approved: false));
    }

    /** Gỡ khoá đang bán (vi phạm…). Học viên đã mua vẫn giữ quyền học. */
    public function unpublishCourse(Course $course, string $reason): void
    {
        $this->ensureStatus($course, [Course::STATUS_PUBLISHED]);

        $this->courses->forceSave($course, ['status' => Course::STATUS_REJECTED, 'reject_reason' => $reason, 'is_featured' => false]);

        $course->instructor?->notify(new CourseReviewedNotification($course, approved: false, unpublished: true));
    }

    /* ---------------- Đơn đăng ký giảng viên ---------------- */

    public function approveInstructor(InstructorRequest $application): void
    {
        $this->ensurePending($application);

        DB::transaction(function () use ($application) {
            $this->applications->forceSave($application, ['status' => 'approved', 'reviewed_at' => now()]);

            $user = $application->user;
            if ($user && $user->role === User::ROLE_STUDENT) {
                $this->users->forceUpdate($user, ['role' => User::ROLE_INSTRUCTOR]);
            }
        });

        $application->user?->notify(new InstructorRequestReviewedNotification($application));
    }

    public function rejectInstructor(InstructorRequest $application, string $note): void
    {
        $this->ensurePending($application);

        $this->applications->forceSave($application, ['status' => 'rejected', 'note' => $note, 'reviewed_at' => now()]);

        $application->user?->notify(new InstructorRequestReviewedNotification($application));
    }

    private function ensureStatus(Course $course, array $statuses): void
    {
        if (! in_array($course->status, $statuses, true)) {
            throw ValidationException::withMessages(['status' => 'Trạng thái khoá học đã thay đổi, vui lòng tải lại trang.']);
        }
    }

    private function ensurePending(InstructorRequest $application): void
    {
        if ($application->status !== 'pending') {
            throw ValidationException::withMessages(['status' => 'Đơn này đã được xử lý trước đó.']);
        }
    }
}
