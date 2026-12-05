<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Instructor\QuestionReorderRequest;
use App\Http\Requests\Instructor\QuestionRequest;
use App\Http\Requests\Instructor\QuizLessonRequest;
use App\Http\Requests\Instructor\QuizViewRequest;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Question;
use App\Services\Instructor\QuizEditorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Soạn câu hỏi cho bài trắc nghiệm: mỗi câu 2–6 đáp án, đúng một đáp án đúng.
 */
class QuizEditorController extends Controller
{
    public function __construct(private readonly QuizEditorService $editor) {}

    public function edit(QuizViewRequest $request, Course $course, Lesson $lesson): View
    {
        return view('instructor.courses.quiz', [
            'course' => $course,
            'lesson' => $lesson,
            'readonly' => ! $course->isEditable(),
            ...$this->editor->editorData($lesson),
        ]);
    }

    public function store(QuestionRequest $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $this->editor->addQuestion(
            $lesson, $request->validated('content'), $request->validated('explanation'), $request->validated('answers'), $request->integer('correct'),
        );

        return $this->back($course, $lesson, 'Đã thêm câu hỏi.');
    }

    public function update(QuestionRequest $request, Course $course, Lesson $lesson, Question $question): RedirectResponse
    {
        $this->editor->updateQuestion(
            $question, $request->validated('content'), $request->validated('explanation'), $request->validated('answers'), $request->integer('correct'),
        );

        return $this->back($course, $lesson, 'Đã cập nhật câu hỏi.');
    }

    public function destroy(QuizLessonRequest $request, Course $course, Lesson $lesson, Question $question): RedirectResponse
    {
        $this->editor->deleteQuestion($question);

        return $this->back($course, $lesson, 'Đã xoá câu hỏi.');
    }

    /** Kéo thả sắp xếp câu hỏi (AJAX) */
    public function reorder(QuestionReorderRequest $request, Course $course, Lesson $lesson): JsonResponse
    {
        $this->editor->reorder($lesson, $request->validated('ids'));

        return response()->json(['message' => 'Đã lưu thứ tự câu hỏi.']);
    }

    private function back(Course $course, Lesson $lesson, string $message): RedirectResponse
    {
        return redirect()->route('instructor.quiz.edit', [$course, $lesson])->with('success', $message);
    }
}
