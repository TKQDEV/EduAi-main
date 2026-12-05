<?php

namespace App\Repositories\Contracts;

use App\Models\Lesson;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

/**
 * Truy vấn dữ liệu Lesson.
 */
interface LessonRepositoryInterface extends BaseRepositoryInterface
{
    /* ---------------- AI: tóm tắt bài học ---------------- */

    /**
     * Lưu tóm tắt AI của bài (không bắn sự kiện model).
     *
     * @param  array<string, mixed>  $summary
     */
    public function saveAiSummary(Lesson $lesson, array $summary): void;

    /** Đọc lại bài học từ CSDL */
    public function refresh(Lesson $lesson): Lesson;

    //

    /* ---------------- Giảng viên: builder giáo trình ---------------- */

    /**
     * Các bài của một chương.
     *
     * @return Collection<int, Lesson>
     */
    public function forSection(int $sectionId): Collection;

    /** sort_order lớn nhất trong chương (0 khi chưa có bài) */
    public function maxSortOrderInSection(int $sectionId): int;

    /** Lưu bài (tạo mới hoặc cập nhật các thuộc tính đã gán trên model) */
    public function save(Lesson $lesson): Lesson;

    /**
     * @param  array<int, int>  $sectionIds
     * @return SupportCollection<int, int>
     */
    public function idsInSections(array $sectionIds): SupportCollection;

    /** Chuyển bài sang chương / vị trí mới (kéo thả) */
    public function moveTo(int $lessonId, int $sectionId, int $sortOrder): void;

    /**
     * Bài video / tài liệu (không phải trắc nghiệm) của chương theo thứ tự: title, content, transcript.
     *
     * @return Collection<int, Lesson>
     */
    public function contentLessonsInSection(int $sectionId): Collection;
}
