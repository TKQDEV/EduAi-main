<?php

namespace App\Repositories\Contracts;

use App\Models\Course;
use App\Models\Review;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

/**
 * Truy vấn dữ liệu Review.
 */
interface ReviewRepositoryInterface extends BaseRepositoryInterface
{
    /* ---------------- Học viên đánh giá + kiểm duyệt AI ---------------- */

    /**
     * Tạo mới hoặc cập nhật đánh giá duy nhất của người dùng cho khoá (wasRecentlyCreated cho biết tạo mới).
     *
     * @param  array<string, mixed>  $attributes
     */
    public function saveForUserAndCourse(User $user, Course $course, array $attributes): Review;

    /**
     * Lưu kết quả kiểm duyệt (không bắn sự kiện model).
     *
     * @param  array<string, mixed>  $attributes
     */
    public function saveModeration(Review $review, array $attributes): void;

    /**
     * Đánh giá chưa được AI kiểm duyệt, mới nhất trước.
     *
     * @return Collection<int, Review>
     */
    public function latestUnmoderated(int $limit): Collection;

    /* ---------------- Frontend ---------------- */

    /**
     * Đánh giá 5 sao có nhận xét mới nhất (cảm nhận học viên ở trang chủ).
     *
     * @return Collection<int, Review>
     */
    public function latestTestimonials(int $limit): Collection;

    /**
     * Đánh giá đang hiển thị mới nhất của khoá học (kèm người viết).
     *
     * @return Collection<int, Review>
     */
    public function latestVisibleForCourse(Course $course, int $limit): Collection;

    /** Đánh giá của người dùng cho khoá học (nếu có) */
    public function findForUserAndCourse(User $user, Course $course): ?Review;

    /* ---------------- Admin ---------------- */

    /**
     * Danh sách đánh giá ở trang quản trị.
     *
     * @param  array{q: string, hidden: ?bool, rating: ?int}  $filters
     * @return LengthAwarePaginator<int, Review>
     */
    public function paginateForAdmin(array $filters, int $perPage = 15): LengthAwarePaginator;

    public function countHidden(): int;

    /** Số đánh giá bị AI đánh dấu mà chưa bị ẩn */
    public function countFlaggedVisible(): int;

    /**
     * Đánh giá bị AI đánh dấu, chưa bị ẩn, mới nhất trước (kèm người viết, khoá học).
     *
     * @return Collection<int, Review>
     */
    public function flaggedVisible(int $limit): Collection;

    /** @return SupportCollection<string, int> sentiment => total */
    public function sentimentCounts(): SupportCollection;

    public function countUnmoderated(): int;

    /* ---------------- Giảng viên ---------------- */

    /**
     * Đánh giá hiển thị của các khoá (kèm người viết, khoá học), lọc theo số sao, mới nhất trước.
     *
     * @param  array<int, int>  $courseIds
     * @return LengthAwarePaginator<int, Review>
     */
    public function paginateVisibleForCourses(array $courseIds, ?int $rating, int $perPage): LengthAwarePaginator;

    /**
     * Số đánh giá hiển thị theo số sao của các khoá.
     *
     * @param  array<int, int>  $courseIds
     * @return SupportCollection<int, int> rating => total
     */
    public function visibleRatingDistribution(array $courseIds): SupportCollection;

    /** @param  array<int, int>  $courseIds */
    public function visibleAverageRating(array $courseIds): float;
}
