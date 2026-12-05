<?php

namespace App\Repositories\Eloquent;

use App\Models\Course;
use App\Models\CourseEmbedding;
use App\Repositories\Contracts\CourseEmbeddingRepositoryInterface;

class CourseEmbeddingRepository extends BaseRepository implements CourseEmbeddingRepositoryInterface
{
    protected function model(): string
    {
        return CourseEmbedding::class;
    }

    public function existsForCourseWithHash(Course $course, string $hash): bool
    {
        return CourseEmbedding::where('course_id', $course->id)->where('content_hash', $hash)->exists();
    }

    public function saveForCourse(Course $course, array $vector, string $hash): CourseEmbedding
    {
        return CourseEmbedding::updateOrCreate(['course_id' => $course->id], ['vector' => $vector, 'content_hash' => $hash]);
    }

    public function vectorsOfActiveCourses(): array
    {
        return CourseEmbedding::query()
            ->join('courses', 'courses.id', '=', 'course_embeddings.course_id')
            ->whereNull('courses.deleted_at')
            ->get(['course_embeddings.course_id', 'course_embeddings.vector', 'courses.status'])
            ->map(fn ($row) => ['id' => $row->course_id, 'published' => $row->status === 'published', 'vector' => $row->vector])
            ->all();
    }
}
