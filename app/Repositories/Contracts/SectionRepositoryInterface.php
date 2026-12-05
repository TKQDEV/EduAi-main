<?php

namespace App\Repositories\Contracts;

use App\Models\Course;
use App\Models\Section;
use Illuminate\Support\Collection;

/**
 * Truy vấn dữ liệu Section.
 */
interface SectionRepositoryInterface extends BaseRepositoryInterface
{
    /* ---------------- Giảng viên: builder giáo trình ---------------- */

    /** @param  array<string, mixed>  $attributes */
    public function createForCourse(Course $course, array $attributes): Section;

    /** sort_order lớn nhất trong khoá (0 khi chưa có chương) */
    public function maxSortOrderForCourse(Course $course): int;

    /** Chương thuộc khoá, không có thì 404 */
    public function findForCourse(Course $course, int $id): Section;

    /** @return Collection<int, int> */
    public function idsForCourse(Course $course): Collection;

    public function updateSortOrder(int $id, int $sortOrder): void;
}
