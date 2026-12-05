<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    protected function model(): string
    {
        return User::class;
    }

    /* ---------------- Frontend / Auth ---------------- */

    public function countByRole(string $role): int
    {
        return User::where('role', $role)->count();
    }

    public function topInstructors(int $limit): Collection
    {
        return User::where('role', User::ROLE_INSTRUCTOR)
            ->withCount(['courses' => fn ($q) => $q->published()])
            ->withSum(['courses as students_total' => fn ($q) => $q->published()], 'students_count')
            ->withAvg(['courses as rating' => fn ($q) => $q->published()->where('reviews_count', '>', 0)], 'rating_avg')
            ->orderByDesc('students_total')
            ->take($limit)->get();
    }

    public function admins(): Collection
    {
        return User::where('role', User::ROLE_ADMIN)->get();
    }

    public function findByGoogleId(string $googleId): ?User
    {
        return User::where('google_id', $googleId)->first();
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }

    public function forceUpdate(User $user, array $attributes): User
    {
        $user->forceFill($attributes)->save();

        return $user;
    }

    /* ---------------- Admin ---------------- */

    public function countCreatedBetween(CarbonInterface $from, ?CarbonInterface $to = null): int
    {
        return $to
            ? User::whereBetween('created_at', [$from, $to])->count()
            : User::where('created_at', '>=', $from)->count();
    }

    public function countAll(): int
    {
        return User::count();
    }

    public function latestUsers(int $limit): Collection
    {
        return User::latest()->take($limit)->get(['id', 'name', 'email', 'avatar', 'role', 'created_at']);
    }

    public function paginateForAdmin(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $keyword = $filters['q'] ?? '';

        return User::query()
            ->withCount(['enrollments', 'courses'])
            ->withSum(['orders as spent' => fn ($q) => $q->paid()], 'total')
            ->when($keyword, fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$keyword}%")->orWhere('email', 'like', "%{$keyword}%")->orWhere('phone', 'like', "%{$keyword}%")))
            ->when($filters['role'] ?? null, fn ($q, $role) => $q->where('role', $role))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function roleCounts(): SupportCollection
    {
        return User::selectRaw('role, count(*) as total')->groupBy('role')->pluck('total', 'role');
    }

    public function loadAdminCounts(User $user): User
    {
        return $user->loadCount(['enrollments', 'courses', 'reviews', 'certificates']);
    }

    public function searchForAdmin(string $keyword, int $limit): Collection
    {
        return User::where('name', 'like', "%{$keyword}%")->orWhere('email', 'like', "%{$keyword}%")->take($limit)->get();
    }

    public function deleteSessions(User $user): void
    {
        DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
    }
}
