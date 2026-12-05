<?php

namespace App\Repositories\Contracts;

use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

/**
 * Truy vấn dữ liệu User.
 */
interface UserRepositoryInterface extends BaseRepositoryInterface
{
    /* ---------------- Frontend / Auth ---------------- */

    public function countByRole(string $role): int;

    /**
     * Giảng viên nhiều học viên nhất kèm số khoá, tổng học viên, điểm đánh giá trung bình (trang chủ).
     *
     * @return Collection<int, User>
     */
    public function topInstructors(int $limit): Collection;

    /** @return Collection<int, User> */
    public function admins(): Collection;

    public function findByGoogleId(string $googleId): ?User;

    public function findByEmail(string $email): ?User;

    /**
     * Ghi cả các cột không nằm trong fillable (password, remember_token, email_verified_at...).
     *
     * @param  array<string, mixed>  $attributes
     */
    public function forceUpdate(User $user, array $attributes): User;

    /* ---------------- Admin ---------------- */

    /** Số tài khoản tạo từ $from (đến $to nếu có, tính cả 2 đầu) */
    public function countCreatedBetween(CarbonInterface $from, ?CarbonInterface $to = null): int;

    public function countAll(): int;

    /**
     * Người dùng mới đăng ký (dashboard admin).
     *
     * @return Collection<int, User>
     */
    public function latestUsers(int $limit): Collection;

    /**
     * Danh sách người dùng ở trang quản trị, kèm số khoá đã ghi danh / giảng dạy và tổng tiền đã chi (spent).
     *
     * @param  array{q: string, role: ?string, status: ?string}  $filters
     * @return LengthAwarePaginator<int, User>
     */
    public function paginateForAdmin(array $filters, int $perPage = 15): LengthAwarePaginator;

    /** @return SupportCollection<string, int> role => total */
    public function roleCounts(): SupportCollection;

    /** Nạp số ghi danh, khoá học, đánh giá, chứng chỉ (trang chi tiết người dùng) */
    public function loadAdminCounts(User $user): User;

    /**
     * Tìm nhanh theo tên / email.
     *
     * @return Collection<int, User>
     */
    public function searchForAdmin(string $keyword, int $limit): Collection;

    /** Đăng xuất mọi phiên của người dùng (session driver database) */
    public function deleteSessions(User $user): void;
}
