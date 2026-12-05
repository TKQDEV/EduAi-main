<?php

namespace App\Repositories\Contracts;

use App\Models\Course;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

/**
 * Truy vấn dữ liệu Course.
 */
interface CourseRepositoryInterface extends BaseRepositoryInterface
{
    /* ---------------- Học viên: trang học + AI ---------------- */

    /** Nạp nội dung trang học: chương -> bài -> quiz, giảng viên */
    public function loadLearningContent(Course $course): Course;

    /** Nạp giáo trình: chương -> bài */
    public function loadCurriculum(Course $course): Course;

    /**
     * ID mọi bài học của khoá.
     *
     * @return array<int, int>
     */
    public function lessonIds(Course $course): array;

    /**
     * Khoá đã xuất bản theo danh sách ID (kèm giảng viên), chưa sắp xếp.
     *
     * @param  array<int, int>  $ids
     * @return Collection<int, Course>
     */
    public function publishedByIds(array $ids): Collection;

    /**
     * Tìm khoá đã xuất bản cho chatbot tư vấn: theo ID tìm theo nghĩa + từ khoá, trình độ, ngân sách.
     *
     * @param  array<int, int>  $semanticIds
     * @param  array<int, string>  $words
     * @return Collection<int, Course>
     */
    public function searchPublishedForAdvisor(string $topic, array $semanticIds, array $words, ?string $level, ?int $maxPrice, int $limit): Collection;

    /* ---------------- Frontend: danh sách / tìm kiếm ---------------- */

    /**
     * Danh sách khoá đã xuất bản (trang /courses, /categories/{slug}) theo tiêu chí service đã chuẩn hoá.
     * - semantic_ids: id khoá gần nghĩa (tìm kiếm thông minh) -> khớp id HOẶC từ khoá; rỗng -> chỉ tìm theo từ khoá
     * - rank_by_semantic: xếp theo thứ tự semantic_ids trước
     * - scope_category_ids / category_ids: null = không lọc, mảng (kể cả rỗng) = whereIn
     *
     * @param  array{keyword?: ?string, semantic_ids?: array<int, int>, rank_by_semantic?: bool, scope_category_ids?: ?array<int, int>, category_ids?: ?array<int, int>, price?: ?string, levels?: array<int, string>, min_rating?: ?float, sort?: string}  $criteria
     * @return LengthAwarePaginator<int, Course>
     */
    public function paginatePublishedCatalog(array $criteria, int $perPage): LengthAwarePaginator;

    /**
     * Số khoá đã xuất bản theo từng danh mục.
     *
     * @return SupportCollection<int, int> category_id => total
     */
    public function publishedCountsByCategory(): SupportCollection;

    public function countPublished(): int;

    /**
     * Khoá nổi bật đã xuất bản, bán chạy trước (trang chủ).
     *
     * @param  array<int, string>  $columns
     * @return Collection<int, Course>
     */
    public function featuredPublished(array $columns, int $limit): Collection;

    /**
     * Khoá đã xuất bản thuộc các danh mục, ưu tiên nổi bật rồi bán chạy (tab danh mục ở trang chủ).
     *
     * @param  array<int, int>  $categoryIds
     * @param  array<int, string>  $columns
     * @return Collection<int, Course>
     */
    public function topPublishedInCategories(array $categoryIds, array $columns, int $limit): Collection;

    /* ---------------- Frontend: chi tiết khoá học ---------------- */

    /** Nạp toàn bộ dữ liệu trang chi tiết (danh mục, giảng viên kèm thống kê, chương + bài học) */
    public function loadDetail(Course $course): Course;

    /**
     * Khoá đã xuất bản cùng danh mục (trừ chính nó), bán chạy trước.
     *
     * @return Collection<int, Course>
     */
    public function relatedPublished(Course $course, int $limit): Collection;

    /* ---------------- Frontend: hồ sơ giảng viên ---------------- */

    /** @return LengthAwarePaginator<int, Course> */
    public function paginatePublishedByInstructor(User $instructor, int $perPage): LengthAwarePaginator;

    /** Thống kê khoá đã xuất bản của giảng viên: courses, students, reviews, rating */
    public function publishedStatsForInstructor(User $instructor): ?Course;

