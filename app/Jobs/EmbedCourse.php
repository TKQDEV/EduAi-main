<?php

namespace App\Jobs;

use App\Models\Course;
use App\Services\AiService;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Tạo embedding cho khoá học (khi tạo / sửa tiêu đề, mô tả) phục vụ tìm kiếm thông minh và gợi ý.
 */
class EmbedCourse implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [30, 120];

    public bool $deleteWhenMissingModels = true;

    public function __construct(public Course $course) {}

    public function uniqueId(): string
    {
        return (string) $this->course->id;
    }

    public function handle(AiService $ai): void
    {
        $ai->embedCourse($this->course);
    }
}
