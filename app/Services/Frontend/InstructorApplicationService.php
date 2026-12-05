<?php

namespace App\Services\Frontend;

use App\Models\InstructorRequest;
use App\Models\User;
use App\Notifications\InstructorRequestSubmittedNotification;
use App\Repositories\Contracts\InstructorRequestRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Notification;

/**
 * Đơn đăng ký trở thành giảng viên (học viên gửi, admin duyệt).
 */
class InstructorApplicationService
{
    public function __construct(
        private readonly InstructorRequestRepositoryInterface $applications,
        private readonly UserRepositoryInterface $users,
    ) {}

    /** Đã là giảng viên / admin -> không cần trang đăng ký, chuyển về khu vực giảng viên */
    public function hasInstructorAccess(?User $user): bool
    {
        return (bool) ($user?->isInstructor() || $user?->isAdmin());
    }

    /** Đơn gần nhất của người dùng (khách -> null) */
    public function latestApplication(?User $user): ?InstructorRequest
    {
        return $user ? $this->applications->latestForUser($user) : null;
    }

    /**
     * Gửi đơn và báo cho toàn bộ admin. Đang có đơn chờ duyệt -> không tạo đơn mới, trả về null.
     *
     * @param  array{expertise: string, experience: string, cv_url?: ?string}  $data
     */
    public function submit(User $user, array $data): ?InstructorRequest
    {
        if ($this->applications->hasPendingForUser($user)) {
            return null;
        }

        $application = $this->applications->createForUser($user, $data);

        Notification::send($this->users->admins(), new InstructorRequestSubmittedNotification($application));

        return $application;
    }
}
