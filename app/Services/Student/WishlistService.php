<?php

namespace App\Services\Student;

use App\Models\Course;
use App\Models\User;
use App\Repositories\Contracts\CartRepositoryInterface;
use App\Repositories\Contracts\WishlistRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Danh sách khoá học yêu thích của học viên.
 */
class WishlistService
{
    public function __construct(
        private readonly WishlistRepositoryInterface $wishlist,
        private readonly CartRepositoryInterface $cart,
    ) {}

    /**
     * Dữ liệu trang Yêu thích.
     *
     * @return array{courses: LengthAwarePaginator, cartIds: list<int>}
     */
    public function page(User $user): array
    {
        return [
            'courses' => $this->wishlist->paginateCourses($user),
            'cartIds' => $this->cart->courseIdsFor($user),
        ];
    }

    /**
     * Thêm/bỏ yêu thích (chỉ thêm được khoá học đang xuất bản).
     *
     * @return array{wishlisted: bool, count: int, course_id: int}
     */
    public function toggle(User $user, Course $course): array
    {
        $existing = $this->wishlist->findFor($user, $course->id);

        if ($existing) {
            $this->wishlist->remove($user, $course->id);
        } else {
            abort_unless($course->isPublished(), 404);
            $this->wishlist->add($user, $course->id);
        }

        return [
            'wishlisted' => ! $existing,
            'count' => $this->wishlist->countFor($user),
            'course_id' => $course->id,
        ];
    }
}
