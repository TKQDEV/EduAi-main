<?php

namespace App\Repositories\Eloquent;

use App\Models\InstructorRequest;
use App\Models\User;
use App\Repositories\Contracts\InstructorRequestRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class InstructorRequestRepository extends BaseRepository implements InstructorRequestRepositoryInterface
{
    protected function model(): string
    {
        return InstructorRequest::class;
    }

    /* ---------------- Frontend: trở thành giảng viên ---------------- */

    public function latestForUser(User $user): ?InstructorRequest
    {
        return $user->instructorRequests()->latest()->first();
    }

    public function hasPendingForUser(User $user): bool
    {
        return $user->instructorRequests()->where('status', 'pending')->exists();
    }

    public function createForUser(User $user, array $attributes): InstructorRequest
    {
        return $user->instructorRequests()->create($attributes);
    }

    /* ---------------- Admin ---------------- */

    public function countPending(): int
    {
        return InstructorRequest::where('status', 'pending')->count();
    }

    public function oldestPending(int $limit): Collection
    {
        return InstructorRequest::where('status', 'pending')->with('user:id,name,email,avatar')->oldest()->take($limit)->get();
    }

    public function paginateForAdmin(string $status, string $keyword, int $perPage = 10): LengthAwarePaginator
    {
        return InstructorRequest::query()
            ->with('user:id,name,email,avatar,role,created_at')
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($keyword !== '', fn ($q) => $q->whereHas('user', fn ($u) => $u
                ->where('name', 'like', '%'.$keyword.'%')
                ->orWhere('email', 'like', '%'.$keyword.'%')))
            ->orderByRaw("case when status = 'pending' then 0 else 1 end")
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function countByStatus(): SupportCollection
    {
        return InstructorRequest::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
    }
}
