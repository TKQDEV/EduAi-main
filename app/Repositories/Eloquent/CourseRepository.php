<?php

namespace App\Repositories\Eloquent;

use App\Models\Course;
use App\Models\User;
use App\Repositories\Contracts\CourseRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class CourseRepository extends BaseRepository implements CourseRepositoryInterface
{
    protected function model(): string
    {
        return Course::class;
    }

    /* ---------------- Học viên: trang học + AI ---------------- */

    public function loadLearningContent(Course $course): Course
    {
        return $course->load(['sections.lessons.quiz', 'instructor:id,name,avatar,headline']);
    }

    public function loadCurriculum(Course $course): Course
    {
        return $course->load('sections.lessons');
    }

    public function lessonIds(Course $course): array
    {
        return $course->lessons()->pluck('lessons.id')->all();
    }

    public function publishedByIds(array $ids): Collection
    {
        return Course::published()->whereIn('id', $ids)->with('instructor:id,name')->get();
    }

    public function searchPublishedForAdvisor(string $topic, array $semanticIds, array $words, ?string $level, ?int $maxPrice, int $limit): Collection
    {
        return Course::published()
            ->with('instructor:id,name')
            ->when($topic !== '', fn (Builder $query) => $query->where(function (Builder $q) use ($semanticIds, $words, $topic) {
                $q->whereIn('id', $semanticIds ?: [0])->orWhere(fn (Builder $k) => $k->search($topic));
                foreach ($words as $word) {
                    $q->orWhere('title', 'like', "%{$word}%");
                }
            }))
            ->when($level !== null, fn (Builder $query) => $query->whereIn('level', [$level, 'all']))
            ->when($maxPrice !== null, fn (Builder $query) => $query->where(fn (Builder $q) => $q->where('price', '<=', $maxPrice)->orWhere('sale_price', '<=', $maxPrice)))
            ->orderByDesc('students_count')
            ->take($limit)
            ->get();
    }

    /* ---------------- Frontend: danh sách / tìm kiếm ---------------- */

    public function paginatePublishedCatalog(array $criteria, int $perPage): LengthAwarePaginator
    {
        $query = Course::query()->published()->with('instructor:id,name');

        $keyword = $criteria['keyword'] ?? null;
        $semanticIds = $criteria['semantic_ids'] ?? [];

        if ($semanticIds) {
            // Khoá gần nghĩa (embedding) HOẶC khớp từ khoá
            $query->where(fn (Builder $q) => $q->whereIn('id', $semanticIds)->orWhere(fn (Builder $k) => $k->search($keyword)));

            if (! empty($criteria['rank_by_semantic'])) {
                $cases = collect($semanticIds)->map(fn ($id, $rank) => 'WHEN '.(int) $id.' THEN '.$rank)->implode(' ');
                $query->orderByRaw("CASE id {$cases} ELSE ".count($semanticIds).' END');
            }
        } else {
            $query->search($keyword);
        }

        if (isset($criteria['scope_category_ids'])) {
            $query->whereIn('category_id', $criteria['scope_category_ids']);
        }

        if (isset($criteria['category_ids'])) {
            $query->whereIn('category_id', $criteria['category_ids']);
        }

        match ($criteria['price'] ?? null) {
            'free' => $query->free(),
            'paid' => $query->paid(),
            default => null,
        };

        if (! empty($criteria['levels'])) {
            $query->whereIn('level', $criteria['levels']);
        }

        if (! empty($criteria['min_rating'])) {
            $query->where('rating_avg', '>=', (float) $criteria['min_rating']);
        }

        $this->applyCatalogSort($query, $criteria['sort'] ?? 'popular');

        return $query->paginate($perPage)->withQueryString();
    }

    private function applyCatalogSort(Builder $query, string $sort): void
    {
        // Giá thực tế = giá sale nếu có, ngược lại giá gốc
        $finalPrice = 'COALESCE(sale_price, price)';

        match ($sort) {
            'newest' => $query->latest('published_at'),
            'rating' => $query->orderByDesc('rating_avg')->orderByDesc('reviews_count'),
            'price_asc' => $query->orderByRaw("{$finalPrice} asc"),
            'price_desc' => $query->orderByRaw("{$finalPrice} desc"),
            default => $query->orderByDesc('students_count')->orderByDesc('rating_avg'),
        };

        $query->orderByDesc('id'); // thứ tự ổn định khi phân trang
    }

    public function publishedCountsByCategory(): SupportCollection
    {
        return Course::published()->selectRaw('category_id, COUNT(*) as total')
            ->groupBy('category_id')->pluck('total', 'category_id');
    }

    public function countPublished(): int
    {
        return Course::published()->count();
    }

    public function featuredPublished(array $columns, int $limit): Collection
    {
        return Course::published()->featured()->with('instructor:id,name')
            ->orderByDesc('students_count')->take($limit)->get($columns);
    }

    public function topPublishedInCategories(array $categoryIds, array $columns, int $limit): Collection
    {
        return Course::published()->whereIn('category_id', $categoryIds)
            ->with('instructor:id,name')
            ->orderByDesc('is_featured')->orderByDesc('students_count')
            ->take($limit)->get($columns);
    }

    /* ---------------- Frontend: chi tiết khoá học ---------------- */

    public function loadDetail(Course $course): Course
    {
        // Eager loading toàn bộ dữ liệu cần dùng -> tránh N+1 query
        return $course->load([
            'category.parent',
            'instructor' => fn ($q) => $q
                ->withCount(['courses' => fn ($c) => $c->published()])
                ->withSum(['courses as students_total' => fn ($c) => $c->published()], 'students_count')
                ->withSum(['courses as reviews_total' => fn ($c) => $c->published()], 'reviews_count')
                ->withAvg(['courses as rating' => fn ($c) => $c->published()->where('reviews_count', '>', 0)], 'rating_avg'),
            'sections.lessons:id,section_id,title,type,duration,is_preview,video_source,video_url,sort_order',
        ]);
    }

    public function relatedPublished(Course $course, int $limit): Collection
    {
        return Course::published()
            ->where('category_id', $course->category_id)
            ->whereKeyNot($course->id)
            ->with('instructor:id,name')
            ->orderByDesc('students_count')
            ->take($limit)->get();
    }

    /* ---------------- Frontend: hồ sơ giảng viên ---------------- */

    public function paginatePublishedByInstructor(User $instructor, int $perPage): LengthAwarePaginator
    {
        return $instructor->courses()->published()
            ->with('instructor:id,name')
            ->orderByDesc('students_count')
            ->paginate($perPage);
    }

    public function publishedStatsForInstructor(User $instructor): ?Course
    {
        return $instructor->courses()->published()
            ->selectRaw('COUNT(*) as courses, SUM(students_count) as students, SUM(reviews_count) as reviews')
            ->selectRaw('AVG(CASE WHEN reviews_count > 0 THEN rating_avg END) as rating')
            ->first();
    }

    /* ---------------- Admin ---------------- */

    public function paginateForAdmin(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return Course::query()
            ->with(['instructor:id,name,avatar', 'category:id,name'])
            ->search($filters['q'] ?? null)
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status', $status))
            ->when(isset($filters['category_ids']), fn ($q) => $q->whereIn('category_id', $filters['category_ids']))
            ->when($filters['featured'] ?? false, fn ($q) => $q->where('is_featured', true))
            // Khoá chờ duyệt lâu nhất lên đầu
            ->orderByRaw("case when status = 'pending' then 0 else 1 end")
            ->latest('updated_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function countByStatus(): SupportCollection
    {
        return Course::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
    }

    public function countPending(): int
    {
        return Course::where('status', Course::STATUS_PENDING)->count();
    }

    public function oldestPending(int $limit): Collection
    {
        return Course::where('status', Course::STATUS_PENDING)->with('instructor:id,name')->oldest('updated_at')->take($limit)->get();
    }

    public function loadForAdminReview(Course $course): Course
    {
        return $course->load([
            'instructor:id,name,email,avatar,headline',
            'category:id,name',
            'sections.lessons.quiz' => fn ($q) => $q->withCount('questions'),
        ])->loadCount(['enrollments', 'reviews']);
    }

    public function paidRevenue(Course $course): int
    {
        return (int) $course->orderItems()->whereHas('order', fn ($q) => $q->paid())->sum('price');
    }

    public function searchForAdmin(string $keyword, int $limit): Collection
    {
        return Course::search($keyword)->with('instructor:id,name')->take($limit)->get();
    }

    public function latestByInstructor(User $instructor, int $limit): Collection
    {
        return $instructor->courses()->latest()->take($limit)->get(['id', 'title', 'status', 'students_count', 'slug']);
    }

    /* ---------------- Khu vực giảng viên ---------------- */

    public function paginateForInstructor(int $instructorId, ?string $keyword, ?string $status, int $perPage): LengthAwarePaginator
    {
        return Course::where('instructor_id', $instructorId)
            ->with('category:id,name')
            ->search($keyword)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('updated_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function statusCountsForInstructor(int $instructorId): SupportCollection
    {
        return Course::where('instructor_id', $instructorId)
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
    }

    public function titlesByInstructor(int $instructorId): SupportCollection
    {
        return Course::where('instructor_id', $instructorId)->orderBy('title')->pluck('title', 'id');
    }

    public function idsByInstructor(int $instructorId): SupportCollection
    {
        return Course::where('instructor_id', $instructorId)->pluck('id');
    }

    public function topPublishedByStudents(int $instructorId, int $limit): Collection
    {
        return Course::where('instructor_id', $instructorId)->published()
            ->orderByDesc('students_count')->take($limit)
            ->get(['id', 'title', 'slug', 'thumbnail', 'students_count', 'rating_avg', 'reviews_count']);
    }

    public function needingAttention(int $instructorId, int $limit): Collection
    {
        return Course::where('instructor_id', $instructorId)
            ->whereIn('status', [Course::STATUS_REJECTED, Course::STATUS_DRAFT])
            ->latest('updated_at')->take($limit)->get(['id', 'title', 'status', 'reject_reason', 'updated_at']);
    }

    public function publishedCountByInstructor(int $instructorId): int
    {
        return Course::where('instructor_id', $instructorId)->published()->count();
    }

    public function ratedPublishedByInstructor(int $instructorId): Collection
    {
        return Course::where('instructor_id', $instructorId)->published()
            ->where('reviews_count', '>', 0)->get(['rating_avg', 'reviews_count']);
    }

    public function createForInstructor(int $instructorId, string $status, array $attributes): Course
    {
        $course = new Course($attributes);
        $course->instructor_id = $instructorId;
        $course->status = $status;
        $course->save();

        return $course;
    }

    public function forceUpdate(Course $course, array $attributes): Course
    {
        $course->forceFill($attributes)->save();

        return $course;
    }

    public function loadCurriculumWithQuizCounts(Course $course): Course
    {
        return $course->load(['sections.lessons.quiz' => fn ($q) => $q->withCount('questions')]);
    }

    public function loadCurriculumWithQuestions(Course $course): Course
    {
        return $course->loadMissing('sections.lessons.quiz.questions');
    }
}
