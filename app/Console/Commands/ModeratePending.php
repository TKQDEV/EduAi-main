<?php

namespace App\Console\Commands;

use App\Jobs\ModerateContent;
use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\ReviewRepositoryInterface;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('ai:moderate-pending {--limit=50 : Số nội dung tối đa mỗi loại}')]
#[Description('Đưa các đánh giá / hỏi đáp chưa được AI kiểm duyệt (vd. dữ liệu mẫu) vào hàng đợi kiểm duyệt.')]
class ModeratePending extends Command
{
    public function handle(ReviewRepositoryInterface $reviews, CommentRepositoryInterface $comments): int
    {
        if (! ai_enabled()) {
            $this->error('AI chưa được cấu hình: thêm GEMINI_API_KEY vào file .env.');

            return self::FAILURE;
        }

        $limit = max(1, (int) $this->option('limit'));
        $items = $reviews->latestUnmoderated($limit)->concat($comments->latestUnmoderated($limit));

        $items->each(fn ($item) => ModerateContent::dispatch($item));

        $this->info('Đã đưa '.$items->count().' nội dung vào hàng đợi kiểm duyệt. Hãy đảm bảo queue worker đang chạy.');

        return self::SUCCESS;
    }
}
