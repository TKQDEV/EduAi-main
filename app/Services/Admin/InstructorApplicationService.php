<?php

namespace App\Services\Admin;

use App\Models\InstructorRequest;
use App\Repositories\Contracts\InstructorRequestRepositoryInterface;
use App\Services\ModerationService;

/**
 * Duyệt đơn đăng ký giảng viên ở trang quản trị.
 */
class InstructorApplicationService
{
    public function __construct(
        private readonly InstructorRequestRepositoryInterface $applications,
        private readonly ModerationService $moderation,
    ) {}

    /**
     * @param  array{q: string, status: string}  $filters
     * @return array<string, mixed>
     */
    public function index(array $filters): array
    {
        return [
            'applications' => $this->applications->paginateForAdmin($filters['status'], $filters['q']),
            'status' => $filters['status'],
            'counts' => $this->applications->countByStatus(),
        ];
    }

    public function approve(InstructorRequest $application): void
    {
        $this->moderation->approveInstructor($application);
    }

    public function reject(InstructorRequest $application, string $note): void
    {
        $this->moderation->rejectInstructor($application, $note);
    }
}
