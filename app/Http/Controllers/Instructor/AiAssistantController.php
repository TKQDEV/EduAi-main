<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Instructor\AiCourseContentRequest;
use App\Http\Requests\Instructor\AiQuizGenerateRequest;
use App\Http\Requests\Instructor\AiQuizStoreRequest;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\Instructor\AiAssistantService;
use Illuminate\Http\JsonResponse;

/**
 * Công cụ AI cho giảng viên: sinh câu hỏi trắc nghiệm, viết nội dung giới thiệu khoá học.
 * AI chỉ đề xuất: giảng viên xem trước, chỉnh sửa rồi mới lưu.
 */
class AiAssistantController extends Controller
{
    public function __construct(private readonly AiAssistantService $assistant) {}

    /** Sinh câu hỏi từ nội dung các bài trong cùng chương (+ ghi chú thêm của giảng viên) */
    public function generateQuiz(AiQuizGenerateRequest $request, Course $course, Lesson $lesson): JsonResponse
    {
        $questions = $this->assistant->generateQuiz(
            $request->user(), $lesson, $request->integer('count'), $request->validated('difficulty'), $request->validated('notes'),
        );

        return response()->json(['questions' => $questions]);
    }

    /** Lưu các câu hỏi giảng viên đã duyệt trong modal xem trước */
    public function storeQuiz(AiQuizStoreRequest $request, Course $course, Lesson $lesson): JsonResponse
    {
        $count = $this->assistant->storeQuiz($lesson, $request->validated('questions'));

        session()->flash('success', 'Đã thêm '.$count.' câu hỏi do AI gợi ý.');

        return response()->json(['redirect' => route('instructor.quiz.edit', [$course, $lesson])]);
    }

    /** Viết mô tả, "Bạn sẽ học được gì", yêu cầu đầu vào từ tiêu đề + ý chính */
    public function writeCourse(AiCourseContentRequest $request, Course $course): JsonResponse
    {
        return response()->json($this->assistant->writeCourse($request->user(), $course, $request->validated('key_points')));
    }
}
