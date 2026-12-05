<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Instructor\CurriculumReorderRequest;
use App\Http\Requests\Instructor\LessonRequest;
use App\Http\Requests\Instructor\ManageLessonRequest;
use App\Http\Requests\Instructor\ManageSectionRequest;
use App\Http\Requests\Instructor\SectionRequest;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Section;
use App\Services\Instructor\CurriculumService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

/**
 * Bước 3 wizard: dựng giáo trình (chương / bài học), kéo thả sắp xếp bằng SortableJS.
 */
class CurriculumController extends Controller
{
    public function __construct(private readonly CurriculumService $curriculum) {}

    /* ---------------- Chương ---------------- */

    public function storeSection(SectionRequest $request, Course $course): RedirectResponse
    {
        $this->curriculum->createSection($course, $request->validated('title'));

        return $this->back($course, 'Đã thêm chương mới.');
    }

    public function updateSection(SectionRequest $request, Course $course, Section $section): RedirectResponse
    {
        $this->curriculum->renameSection($section, $request->validated('title'));

        return $this->back($course, 'Đã đổi tên chương.');
    }

    public function destroySection(ManageSectionRequest $request, Course $course, Section $section): RedirectResponse
    {
        $this->curriculum->deleteSection($section);

        return $this->back($course, 'Đã xoá chương "'.$section->title.'".');
    }

    /* ---------------- Bài học ---------------- */

    public function storeLesson(LessonRequest $request, Course $course): RedirectResponse
    {
        $lesson = $this->curriculum->createLesson($course, $request->validated(), $request->videoFile(), $request->attachmentFile());

        if ($lesson->type === 'quiz') {
            return redirect()->route('instructor.quiz.edit', [$course, $lesson])
                ->with('success', 'Đã tạo bài trắc nghiệm. Hãy thêm câu hỏi cho bài này.');
        }

        return $this->back($course, 'Đã thêm bài học "'.$lesson->title.'".');
    }

    public function updateLesson(LessonRequest $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->curriculum->updateLesson($lesson, $request->validated(), $request->videoFile(), $request->attachmentFile());

        return $this->back($course, 'Đã cập nhật bài học.');
    }

    public function destroyLesson(ManageLessonRequest $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->curriculum->deleteLesson($lesson);

        return $this->back($course, 'Đã xoá bài học "'.$lesson->title.'".');
    }

    /** Lưu thứ tự sau khi kéo thả (AJAX) */
    public function reorder(CurriculumReorderRequest $request, Course $course): JsonResponse
    {
        $this->curriculum->reorder($course, $request->validated('sections'));

        return response()->json(['message' => 'Đã lưu thứ tự giáo trình.']);
    }

    private function back(Course $course, string $message): RedirectResponse
    {
        return redirect()->route('instructor.courses.edit', [$course, 3])->with('success', $message);
    }
}
