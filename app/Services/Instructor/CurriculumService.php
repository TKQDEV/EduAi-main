<?php

namespace App\Services\Instructor;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use App\Repositories\Contracts\LessonRepositoryInterface;
use App\Repositories\Contracts\QuizRepositoryInterface;
use App\Repositories\Contracts\SectionRepositoryInterface;
use App\Services\CourseManagementService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Bước 3 wizard: dựng giáo trình (chương / bài học), sắp xếp kéo thả, quản lý file video / tài liệu.
 */
class CurriculumService
{
    public function __construct(
        private readonly SectionRepositoryInterface $sections,
        private readonly LessonRepositoryInterface $lessons,
        private readonly QuizRepositoryInterface $quizzes,
        private readonly CourseManagementService $manager,
    ) {}

    /* ---------------- Chương ---------------- */

    public function createSection(Course $course, string $title): Section
    {
        return $this->sections->createForCourse($course, [
            'title' => $title,
            'sort_order' => $this->sections->maxSortOrderForCourse($course) + 1,
        ]);
    }

    public function renameSection(Section $section, string $title): Section
    {
        /** @var Section */
        return $this->sections->update($section, ['title' => $title]);
    }

    /** Xoá chương cùng file video / tài liệu của các bài trong chương */
    public function deleteSection(Section $section): void
    {
        foreach ($this->lessons->forSection($section->id) as $lesson) {
            $this->deleteLessonFiles($lesson);
        }

        $this->sections->delete($section);
    }

    /* ---------------- Bài học ---------------- */

    /**
     * Thêm bài vào cuối chương.
     *
     * @param  array<string, mixed>  $data
     */
    public function createLesson(Course $course, array $data, ?UploadedFile $videoFile, ?UploadedFile $attachment): Lesson
    {
        $section = $this->sections->findForCourse($course, (int) $data['section_id']);

        $lesson = new Lesson(['sort_order' => $this->lessons->maxSortOrderInSection($section->id) + 1]);
        $lesson->section()->associate($section);

        $this->fillLesson($lesson, $data, $videoFile, $attachment);

        return $lesson;
    }

    /** @param  array<string, mixed>  $data */
    public function updateLesson(Lesson $lesson, array $data, ?UploadedFile $videoFile, ?UploadedFile $attachment): Lesson
    {
        $this->fillLesson($lesson, $data, $videoFile, $attachment);

        return $lesson;
    }

    public function deleteLesson(Lesson $lesson): void
    {
        $this->deleteLessonFiles($lesson);
        $this->lessons->delete($lesson);
    }

    /**
     * Lưu thứ tự sau khi kéo thả. Phải gửi đủ và đúng các chương/bài của chính khoá này.
     *
     * @param  list<array{id: int, lessons: list<int>}>  $sections
     *
     * @throws ValidationException
     */
    public function reorder(Course $course, array $sections): void
    {
        $sectionIds = $this->sections->idsForCourse($course);
        $lessonIds = $this->lessons->idsInSections($sectionIds->all());
        $givenSections = collect($sections)->pluck('id');
        $givenLessons = collect($sections)->pluck('lessons')->flatten();

        if ($givenSections->sort()->values()->all() !== $sectionIds->sort()->values()->all()
            || $givenLessons->sort()->values()->all() !== $lessonIds->sort()->values()->all()) {
            throw ValidationException::withMessages(['sections' => 'Dữ liệu sắp xếp không khớp với giáo trình hiện tại. Vui lòng tải lại trang.']);
        }

        DB::transaction(function () use ($sections) {
            foreach ($sections as $sIndex => $item) {
                $this->sections->updateSortOrder($item['id'], $sIndex + 1);
                foreach ($item['lessons'] as $lIndex => $lessonId) {
                    $this->lessons->moveTo($lessonId, $item['id'], $lIndex + 1);
                }
            }
        });
    }

    /* ---------------- Nội bộ ---------------- */

    /** @param  array<string, mixed>  $data */
    private function fillLesson(Lesson $lesson, array $data, ?UploadedFile $videoFile, ?UploadedFile $attachment): void
    {
        DB::transaction(function () use ($lesson, $data, $videoFile, $attachment) {
            if (! empty($data['section_id']) && $lesson->exists) {
                // Cho phép chuyển bài sang chương khác qua form
                $lesson->section_id = $data['section_id'];
            }

            $lesson->fill([
                'title' => $data['title'],
                'type' => $data['type'],
                'is_preview' => $data['is_preview'],
                'content' => $data['content'] ?? null,
                'transcript' => $data['type'] === 'video' ? ($data['transcript'] ?? null) : null,
                'duration' => (int) round(($data['duration_minutes'] ?? 0) * 60),
            ]);

            if ($data['type'] === 'video') {
                $this->fillVideo($lesson, $data, $videoFile);
            } else {
                if ($lesson->video_source === 'upload') {
                    $this->manager->deleteFile($lesson->video_url);
                }
                $lesson->video_source = null;
                $lesson->video_url = null;
            }

            if (filter_var($data['remove_attachment'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                $this->manager->deleteFile($lesson->attachment);
                $lesson->attachment = null;
            }
            if ($attachment) {
                $lesson->attachment = $this->manager->storeFile($attachment, 'lessons/attachments', $lesson->attachment);
            }

            $this->lessons->save($lesson);

            if ($data['type'] === 'quiz') {
                $this->quizzes->upsertForLesson($lesson, [
                    'pass_score' => $data['pass_score'],
                    'time_limit' => $data['time_limit'] ?? null,
                ]);
            }
        });
    }

    /** @param  array<string, mixed>  $data */
    private function fillVideo(Lesson $lesson, array $data, ?UploadedFile $videoFile): void
    {
        if ($data['video_source'] === 'youtube') {
            if ($lesson->video_source === 'upload') {
                $this->manager->deleteFile($lesson->video_url);
            }
            $lesson->video_source = 'youtube';
            $lesson->video_url = Lesson::youtubeId($data['video_url']);

            return;
        }

        if ($videoFile) {
            $old = $lesson->video_source === 'upload' ? $lesson->video_url : null;
            $lesson->video_url = $this->manager->storeFile($videoFile, 'lessons/videos', $old);
            $lesson->video_source = 'upload';
        }
    }

    private function deleteLessonFiles(Lesson $lesson): void
    {
        if ($lesson->video_source === 'upload') {
            $this->manager->deleteFile($lesson->video_url);
        }
        $this->manager->deleteFile($lesson->attachment);
    }
}
