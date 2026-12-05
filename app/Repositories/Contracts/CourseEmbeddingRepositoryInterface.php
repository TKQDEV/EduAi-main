<?php

namespace App\Repositories\Contracts;

use App\Models\Course;
use App\Models\CourseEmbedding;

/**
 * Truy vấn dữ liệu CourseEmbedding.
 */
interface CourseEmbeddingRepositoryInterface extends BaseRepositoryInterface
{
    /** Khoá đã có embedding ứng với nội dung (hash) này chưa */
    public function existsForCourseWithHash(Course $course, string $hash): bool;

    /**
     * Tạo / cập nhật embedding của khoá.
     *
     * @param  array<int, float>  $vector
     */
    public function saveForCourse(Course $course, array $vector, string $hash): CourseEmbedding;

    /**
     * Vector của mọi khoá chưa bị xoá (kèm cờ đã xuất bản).
     *
     * @return array<int, array{id: int, published: bool, vector: array<int, float>}>
     */
    public function vectorsOfActiveCourses(): array;

    //
}
