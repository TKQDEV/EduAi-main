<?php

namespace App\Repositories\Eloquent;

use App\Models\Course;
use App\Models\User;
use App\Models\Wishlist;
use App\Repositories\Contracts\WishlistRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class WishlistRepository extends BaseRepository implements WishlistRepositoryInterface
{
    protected function model(): string
    {
        return Wishlist::class;
    }

    public function findFor(User $user, int $courseId): ?Wishlist
    {
        return $user->wishlistItems()->where('course_id', $courseId)->first();
    }

    public function add(User $user, int $courseId): Wishlist
    {
        return $user->wishlistItems()->firstOrCreate(['course_id' => $courseId]);
    }

    public function remove(User $user, int $courseId): void
    {
        $user->wishlistItems()->where('course_id', $courseId)->delete();
    }

    public function countFor(User $user): int
    {
        return $user->wishlistItems()->count();
    }

    public function paginateCourses(User $user, int $perPage = 12): LengthAwarePaginator
    {
        return Course::query()
            ->join('wishlists', 'wishlists.course_id', '=', 'courses.id')
            ->where('wishlists.user_id', $user->id)
            ->published()
            ->with('instructor:id,name')
            ->orderByDesc('wishlists.created_at')
            ->select('courses.*')
            ->paginate($perPage);
    }

    public function searchCourses(User $user, ?string $search, int $perPage = 12): LengthAwarePaginator
    {
        return Course::query()
            ->whereIn('id', $user->wishlistItems()->select('course_id'))
            ->published()
            ->when($search, fn ($q) => $q->search($search))
            ->with('instructor:id,name')
            ->latest('id')
            ->paginate($perPage)->withQueryString();
    }
}
