<?php

namespace App\Services\Student;

use App\Models\User;
use App\Repositories\Contracts\NotificationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Thông báo trong hệ thống của người dùng.
 */
class NotificationService
{
    public function __construct(private readonly NotificationRepositoryInterface $notifications) {}

    public function paginate(User $user): LengthAwarePaginator
    {
        return $this->notifications->paginateForUser($user);
    }

    /**
     * Mở thông báo: đánh dấu đã đọc, trả về URL trang liên quan.
     * Chỉ chuyển hướng trong cùng website, ngược lại về trang danh sách thông báo.
     */
    public function open(User $user, string $id): string
    {
        $notification = $this->notifications->findForUserOrFail($user, $id);
        $this->notifications->markAsRead($notification);

        $url = $notification->data['url'] ?? route('notifications.index');

        return str_starts_with($url, url('/')) ? $url : route('notifications.index');
    }

    public function markAllAsRead(User $user): void
    {
        $this->notifications->markAllAsRead($user);
    }
}
