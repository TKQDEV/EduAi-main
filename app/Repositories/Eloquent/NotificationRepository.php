<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\NotificationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Notifications\DatabaseNotification;

class NotificationRepository extends BaseRepository implements NotificationRepositoryInterface
{
    protected function model(): string
    {
        return DatabaseNotification::class;
    }

    public function paginateForUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $user->notifications()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findForUserOrFail(User $user, string $id): DatabaseNotification
    {
        // Scope qua quan hệ của chính user; ID của người khác luôn trả 404.
        return $user->notifications()->findOrFail($id);
    }

    public function countUnreadForUser(User $user): int
    {
        return $user->unreadNotifications()->count();
    }

    public function markAsRead(DatabaseNotification $notification): void
    {
        if ($notification->read_at === null) {
            $notification->markAsRead();
        }
    }

    public function markAllAsRead(User $user): void
    {
        // Không hydrate toàn bộ collection và không phát sinh UPDATE từng dòng.
        $user->unreadNotifications()->update([
            'read_at' => now(),
            'updated_at' => now(),
        ]);
    }
}