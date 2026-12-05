<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Repositories\Contracts\InstructorRequestRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;

/**
 * Quản lý người dùng: tìm kiếm, khoá/mở khoá, đổi vai trò.
 */
class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly OrderRepositoryInterface $orders,
        private readonly EnrollmentRepositoryInterface $enrollments,
        private readonly CourseRepositoryInterface $courses,
        private readonly InstructorRequestRepositoryInterface $applications,
    ) {}

    /**
     * @param  array{q: string, role: string, status: string}  $filters
     * @return array<string, mixed>
     */
    public function index(array $filters): array
    {
        return [
            'users' => $this->users->paginateForAdmin([
                'q' => $filters['q'],
                'role' => array_key_exists($filters['role'], User::ROLES) ? $filters['role'] : null,
                'status' => in_array($filters['status'], ['active', 'locked'], true) ? $filters['status'] : null,
            ]),
            'role' => $filters['role'],
            'status' => $filters['status'],
            'roleCounts' => $this->users->roleCounts(),
        ];
    }

    /** @return array<string, mixed> */
    public function profile(User $user): array
    {
        return [
            'user' => $this->users->loadAdminCounts($user),
            'orders' => $this->orders->latestForUser($user, 10),
            'enrollments' => $this->enrollments->latestForUser($user, 10),
            'courses' => $this->courses->latestByInstructor($user, 10),
            'application' => $this->applications->latestForUser($user),
            'spent' => $this->orders->paidTotalForUser($user),
        ];
    }

    /** Hạ giảng viên đang có khoá học: vẫn giữ khoá, chỉ mất quyền vào khu vực giảng viên */
    public function changeRole(User $user, string $role): User
    {
        /** @var User */
        return $this->users->forceUpdate($user, ['role' => $role]);
    }

    /** @return bool true nếu tài khoản vừa bị khoá */
    public function toggleLock(User $user): bool
    {
        $locked = ! $user->isLocked();
        $this->users->forceUpdate($user, ['status' => $locked ? 'locked' : 'active']);

        // Đăng xuất mọi phiên của người bị khoá (driver session database)
        if ($locked && config('session.driver') === 'database') {
            $this->users->deleteSessions($user);
        }

        return $locked;
    }
}
