<?php

namespace App\Services\Student;

use App\Models\User;
use App\Repositories\Contracts\NotificationRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NotificationService
{
    public function __construct(
        private readonly NotificationRepositoryInterface $notifications
    ) {}

    public function paginate(User $user): LengthAwarePaginator
    {
        return $this->notifications->paginateForUser($user);
    }

    public function unreadCount(User $user): int
    {
        return $this->notifications->countUnreadForUser($user);
    }

    /**
     * Mark as read and return a safe same-site destination.
     * Relative local paths are allowed; absolute URLs must match APP_URL's
     * scheme, host and effective port exactly.
     */
    public function open(User $user, string $id): string
    {
        $notification = $this->notifications->findForUserOrFail($user, $id);
        $this->notifications->markAsRead($notification);

        return $this->safeDestination($notification->data['url'] ?? null);
    }

    public function markAllAsRead(User $user): void
    {
        $this->notifications->markAllAsRead($user);
    }

    private function safeDestination(mixed $url): string
    {
        $fallback = route('notifications.index');

        if (! is_string($url) || trim($url) === '' || preg_match('/[\r\n\\\\]/', $url)) {
            return $fallback;
        }

        $url = trim($url);
        $target = parse_url($url);

        if ($target === false) {
            return $fallback;
        }

        // Local relative paths only. Reject protocol-relative //host URLs.
        if (! isset($target['scheme']) && ! isset($target['host'])) {
            return str_starts_with($url, '/') && ! str_starts_with($url, '//')
                ? $url
                : $fallback;
        }

        $base = parse_url((string) config('app.url'));

        if (
            ! is_array($base)
            || empty($base['scheme'])
            || empty($base['host'])
            || empty($target['scheme'])
            || empty($target['host'])
            || isset($target['user'])
            || isset($target['pass'])
        ) {
            return $fallback;
        }

        $baseScheme = strtolower($base['scheme']);
        $targetScheme = strtolower($target['scheme']);
        $basePort = $base['port'] ?? ($baseScheme === 'https' ? 443 : 80);
        $targetPort = $target['port'] ?? ($targetScheme === 'https' ? 443 : 80);

        if (
            $targetScheme !== $baseScheme
            || strtolower($target['host']) !== strtolower($base['host'])
            || $targetPort !== $basePort
        ) {
            return $fallback;
        }

        return $url;
    }
}