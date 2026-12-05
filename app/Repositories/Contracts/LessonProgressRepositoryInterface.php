<?php

namespace App\Repositories\Contracts;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;

/**
 * Truy vấn dữ liệu LessonProgress.
 */
interface LessonProgressRepositoryInterface extends BaseRepositoryInterface
{
    /** Tiến độ của người dùng ở bài học (bản ghi mới chưa lưu nếu chưa có) */
    public function firstOrNewFor(User $user, Lesson $lesson): LessonProgress;

    public function save(LessonProgress $progress): LessonProgress;

    /** Lưu vị trí đang xem video (giây) */
    public function savePosition(User $user, Lesson $lesson, int $seconds): LessonProgress;

    /** Vị trí xem gần nhất (giây), 0 nếu chưa có */
    public function lastPosition(User $user, Lesson $lesson): int;

    /**
     * Số bài đã hoàn thành trong danh sách bài.
     *
     * @param  array<int, int>  $lessonIds
     */
    public function countCompleted(User $user, array $lessonIds): int;

    /**
     * ID các bài đã hoàn thành của học viên trong khoá.
     *
     * @return array<int, int>
     */
    public function completedLessonIdsInCourse(User $user, Course $course): array;

    //
}
