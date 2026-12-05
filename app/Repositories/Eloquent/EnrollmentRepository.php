<?php

namespace App\Repositories\Eloquent;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\User;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class EnrollmentRepository extends BaseRepository implements EnrollmentRepositoryInterface
{
    protected function model(): string
    {
        return Enrollment::class;
    }

    public function findForUserAndCourse(User $user, Course $course): ?Enrollment
    {
        return Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->first();
    }

    public function courseIdsForUser(User $user): array
    {
        return Enrollment::where('user_id', $user->id)->pluck('course_id')->all();
    }

    public function firstOrCreateFor(User $user, Course $course, ?Order $order = null): Enrollment
    {
        return Enrollment::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['order_id' => $order?->id],
        );
    }

    public function isEnrolled(User $user, int $courseId): bool
    {
        return $user->enrollments()->where('course_id', $courseId)->exists();
    }

    public function enrolledCourseIds(User $user, iterable $courseIds): array
    {
        return $user->enrollments()->whereIn('course_id', $courseIds)->pluck('course_id')->all();
    }

    public function countInProgress(User $user): int
    {
        return $user->enrollments()->inProgress()->count();
    }

    public function countCompleted(User $user): int
    {
        return $user->enrollments()->completed()->count();
    }

    public function paginateForMyCourses(User $user, bool $completed, ?string $search, int $perPage = 12): LengthAwarePaginator
    {
        // Sắp xếp theo lần học gần nhất (enrollments.updated_at đổi khi mở bài học)
        return $user->enrollments()
            ->{$completed ? 'completed' : 'inProgress'}()
            ->whereHas('course', fn ($q) => $q->withTrashed()->when($search, fn ($q) => $q->search($search)))
            ->with(['course' => fn ($q) => $q->withTrashed()->with('instructor:id,name'), 'lastLesson:id,title'])
            ->latest('updated_at')
            ->paginate($perPage)->withQueryString();
    }

    /* ---------------- Admin ---------------- */

    public function countCreatedBetween(CarbonInterface $from, ?CarbonInterface $to = null): int
    {
        return $to
            ? Enrollment::whereBetween('created_at', [$from, $to])->count()
            : Enrollment::where('created_at', '>=', $from)->count();
    }

    public function deleteByOrder(Order $order): void
    {
        Enrollment::where('order_id', $order->id)->get()->each->delete();
    }

    public function latestForUser(User $user, int $limit): Collection
    {
        return $user->enrollments()->with('course:id,title,slug')->latest()->take($limit)->get();
    }

    /* ---------------- Giảng viên ---------------- */

    public function paginateForCourses(array $courseIds, ?string $keyword, string $progress, int $perPage): LengthAwarePaginator
    {
        return Enrollment::query()
            ->whereIn('course_id', $courseIds)
            ->with(['user:id,name,email,avatar', 'course:id,title,slug', 'lastLesson:id,title'])
            ->when($keyword, fn ($q) => $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$keyword}%")->orWhere('email', 'like', "%{$keyword}%")))
            ->when($progress === 'completed', fn ($q) => $q->whereNotNull('completed_at'))
            ->when($progress === 'learning', fn ($q) => $q->whereNull('completed_at')->where('progress_percent', '>', 0))
            ->when($progress === 'not_started', fn ($q) => $q->where('progress_percent', 0))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function progressStatsForCourses(array $courseIds): array
    {
        $base = Enrollment::whereIn('course_id', $courseIds);

        return [
            'total' => (clone $base)->count(),
            'completed' => (clone $base)->whereNotNull('completed_at')->count(),
            'avg' => (int) round((clone $base)->avg('progress_percent') ?? 0),
        ];
    }

    public function countForCoursesCreatedBetween(array $courseIds, CarbonInterface $from, ?CarbonInterface $to = null): int
    {
        $query = Enrollment::whereIn('course_id', $courseIds);

        return $to
            ? $query->whereBetween('created_at', [$from, $to])->count()
            : $query->where('created_at', '>=', $from)->count();
    }

    public function distinctStudentsForCourses(array $courseIds): int
    {
        return Enrollment::whereIn('course_id', $courseIds)->distinct()->count('user_id');
    }
}
