<?php

namespace App\Repositories\Contracts;

use App\Models\Course;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Truy vấn dữ liệu Wishlist.
 */
interface WishlistRepositoryInterface extends BaseRepositoryInterface
{
    /** Mục yêu thích của người dùng cho một khoá học */
    public function findFor(User $user, int $courseId): ?Wishlist;

    /** Thêm khoá học vào danh sách yêu thích (không tạo trùng) */
    public function add(User $user, int $courseId): Wishlist;

    /** Bỏ khoá học khỏi danh sách yêu thích */
    public function remove(User $user, int $courseId): void;

    /** Số khoá học trong danh sách yêu thích */
    public function countFor(User $user): int;

    /**
     * Khoá học đang xuất bản trong danh sách yêu thích, mới thêm trước (trang Yêu thích).
     *
     * @return LengthAwarePaginator<int, Course>
     */
    public function paginateCourses(User $user, int $perPage = 12): LengthAwarePaginator;

    /**
     * Khoá học đang xuất bản trong danh sách yêu thích, lọc theo từ khoá (tab Yêu thích ở "Khoá học của tôi").
     *
     * @return LengthAwarePaginator<int, Course>
     */
    public function searchCourses(User $user, ?string $search, int $perPage = 12): LengthAwarePaginator;
}