    /* ---------------- Admin ---------------- */

    /**
     * Danh sách khoá ở trang quản trị: khoá chờ duyệt lên đầu, mới cập nhật trước.
     *
     * @param  array{q: ?string, status: ?string, category_ids: ?array<int, int>, featured: bool}  $filters
     * @return LengthAwarePaginator<int, Course>
     */
    public function paginateForAdmin(array $filters, int $perPage = 15): LengthAwarePaginator;

    /** @return SupportCollection<string, int> status => total */
    public function countByStatus(): SupportCollection;

    public function countPending(): int;

    /**
     * Khoá chờ duyệt lâu nhất (dashboard admin).
     *
     * @return Collection<int, Course>
     */
    public function oldestPending(int $limit): Collection;

    /** Nạp dữ liệu trang duyệt khoá: giảng viên, danh mục, giáo trình (quiz kèm số câu), số học viên / đánh giá */
    public function loadForAdminReview(Course $course): Course;

    /** Doanh thu của khoá từ các đơn đã thanh toán (giá bán từng dòng đơn) */
    public function paidRevenue(Course $course): int;

    /**
     * Tìm nhanh khoá (mọi trạng thái) ở thanh tìm kiếm admin.
     *
     * @return Collection<int, Course>
     */
    public function searchForAdmin(string $keyword, int $limit): Collection;

    /**
     * Khoá mới nhất của một giảng viên (trang chi tiết người dùng ở admin).
     *
     * @return Collection<int, Course>
     */
    public function latestByInstructor(User $instructor, int $limit): Collection;

    /* ---------------- Khu vực giảng viên ---------------- */

    /**
     * Khoá của giảng viên (mọi trạng thái) kèm danh mục, lọc theo từ khoá / trạng thái, mới sửa trước.
     *
     * @return LengthAwarePaginator<int, Course>
     */
    public function paginateForInstructor(int $instructorId, ?string $keyword, ?string $status, int $perPage): LengthAwarePaginator;

    /**
     * Số khoá của giảng viên theo trạng thái.
     *
     * @return SupportCollection<string, int>
     */
    public function statusCountsForInstructor(int $instructorId): SupportCollection;

    /**
     * Tên các khoá của giảng viên theo id, sắp theo tên (dùng cho ô lọc).
     *
     * @return SupportCollection<int, string>
     */
    public function titlesByInstructor(int $instructorId): SupportCollection;

    /** @return SupportCollection<int, int> */
    public function idsByInstructor(int $instructorId): SupportCollection;

    /**
     * Khoá đã xuất bản nhiều học viên nhất của giảng viên.
     *
     * @return Collection<int, Course>
     */
    public function topPublishedByStudents(int $instructorId, int $limit): Collection;

    /**
     * Khoá bị từ chối / còn nháp cần giảng viên xử lý, mới sửa trước.
     *
     * @return Collection<int, Course>
     */
    public function needingAttention(int $instructorId, int $limit): Collection;

    public function publishedCountByInstructor(int $instructorId): int;

    /**
     * Khoá đã xuất bản có đánh giá (rating_avg, reviews_count) của giảng viên.
     *
     * @return Collection<int, Course>
     */
    public function ratedPublishedByInstructor(int $instructorId): Collection;

    /**
     * Tạo khoá cho giảng viên với trạng thái cho trước (instructor_id, status không mass-assign).
     *
     * @param  array<string, mixed>  $attributes
     */
    public function createForInstructor(int $instructorId, string $status, array $attributes): Course;

    /**
     * Cập nhật cả các cột không mass-assign (status, reject_reason...).
     *
     * @param  array<string, mixed>  $attributes
     */
    public function forceUpdate(Course $course, array $attributes): Course;

    /** Nạp giáo trình kèm quiz và số câu hỏi (builder bước 3 wizard) */
    public function loadCurriculumWithQuizCounts(Course $course): Course;

    /** Nạp (nếu chưa có) giáo trình kèm quiz và câu hỏi (kiểm tra điều kiện gửi duyệt) */
    public function loadCurriculumWithQuestions(Course $course): Course;
}
