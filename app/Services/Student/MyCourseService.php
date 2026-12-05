<?php

namespace App\Services\Student;

use App\Models\User;
use App\Repositories\Contracts\CertificateRepositoryInterface;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Repositories\Contracts\WishlistRepositoryInterface;

/**
 * Khoá học của tôi: tab Đang học / Đã hoàn thành / Yêu thích.
 */
class MyCourseService
{
    public const TABS = ['learning' => 'Đang học', 'completed' => 'Đã hoàn thành', 'wishlist' => 'Yêu thích'];

    public function __construct(
        private readonly EnrollmentRepositoryInterface $enrollments,
        private readonly WishlistRepositoryInterface $wishlist,
        private readonly CertificateRepositoryInterface $certificates,
    ) {}

    /**
     * Dữ liệu trang "Khoá học của tôi".
     *
     * @param  string  $tab  learning | completed | wishlist
     * @return array<string, mixed>
     */
    public function page(User $user, string $tab, string $search): array
    {
        $counts = [
            'learning' => $this->enrollments->countInProgress($user),
            'completed' => $this->enrollments->countCompleted($user),
            'wishlist' => $this->wishlist->countFor($user),
        ];

        $items = $tab === 'wishlist'
            ? $this->wishlist->searchCourses($user, $search)
            : $this->enrollments->paginateForMyCourses($user, $tab === 'completed', $search);

        return [
            'tab' => $tab,
            'tabs' => self::TABS,
            'counts' => $counts,
            'items' => $items,
            'search' => $search,
            'certificateCourseIds' => $this->certificates->codesByCourse($user),
        ];
    }
}
