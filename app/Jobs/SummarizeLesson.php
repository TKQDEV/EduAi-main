<?php

namespace App\Jobs;

use App\Models\Lesson;
use App\Services\AiService;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Tạo tóm tắt + flashcard cho bài học một lần rồi lưu vào lessons.ai_summary (cache lâu dài).
 */
class SummarizeLesson implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 2;

    public int $timeout = 120;

    public function __construct(public Lesson $lesson) {}

    public function uniqueId(): string
    {
        return (string) $this->lesson->id;
    }

    /** Khoá cache báo trạng thái "failed" cho trang học (để không chờ mãi) */
    public static function statusKey(Lesson $lesson): string
    {
        return 'ai_summary_status_'.$lesson->id;
    }

    public function handle(AiService $ai): void
    {
        $ai->storeLessonSummary($this->lesson);

        Cache::forget(self::statusKey($this->lesson));
    }

    public function failed(?Throwable $exception): void
    {
        Cache::put(self::statusKey($this->lesson), 'failed', now()->addMinutes(5));
    }
}
