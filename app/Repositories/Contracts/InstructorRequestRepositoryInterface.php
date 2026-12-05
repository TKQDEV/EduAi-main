<?php

namespace App\Repositories\Contracts;

use App\Models\InstructorRequest;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

/**
 * Truy vấn dữ liệu InstructorRequest.
 */
interface InstructorRequestRepositoryInterface extends BaseRepositoryInterface
{
    /* ---------------- Frontend: trở thành giảng viên ---------------- */

    /** Đơn gần nhất của người dùng */
    public function latestForUser(User $user): ?InstructorRequest;

    /** Người dùng đang có đơn chờ duyệt */
    public function hasPendingForUser(User $user): bool;

    /** @param  array<string, mixed>  $attributes */
    public function createForUser(User $user, array $attributes): InstructorRequest;

    /* ---------------- Admin ---------------- */

    public function countPending(): int;

    /**
     * Đơn chờ duyệt lâu nhất (dashboard admin).
     *
     * @return Collection<int, InstructorRequest>
     */
    public function oldestPending(int $limit): Collection;

    /**
     * Danh sách đơn ở trang quản trị: đơn chờ duyệt lên đầu.
     *
     * @param  string  $status  pending | approved | rejected | all
     * @return LengthAwarePaginator<int, InstructorRequest>
     */
    public function paginateForAdmin(string $status, string $keyword, int $perPage = 10): LengthAwarePaginator;

    /** @return SupportCollection<string, int> status => total */
    public function countByStatus(): SupportCollection;
}
