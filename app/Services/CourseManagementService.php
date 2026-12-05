<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Lesson;
use App\Notifications\CourseSubmittedNotification;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

/**
 * Nghiệp vụ quản lý khoá học của giảng viên: lưu file, kiểm tra điều kiện gửi duyệt.
 */
class CourseManagementService
{
    /** Số bài học tối thiểu để được gửi duyệt */
    public const MIN_LESSONS = 3;

    public function __construct(
        private readonly CourseRepositoryInterface $courses,
        private readonly UserRepositoryInterface $users,
    ) {}

    /**
     * Danh sách điều kiện gửi duyệt (hiển thị ở bước 4 của wizard).
     *
     * @return list<array{label: string, ok: bool, step: int}>
     */
    public function checklist(Course $course): array
    {
        $this->courses->loadCurriculumWithQuestions($course);
        $lessons = $course->sections->flatMap->lessons;
        $emptyQuizzes = $lessons->where('type', 'quiz')->filter(fn (Lesson $l) => ! $l->quiz || $l->quiz->questions->isEmpty());
        $emptyVideos = $lessons->where('type', 'video')->filter(fn (Lesson $l) => ! $l->video_url);

        return [
            ['label' => 'Có ảnh bìa khoá học', 'ok' => (bool) $course->thumbnail, 'step' => 1],
            ['label' => 'Có mô tả ngắn và danh mục', 'ok' => $course->short_description && $course->category_id, 'step' => 1],
            ['label' => 'Có mô tả chi tiết (tối thiểu 50 ký tự)', 'ok' => mb_strlen(strip_tags((string) $course->description)) >= 50, 'step' => 2],
            ['label' => 'Có ít nhất 3 mục "Bạn sẽ học được gì"', 'ok' => count($course->what_you_learn ?? []) >= 3, 'step' => 2],
            ['label' => 'Có ít nhất '.self::MIN_LESSONS.' bài học', 'ok' => $lessons->count() >= self::MIN_LESSONS, 'step' => 3],
            ['label' => 'Mọi bài video đều có video', 'ok' => $emptyVideos->isEmpty(), 'step' => 3],
            ['label' => 'Mọi bài trắc nghiệm đều có câu hỏi', 'ok' => $emptyQuizzes->isEmpty(), 'step' => 3],
        ];
    }

    public function isReady(Course $course): bool
    {
        return collect($this->checklist($course))->every('ok');
    }

    /**
     * Gửi khoá học cho admin duyệt.
     *
     * @throws ValidationException
     */
    public function submit(Course $course): void
    {
        if (! $this->isReady($course)) {
            throw ValidationException::withMessages(['submit' => 'Khoá học chưa đủ điều kiện gửi duyệt, vui lòng hoàn thiện các mục còn thiếu.']);
        }

        $this->courses->forceUpdate($course, ['status' => Course::STATUS_PENDING, 'reject_reason' => null]);

        Notification::send($this->users->admins(), new CourseSubmittedNotification($course));
    }

    /** Rút khoá học đang chờ duyệt về bản nháp để tiếp tục chỉnh sửa */
    public function withdraw(Course $course): void
    {
        if ($course->status === Course::STATUS_PENDING) {
            $this->courses->forceUpdate($course, ['status' => Course::STATUS_DRAFT]);
        }
    }

    /** Lưu file vào disk public, xoá file cũ (bỏ qua link ngoài http) */
    public function storeFile(UploadedFile $file, string $folder, ?string $old = null): string
    {
        $this->deleteFile($old);

        return $file->store($folder, 'public');
    }

    public function deleteFile(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http')) {
            Storage::disk('public')->delete($path);
        }
    }
}
