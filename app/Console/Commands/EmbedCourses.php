<?php

namespace App\Console\Commands;

use App\Jobs\EmbedCourse;
use App\Models\Course;
use App\Repositories\Contracts\CourseRepositoryInterface;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('ai:embed-courses {--sync : Chạy ngay thay vì đưa vào hàng đợi}')]
#[Description('Tạo embedding cho toàn bộ khoá học (tìm kiếm thông minh + gợi ý). Khoá không đổi nội dung được bỏ qua.')]
class EmbedCourses extends Command
{
    public function handle(CourseRepositoryInterface $courseRepository): int
    {
        if (! ai_enabled()) {
            $this->error('AI chưa được cấu hình: thêm GEMINI_API_KEY vào file .env.');

            return self::FAILURE;
        }

        $courses = $courseRepository->all();
        $failed = 0;

        $this->withProgressBar($courses, function (Course $course) use (&$failed) {
            if (! $this->option('sync')) {
                EmbedCourse::dispatch($course);

                return;
            }

            try {
                EmbedCourse::dispatchSync($course);
            } catch (\Throwable $e) {
                $failed++;
                $this->newLine();
                $this->warn("Lỗi khoá #{$course->id}: ".$e->getMessage());
            }
        });

        $this->newLine();
        $this->info($this->option('sync')
            ? 'Đã xử lý '.$courses->count().' khoá học'.($failed ? ", {$failed} lỗi." : '.')
            : 'Đã đưa '.$courses->count().' khoá học vào hàng đợi.');

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
