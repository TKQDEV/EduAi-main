<?php

namespace App\Services\Admin;

use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\InstructorRequestRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\AdminStatsService;

/**
 * Dữ liệu trang tổng quan của quản trị viên.
 */
class DashboardService
{
    public function __construct(
        private readonly AdminStatsService $stats,
        private readonly OrderRepositoryInterface $orders,
        private readonly CourseRepositoryInterface $courses,
        private readonly InstructorRequestRepositoryInterface $applications,
        private readonly UserRepositoryInterface $users,
    ) {}

    /** @return array<string, mixed> */
    public function overview(): array
    {
        $year = now()->year;
        $yearStart = now()->startOfYear();
        $now = now()->addSecond();

        return [
            'summary' => $this->stats->summary(),
            'pending' => $this->stats->pending(),
            'year' => $year,
            'monthly' => $this->stats->monthly($year),
            'byCategory' => $this->stats->byCategory($yearStart, $now),
            'topCourses' => $this->stats->topCourses($yearStart, $now),
            'latestOrders' => $this->orders->latestWithUser(6),
            'pendingCourses' => $this->courses->oldestPending(4),
            'pendingInstructors' => $this->applications->oldestPending(4),
            'newUsers' => $this->users->latestUsers(5),
        ];
    }
}
