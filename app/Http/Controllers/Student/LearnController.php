<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\CompleteLessonRequest;
use App\Http\Requests\Student\LearnShowRequest;
use App\Http\Requests\Student\LessonAccessRequest;
use App\Http\Requests\Student\LessonPositionRequest;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\Student\LearningService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Trang học: video/tài liệu/quiz, giáo trình, tiến độ, ghi chú, hỏi đáp, tài liệu đính kèm.
 */
class LearnController extends Controller
{
    public function __construct(private readonly LearningService $learning) {}

    /** Không chỉ định bài -> chuyển tới bài đang học dở (hoặc bài đầu tiên chưa hoàn thành) */
    public function show(LearnShowRequest $request, Course $course, ?Lesson $lesson = null): View|RedirectResponse
    {
        $page = $this->learning->lessonPage($request->user(), $course, $lesson, $request->tab());

        if ($page instanceof Lesson) {
            return redirect()->route('learn.show', [$course, $page]);
        }

        return view('learning.show', $page);
    }

    /** Đánh dấu / bỏ đánh dấu hoàn thành (AJAX) */
    public function complete(CompleteLessonRequest $request, Course $course, Lesson $lesson): JsonResponse
    {
        $result = $this->learning->setCompleted($request->user(), $lesson, $request->completed());

        return response()->json([
            'lesson_id' => $lesson->id,
            'completed' => $result['completed'],
            'progress' => $result['progress'],
            'certificate_url' => $result['certificate'] ? route('certificates.show', $result['certificate']) : null,
        ]);
    }

    /** Lưu vị trí xem video, gửi mỗi 10 giây từ trình phát (AJAX / sendBeacon) */
    public function position(LessonPositionRequest $request, Course $course, Lesson $lesson): JsonResponse
    {
        $this->learning->savePosition($request->user(), $lesson, $request->integer('position'));

        return response()->json(['ok' => true]);
    }

    /** Tải tài liệu đính kèm (chỉ người được học mới tải được) */
    public function attachment(LessonAccessRequest $request, Course $course, Lesson $lesson): Response
    {
        return $this->learning->attachmentResponse($lesson);
    }
}
