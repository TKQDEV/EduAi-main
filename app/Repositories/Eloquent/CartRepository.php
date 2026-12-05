<?php

namespace App\Repositories\Eloquent;

use App\Models\Cart;
use App\Models\Course;
use App\Models\User;
use App\Repositories\Contracts\CartRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CartRepository extends BaseRepository implements CartRepositoryInterface
{
    protected function model(): string
    {
        return Cart::class;
    }

    /** Khoá học đã có trong giỏ của người dùng chưa (trang chi tiết khoá học) */
    public function userHasCourse(User $user, Course $course): bool
    {
        return $user->cartItems()->where('course_id', $course->id)->exists();
    }

    public function coursesFor(User $user): Collection
    {
        return Course::query()
            ->whereIn('id', $user->cartItems()->select('course_id'))
            ->with('instructor:id,name')
            ->get();
    }

    public function courseIdsFor(User $user): array
    {
        return $user->cartItems()->pluck('course_id')->all();
    }

    public function add(User $user, int $courseId): Cart
    {
        return $user->cartItems()->firstOrCreate(['course_id' => $courseId]);
    }

    public function remove(User $user, int $courseId): void
    {
        $user->cartItems()->where('course_id', $courseId)->delete();
    }

    public function removeMany(User $user, iterable $courseIds): void
    {
        $user->cartItems()->whereIn('course_id', $courseIds)->delete();
    }

    public function countFor(User $user): int
    {
        return $user->cartItems()->count();
    }
}
