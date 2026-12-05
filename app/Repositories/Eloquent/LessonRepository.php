<?php

namespace App\Repositories\Eloquent;

use App\Models\Lesson;
use App\Repositories\Contracts\LessonRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class LessonRepository extends BaseRepository implements LessonRepositoryInterface
{
    protected function model(): string
    {
        return Lesson::class;
    }

    /* ---------------- AI: tóm tắt bài học ---------------- */

    public function saveAiSummary(Lesson $lesson, array $summary): void
    {
        $lesson->forceFill(['ai_summary' => $summary])->saveQuietly();
    }

    public function refresh(Lesson $lesson): Lesson
    {
        return $lesson->refresh();
    }

    /* ---------------- Giảng viên: builder giáo trình ---------------- */

    public function forSection(int $sectionId): Collection
    {
        return Lesson::where('section_id', $sectionId)->get();
    }

    public function maxSortOrderInSection(int $sectionId): int
    {
        return (int) Lesson::where('section_id', $sectionId)->max('sort_order');
    }

    public function save(Lesson $lesson): Lesson
    {
        $lesson->save();

        return $lesson;
    }

    public function idsInSections(array $sectionIds): SupportCollection
    {
        return Lesson::whereIn('section_id', $sectionIds)->pluck('id');
    }

    public function moveTo(int $lessonId, int $sectionId, int $sortOrder): void
    {
        Lesson::whereKey($lessonId)->update(['section_id' => $sectionId, 'sort_order' => $sortOrder]);
    }

    public function contentLessonsInSection(int $sectionId): Collection
    {
        return Lesson::where('section_id', $sectionId)
            ->where('type', '!=', 'quiz')
            ->orderBy('sort_order')
            ->get(['title', 'content', 'transcript']);
    }
}
