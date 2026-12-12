<?php

namespace App\Services\Student;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use App\Repositories\Contracts\LessonRepositoryInterface;
use App\Services\AiService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Ai\Responses\StreamableAgentResponse;
use Laravel\Ai\Streaming\Events\TextDelta;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * AI trong trang học: trợ lý hỏi đáp theo bài (stream SSE) và tóm tắt bài học + flashcard.
 */
class AiTutorService
{
    public function __construct(
        private readonly AiService $ai,
        private readonly LessonRepositoryInterface $lessons,
    ) {}

    /**
     * Gửi câu hỏi cho trợ lý. Trả về Server-Sent Events:
     * {type: "conversation", id} -> nhiều {type: "delta", text} -> {type: "done"} | {type: "error", message}
     *
     * - 403: tiếp tục hội thoại không phải của mình
     * - 429: vượt giới hạn số câu hỏi mỗi giờ
     * - 503: nhà cung cấp AI lỗi ngay khi bắt đầu
     * (Client gửi Accept: text/event-stream nên lỗi được trả thẳng dạng JSON, không redirect.)
     */
    public function chat(User $user, Course $course, Lesson $lesson, string $message, ?string $conversationId): StreamedResponse
    {
        // Chỉ được tiếp tục hội thoại của chính mình
        if ($conversationId && ! $this->ai->ownsConversation($user, $conversationId)) {
            abort(403, 'Bạn không có quyền truy cập cuộc trò chuyện này.');
        }

        $this->hitRateLimit($user);

        try {
            $stream = $this->ai->tutorStream($user, $course, $lesson, $message, $conversationId);
        } catch (Throwable $e) {
            report($e);

            throw new HttpResponseException(response()->json(['message' => AiService::busyMessage()], 503));
        }

        return response()->stream(fn () => yield from $this->events($user, $stream), headers: [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache, no-transform',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    /**
     * Lịch sử một cuộc trò chuyện của chính người dùng (404 nếu không phải của mình).
     *
     * @return array<int, array{role: string, content: string}>
     */
    public function history(User $user, string $conversationId): array
    {
        abort_unless($this->ai->ownsConversation($user, $conversationId), 404);

        return $this->ai->conversationMessages($conversationId);
    }

    /**
     * Yêu cầu tạo tóm tắt (chạy qua queue, chỉ tạo một lần rồi dùng lại), trả về trạng thái mới nhất.
     *
     * @return array{status: string, summary?: array<string, mixed>, message?: string}
     */
    public function requestSummary(Lesson $lesson): array
    {
        $this->ai->requestSummary($lesson);

        return $this->ai->summaryState($this->lessons->refresh($lesson));
    }

    /** Giới hạn số câu hỏi trợ lý mỗi giờ cho từng người dùng */
    private function hitRateLimit(User $user): void
    {
        $limiterKey = 'ai-tutor:'.$user->id;
        $perHour = (int) config('eduverse.ai.tutor_per_hour');

        if (RateLimiter::tooManyAttempts($limiterKey, $perHour)) {
            $minutes = (int) ceil(RateLimiter::availableIn($limiterKey) / 60);

            throw new HttpResponseException(response()->json(
                ['message' => "Bạn đã hỏi {$perHour} câu trong 1 giờ qua. Vui lòng thử lại sau {$minutes} phút."],
                429,
            ));
        }

        RateLimiter::hit($limiterKey, 3600);
    }

    /** @return \Generator<int, string> */
    private function events(User $user, StreamableAgentResponse $stream): \Generator
    {
        yield $this->sse(['type' => 'conversation', 'id' => $stream->conversationId]);

        try {
            foreach ($stream as $event) {
                if ($event instanceof TextDelta && $event->delta !== '') {
                    yield $this->sse(['type' => 'delta', 'text' => $event->delta]);
                }
            }
            yield $this->sse(['type' => 'done', 'id' => $stream->conversationId]);
        } catch (Throwable $e) {
            report($e);
            $this->ai->log($user, 'tutor', null, success: false);
            yield $this->sse(['type' => 'error', 'message' => AiService::busyMessage()]);
        }
    }

    /** @param  array<string, mixed>  $payload */
    private function sse(array $payload): string
    {
        return 'data: '.json_encode($payload, JSON_UNESCAPED_UNICODE)."\n\n";
    }
}
