<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\AiChatRequest;
use App\Http\Requests\Student\AiHistoryRequest;
use App\Http\Requests\Student\AiLessonRequest;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\AiService;
use App\Services\Student\AiTutorService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * AI trong trang học: trợ lý hỏi đáp theo bài (stream) và tóm tắt bài học + flashcard.
 * Chỉ người được vào học khoá (đã mua, hoặc giảng viên / admin) mới dùng được.
 */
class AiLearningController extends Controller
{
    public function __construct(
        private readonly AiService $ai,
        private readonly AiTutorService $tutor,
    ) {}

    /**
     * Gửi câu hỏi cho trợ lý. Trả về Server-Sent Events:
     * {type: "conversation", id} -> nhiều {type: "delta", text} -> {type: "done"} | {type: "error", message}
     */
    public function chat(AiChatRequest $request, Course $course, Lesson $lesson): StreamedResponse
    {
        return $this->tutor->chat($request->user(), $course, $lesson, $request->chatMessage(), $request->conversationId());
    }

    /** Lịch sử một cuộc trò chuyện (để hiển thị lại khi mở lại trang) */
    public function history(AiHistoryRequest $request, Course $course, Lesson $lesson): JsonResponse
    {
        return response()->json(['messages' => $this->tutor->history($request->user(), $request->conversationId())]);
    }

    /** Trạng thái tóm tắt AI của bài: ready (kèm dữ liệu) | pending | failed | none | unavailable */
    public function summary(AiLessonRequest $request, Course $course, Lesson $lesson): JsonResponse
    {
        return response()->json($this->ai->summaryState($lesson));
    }

    /** Yêu cầu tạo tóm tắt (chạy qua queue, chỉ tạo một lần rồi dùng lại) */
    public function generateSummary(AiLessonRequest $request, Course $course, Lesson $lesson): JsonResponse
    {
        return response()->json($this->tutor->requestSummary($lesson));
    }
}
