<?php

namespace App\Repositories\Contracts;

use App\Models\Cart;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * Truy vấn dữ liệu Cart.
 */
interface CartRepositoryInterface extends BaseRepositoryInterface
{
    /** Khoá học đã có trong giỏ của người dùng chưa (trang chi tiết khoá học) */
    public function userHasCourse(User $user, Course $course): bool;

    /**
     * Các khoá học trong giỏ của người dùng (kèm giảng viên).
     *
     * @return Collection<int, Course>
     */
    public function coursesFor(User $user): Collection;

    /**
     * ID các khoá học trong giỏ của người dùng.
     *
     * @return list<int>
     */
    public function courseIdsFor(User $user): array;

    /** Thêm khoá học vào giỏ (không tạo trùng) */
    public function add(User $user, int $courseId): Cart;

    /** Bỏ một khoá học khỏi giỏ */
    public function remove(User $user, int $courseId): void;

    /**
     * Bỏ nhiều khoá học khỏi giỏ.
     *
     * @param  iterable<int>  $courseIds
     */
    public function removeMany(User $user, iterable $courseIds): void;

    /** Số khoá học trong giỏ */
    public function countFor(User $user): int;
}
