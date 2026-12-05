<?php

namespace App\Repositories\Eloquent;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use App\Repositories\Contracts\LessonProgressRepositoryInterface;

class LessonProgressRepository extends BaseRepository implements LessonProgressRepositoryInterface
{
    protected function model(): string
    {
        return LessonProgress::class;
    }

    public function firstOrNewFor(User $user, Lesson $lesson): LessonProgress
    {
        return LessonProgress::firstOrNew(['user_id' => $user->id, 'lesson_id' => $lesson->id]);
    }

    public function save(LessonProgress $progress): LessonProgress
    {
        $progress->save();

        return $progress;
    }

    public function savePosition(User $user, Lesson $lesson, int $seconds): LessonProgress
    {
        return LessonProgress::updateOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['last_position' => $seconds],
        );
    }

    public function lastPosition(User $user, Lesson $lesson): int
    {
        return (int) LessonProgress::where('user_id', $user->id)->where('lesson_id', $lesson->id)->value('last_position');
    }

    public function countCompleted(User $user, array $lessonIds): int
    {
        return LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', $lessonIds)
            ->where('is_completed', true)
            ->count();
    }

    public function completedLessonIdsInCourse(User $user, Course $course): array
    {
        return LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', $course->lessons()->select('lessons.id'))
            ->where('is_completed', true)
            ->pluck('lesson_id')
            ->all();
    }
}
