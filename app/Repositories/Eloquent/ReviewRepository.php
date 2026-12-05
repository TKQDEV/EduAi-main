<?php

namespace App\Repositories\Eloquent;

use App\Models\Course;
use App\Models\Review;
use App\Models\User;
use App\Repositories\Contracts\ReviewRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class ReviewRepository extends BaseRepository implements ReviewRepositoryInterface
{
    protected function model(): string
    {
        return Review::class;
    }

    /* ---------------- Học viên đánh giá + kiểm duyệt AI ---------------- */

    public function saveForUserAndCourse(User $user, Course $course, array $attributes): Review
    {
        return Review::updateOrCreate(['user_id' => $user->id, 'course_id' => $course->id], $attributes);
    }

    public function saveModeration(Review $review, array $attributes): void
    {
        $review->forceFill($attributes)->saveQuietly();
    }

    public function latestUnmoderated(int $limit): Collection
    {
        return Review::whereNull('moderated_at')->latest()->take($limit)->get();
    }

    /* ---------------- Frontend ---------------- */

    public function latestTestimonials(int $limit): Collection
    {
        return Review::visible()->where('rating', 5)->whereNotNull('comment')
            ->with(['user:id,name,avatar', 'course:id,title,slug'])
            ->latest()->take($limit)->get();
    }

    public function latestVisibleForCourse(Course $course, int $limit): Collection
    {
        return $course->visibleReviews()->with('user:id,name,avatar')->latest()->take($limit)->get();
    }

    public function findForUserAndCourse(User $user, Course $course): ?Review
    {
        return $user->reviews()->where('course_id', $course->id)->first();
    }

    /* ---------------- Admin ---------------- */

    public function paginateForAdmin(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $keyword = $filters['q'] ?? '';

        return Review::query()
            ->with(['user:id,name,email,avatar', 'course:id,title,slug'])
            ->when(isset($filters['hidden']), fn ($q) => $q->where('is_hidden', $filters['hidden']))
            ->when($filters['rating'] ?? null, fn ($q, $rating) => $q->where('rating', $rating))
            ->when($keyword, fn ($q) => $q->where(fn ($w) => $w->where('comment', 'like', "%{$keyword}%")
                ->orWhereHas('course', fn ($c) => $c->where('title', 'like', "%{$keyword}%"))
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$keyword}%"))))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function countHidden(): int
    {
        return Review::where('is_hidden', true)->count();
    }

    public function countFlaggedVisible(): int
    {
        return Review::where('is_flagged', true)->where('is_hidden', false)->count();
    }

    public function flaggedVisible(int $limit): Collection
    {
        return Review::where('is_flagged', true)->where('is_hidden', false)
            ->with(['user:id,name,avatar', 'course:id,title,slug'])->latest()->take($limit)->get();
    }

    public function sentimentCounts(): SupportCollection
    {
        return Review::whereNotNull('sentiment')->selectRaw('sentiment, COUNT(*) as total')->groupBy('sentiment')->pluck('total', 'sentiment');
    }

    public function countUnmoderated(): int
    {
        return Review::whereNull('moderated_at')->count();
    }

    /* ---------------- Giảng viên ---------------- */

    public function paginateVisibleForCourses(array $courseIds, ?int $rating, int $perPage): LengthAwarePaginator
    {
        return Review::visible()->whereIn('course_id', $courseIds)
            ->with(['user:id,name,avatar', 'course:id,title,slug'])
            ->when($rating, fn ($q) => $q->where('rating', $rating))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function visibleRatingDistribution(array $courseIds): SupportCollection
    {
        return Review::visible()->whereIn('course_id', $courseIds)
            ->selectRaw('rating, count(*) as total')->groupBy('rating')->pluck('total', 'rating');
    }

    public function visibleAverageRating(array $courseIds): float
    {
        return (float) Review::visible()->whereIn('course_id', $courseIds)->avg('rating');
    }
}
