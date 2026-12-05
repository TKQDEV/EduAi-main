<?php

namespace App\Jobs;

use App\Models\Comment;
use App\Models\Review;
use App\Services\AiService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Kiểm duyệt đánh giá / hỏi đáp mới bằng AI: gắn nhãn cảm xúc và đánh dấu nội dung vi phạm để admin duyệt.
 */
class ModerateContent implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [30, 120];

    public bool $deleteWhenMissingModels = true;

    public function __construct(public Review|Comment $item) {}

    public function handle(AiService $ai): void
    {
        $ai->moderate($this->item);
    }
}
