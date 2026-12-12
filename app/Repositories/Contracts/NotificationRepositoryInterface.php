<?php

namespace App\Repositories\Contracts;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Notifications\DatabaseNotification;

/**
 * Truy vấn thông báo trong hệ thống.
 */
interface NotificationRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Thông báo của người dùng, mới nhất trước.
     *
     * @return LengthAwarePaginator<int, DatabaseNotification>
     */
    public function paginateForUser(User $user, int $perPage = 15): LengthAwarePaginator;

    /** Thông báo của người dùng theo ID (404 nếu không thuộc người dùng). */
    public function findForUserOrFail(User $user, string $id): DatabaseNotification;

    /** Đếm thông báo chưa đọc của người dùng. */
    public function countUnreadForUser(User $user): int;

    /** Đánh dấu một thông báo đã đọc. */
    public function markAsRead(DatabaseNotification $notification): void;

    /** Đánh dấu tất cả thông báo chưa đọc của người dùng bằng một câu UPDATE. */
    public function markAllAsRead(User $user): void;
}