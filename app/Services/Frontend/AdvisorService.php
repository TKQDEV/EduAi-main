<?php

namespace App\Services\Frontend;

use App\Exceptions\BusinessException;
use App\Models\User;
use App\Services\AiService;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\RateLimiter;
use Throwable;

/**
 * Chatbot tư vấn khoá học ở trang chủ (khách cũng dùng được). Lịch sử ngắn lưu trong session.
 */
class AdvisorService
{
    private const SESSION_KEY = 'ai_advisor_history';

    private const MAX_HISTORY = 20;

    public function __construct(private readonly AiService $ai) {}

    /**
     * Gửi câu hỏi cho chatbot, lưu lại câu hỏi + câu trả lời vào lịch sử trong session.
     *
     * @throws BusinessException 429 khi vượt hạn mức mỗi giờ, 503 khi nhà cung cấp AI lỗi
     */
    public function ask(?User $user, string $ip, Session $session, string $message): string
    {
        $limiterKey = 'ai-advisor:'.($user?->id ?? $ip);
        if (RateLimiter::tooManyAttempts($limiterKey, (int) config('eduverse.ai.advisor_per_hour'))) {
            throw new BusinessException('Bạn đã hỏi khá nhiều trong 1 giờ qua, vui lòng thử lại sau nhé.', 429);
        }
        RateLimiter::hit($limiterKey, 3600);

        $history = $session->get(self::SESSION_KEY, []);

        try {
            $reply = $this->ai->advise($user, $history, $message);
        } catch (Throwable) {
            throw new BusinessException(AiService::busyMessage(), 503);
        }

        $history[] = ['role' => 'user', 'content' => $message];
        $history[] = ['role' => 'assistant', 'content' => $reply];
        $session->put(self::SESSION_KEY, array_slice($history, -self::MAX_HISTORY));

        return $reply;
    }

    /** Xoá lịch sử hội thoại (bắt đầu cuộc trò chuyện mới) */
    public function reset(Session $session): void
    {
        $session->forget(self::SESSION_KEY);
    }
}
