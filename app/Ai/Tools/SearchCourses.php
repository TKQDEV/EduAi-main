<?php

namespace App\Ai\Tools;

use App\Models\Course;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Services\AiService;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

/**
 * Công cụ cho chatbot tư vấn: tra cứu khoá học THẬT đang xuất bản trong CSDL,
 * để AI chỉ gợi ý các khoá có tồn tại (không bịa tên khoá / giá).
 */
class SearchCourses implements Tool
{
    public function __construct(
        private readonly AiService $ai,
        private readonly CourseRepositoryInterface $courses,
    ) {}

    public function description(): Stringable|string
    {
        return 'Tìm các khoá học đang bán trên EduVerse theo chủ đề, trình độ và ngân sách. Luôn gọi công cụ này trước khi gợi ý khoá học.';
    }

    public function handle(Request $request): Stringable|string
    {
        $topic = trim((string) ($request['topic'] ?? ''));
        $level = $request['level'] ?? null;
        $maxPrice = isset($request['max_price']) ? (int) $request['max_price'] : null;

        // Kết hợp tìm theo nghĩa (embedding) và theo từ khoá
        $semanticIds = [];
        $words = [];
        if ($topic !== '') {
            try {
                $semanticIds = array_keys($this->ai->semanticScores($topic, limit: 20));
            } catch (\Throwable) {
                // Không tạo được embedding -> chỉ tìm theo từ khoá
            }

            $words = collect(preg_split('/\s+/u', $topic))->filter(fn ($w) => mb_strlen($w) >= 2)->take(6)->values()->all();
        }

        $courses = $this->courses->searchPublishedForAdvisor(
            $topic,
            $semanticIds,
            $words,
            in_array($level, array_keys(config('eduverse.levels')), true) ? $level : null,
            $maxPrice,
            limit: 5,
        );

        if ($courses->isEmpty()) {
            return 'Không tìm thấy khoá học phù hợp.';
        }

        return $courses->map(fn (Course $course) => [
            'title' => $course->title,
            'url' => route('courses.show', $course),
            'level' => config('eduverse.levels')[$course->level] ?? $course->level,
            'price' => $course->final_price > 0 ? vnd($course->final_price) : 'Miễn phí',
            'rating' => round((float) $course->rating_avg, 1),
            'students' => $course->students_count,
            'instructor' => $course->instructor?->name,
            'summary' => $course->short_description,
        ])->toJson(JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'topic' => $schema->string()->description('Chủ đề / kỹ năng học viên quan tâm, ví dụ "lập trình web với Laravel"')->required(),
            'level' => $schema->string()->enum(array_keys(config('eduverse.levels')))->description('Trình độ mong muốn (tuỳ chọn)')->nullable(),
            'max_price' => $schema->integer()->description('Ngân sách tối đa, đơn vị VND (tuỳ chọn)')->nullable(),
        ];
    }
}
