<?php

namespace App\Repositories\Eloquent;

use App\Models\Course;
use App\Models\Section;
use App\Repositories\Contracts\SectionRepositoryInterface;
use Illuminate\Support\Collection;

class SectionRepository extends BaseRepository implements SectionRepositoryInterface
{
    protected function model(): string
    {
        return Section::class;
    }

    /* ---------------- Giảng viên: builder giáo trình ---------------- */

    public function createForCourse(Course $course, array $attributes): Section
    {
        return $course->sections()->create($attributes);
    }

    public function maxSortOrderForCourse(Course $course): int
    {
        return (int) $course->sections()->max('sort_order');
    }

    public function findForCourse(Course $course, int $id): Section
    {
        return $course->sections()->findOrFail($id);
    }

    public function idsForCourse(Course $course): Collection
    {
        return $course->sections()->pluck('id');
    }

    public function updateSortOrder(int $id, int $sortOrder): void
    {
        Section::whereKey($id)->update(['sort_order' => $sortOrder]);
    }
}
