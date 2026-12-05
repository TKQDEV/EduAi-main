<?php

namespace App\Repositories\Contracts;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

/**
 * Truy vấn dữ liệu Enrollment.
 */
interface EnrollmentRepositoryInterface extends BaseRepositoryInterface
{
    /** Bản ghi đăng ký học của người dùng với khoá học (null nếu chưa đăng ký) */
    public function findForUserAndCourse(User $user, Course $course): ?Enrollment;

    /**
     * ID các khoá người dùng đã đăng ký.
     *
     * @return array<int, int>
     */
    public function courseIdsForUser(User $user): array;

    /** Ghi danh (không tạo trùng nhờ unique user_id + course_id) */
    public function firstOrCreateFor(User $user, Course $course, ?Order $order = null): Enrollment;

    /** Học viên đã ghi danh khoá học chưa */
    public function isEnrolled(User $user, int $courseId): bool;

    /**
     * Trong các khoá học cho trước, những khoá học viên đã ghi danh.
     *
     * @param  iterable<int>  $courseIds
     * @return list<int>
     */
    public function enrolledCourseIds(User $user, iterable $courseIds): array;

    /** Số khoá đang học */
    public function countInProgress(User $user): int;

    /** Số khoá đã hoàn thành */
    public function countCompleted(User $user): int;

    /**
     * Khoá đang học / đã hoàn thành, lọc theo từ khoá, học gần nhất trước ("Khoá học của tôi").
     *
     * @return LengthAwarePaginator<int, Enrollment>
     */
    public function paginateForMyCourses(User $user, bool $completed, ?string $search, int $perPage = 12): LengthAwarePaginator;

    /* ---------------- Admin ---------------- */

    /** Số lượt ghi danh tạo từ $from (đến $to nếu có, tính cả 2 đầu) */
    public function countCreatedBetween(CarbonInterface $from, ?CarbonInterface $to = null): int;

    /** Thu hồi quyền học của đơn (xoá từng bản ghi để model event cập nhật lại số học viên của khoá) */
    public function deleteByOrder(Order $order): void;

    /**
     * Lượt ghi danh mới nhất của người dùng, kèm khoá học.
     *
     * @return Collection<int, Enrollment>
     */
    public function latestForUser(User $user, int $limit): Collection;

    //

    /* ---------------- Giảng viên ---------------- */

    /**
     * Lượt ghi danh của các khoá (kèm học viên, khoá, bài học gần nhất), tìm theo tên / email học viên,
     * lọc tiến độ: completed | learning | not_started.
     *
     * @param  array<int, int>  $courseIds
     * @return LengthAwarePaginator<int, Enrollment>
     */
    public function paginateForCourses(array $courseIds, ?string $keyword, string $progress, int $perPage): LengthAwarePaginator;

    /**
     * Tổng số lượt ghi danh, số đã hoàn thành, tiến độ trung bình (%) của các khoá.
     *
     * @param  array<int, int>  $courseIds
     * @return array{total: int, completed: int, avg: int}
     */
    public function progressStatsForCourses(array $courseIds): array;

    /**
     * Số lượt ghi danh vào các khoá tạo từ $from (đến $to nếu có, tính cả 2 đầu).
     *
     * @param  array<int, int>  $courseIds
     */
    public function countForCoursesCreatedBetween(array $courseIds, CarbonInterface $from, ?CarbonInterface $to = null): int;

    /**
     * Số học viên khác nhau đã ghi danh vào các khoá.
     *
     * @param  array<int, int>  $courseIds
     */
    public function distinctStudentsForCourses(array $courseIds): int;
}
