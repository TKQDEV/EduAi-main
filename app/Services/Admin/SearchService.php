<?php

namespace App\Services\Admin;

use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;

/**
 * Tìm kiếm nhanh từ thanh trên cùng: người dùng, khoá học, đơn hàng.
 */
class SearchService
{
    private const LIMIT = 8;

    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly CourseRepositoryInterface $courses,
        private readonly OrderRepositoryInterface $orders,
    ) {}

    /** @return array<string, mixed> */
    public function search(string $q): array
    {
        return [
            'q' => $q,
            'users' => $q ? $this->users->searchForAdmin($q, self::LIMIT) : collect(),
            'courses' => $q ? $this->courses->searchForAdmin($q, self::LIMIT) : collect(),
            'orders' => $q ? $this->orders->searchForAdmin($q, self::LIMIT) : collect(),
        ];
    }
}
