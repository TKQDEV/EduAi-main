<?php

namespace App\Services\Admin;

use App\Models\AiUsageLog;
use App\Models\Comment;
use App\Models\Review;
use App\Repositories\Contracts\AiUsageLogRepositoryInterface;
use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\ReviewRepositoryInterface;

/**
 * Trang "AI & kiểm duyệt": thống kê lượt dùng AI, cảm xúc đánh giá, nội dung bị AI đánh dấu.
 * Chỉ đọc số liệu / cờ đã lưu, không gọi nhà cung cấp AI.
 */
class AiModerationService
{
    private const FLAGGED_LIMIT = 50;

    public function __construct(
        private readonly AiUsageLogRepositoryInterface $logs,
        private readonly ReviewRepositoryInterface $reviews,
        private readonly CommentRepositoryInterface $comments,
    ) {}

    /** @return array<string, mixed> */
    public function overview(): array
    {
        $usage = $this->logs->usageByFeatureSince(now()->subDays(30));
        $sentiments = $this->reviews->sentimentCounts();

        return [
            'enabled' => ai_enabled(),
            'usage' => collect(AiUsageLog::FEATURES)->map(fn ($label, $key) => [
                'label' => $label,
                'calls' => (int) ($usage[$key]->calls ?? 0),
                'tokens' => (int) ($usage[$key]->tokens ?? 0),
                'failures' => (int) ($usage[$key]->failures ?? 0),
            ]),
            'sentiments' => [
                'positive' => (int) ($sentiments['positive'] ?? 0),
                'neutral' => (int) ($sentiments['neutral'] ?? 0),
                'negative' => (int) ($sentiments['negative'] ?? 0),
            ],
            'pendingModeration' => $this->reviews->countUnmoderated() + $this->comments->countUnmoderated(),
            'flaggedReviews' => $this->reviews->flaggedVisible(self::FLAGGED_LIMIT),
            'flaggedComments' => $this->comments->flaggedWithContext(self::FLAGGED_LIMIT),
        ];
    }

    /** Quản trị viên xác nhận nội dung không vi phạm: bỏ đánh dấu */
    public function dismissReview(Review $review): void
    {
        $this->reviews->saveModeration($review, ['is_flagged' => false, 'flag_reason' => null]);
    }

    public function dismissComment(Comment $comment): void
    {
        $this->comments->saveModeration($comment, ['is_flagged' => false, 'flag_reason' => null]);
    }

    public function deleteComment(Comment $comment): void
    {
        $this->comments->delete($comment);
    }
}
