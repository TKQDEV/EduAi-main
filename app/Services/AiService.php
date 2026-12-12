<?php

namespace App\Services;

use App\Ai\Agents\CourseAdvisor;
use App\Ai\Agents\CourseWriter;
use App\Ai\Agents\LessonSummarizer;
use App\Ai\Agents\LessonTutor;
use App\Ai\Agents\QuizGenerator;
use App\Ai\Agents\ReviewModerator;
use App\Jobs\SummarizeLesson;
use App\Models\Comment;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Review;
use App\Models\User;
use App\Repositories\Contracts\AiUsageLogRepositoryInterface;
use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\CourseEmbeddingRepositoryInterface;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Repositories\Contracts\LessonRepositoryInterface;
use App\Repositories\Contracts\ReviewRepositoryInterface;
use App\Support\AiText;
use App\Support\Html;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Laravel\Ai\Contracts\ConversationStore;
use Laravel\Ai\Contracts\VerifiesConversationOwnership;
use Laravel\Ai\Embeddings;
use Laravel\Ai\Messages\Message;
use Laravel\Ai\Responses\Data\Usage;
use Laravel\Ai\Responses\StreamableAgentResponse;
use Laravel\Ai\Responses\StreamedAgentResponse;

/**
 * Lớp trung gian cho mọi lệnh gọi AI: controller / job chỉ làm việc với service này,
 * không phụ thuộc trực tiếp vào nhà cung cấp (Gemini, OpenAI, Anthropic... đổi trong config/ai.php).
 */
class AiService
{
    /**
     * Thông báo thân thiện khi nhà cung cấp AI lỗi, quá tải hoặc hết hạn mức.
     * Tự động lấy ngôn ngữ hiện tại của Laravel.
     */
    public static function busyMessage(): string
    {
        return __('ai.busy');
    }

    private const VECTORS_CACHE_KEY = 'ai_course_vectors';

    public function __construct(
        private readonly ConversationStore $conversations,
        private readonly AiUsageLogRepositoryInterface $usageLogs,
        private readonly CourseEmbeddingRepositoryInterface $embeddings,
        private readonly CourseRepositoryInterface $courses,
        private readonly EnrollmentRepositoryInterface $enrollments,
        private readonly LessonRepositoryInterface $lessons,
        private readonly ReviewRepositoryInterface $reviews,
        private readonly CommentRepositoryInterface $comments,
    ) {}

    public function enabled(): bool
    {
        return ai_enabled();
    }

    /* ======================= 1. Trợ lý học tập ======================= */

    /**
     * Hỏi trợ lý về bài học, trả lời dạng stream. Hội thoại được lưu tự động (RemembersConversations).
     */
    public function tutorStream(User $user, Course $course, Lesson $lesson, string $message, ?string $conversationId = null): StreamableAgentResponse
    {
        $tutor = new LessonTutor($course, $lesson);
        $tutor = $conversationId ? $tutor->continue($conversationId, as: $user) : $tutor->forUser($user);

        return $tutor->stream($message, timeout: $this->timeout())
            ->then(fn(StreamedAgentResponse $response) => $this->log($user, 'tutor', $response->usage));
    }

    /** Hội thoại thuộc về người dùng này (bắt buộc kiểm tra trước khi continue()) */
    public function ownsConversation(User $user, string $conversationId): bool
    {
        return $this->conversations instanceof VerifiesConversationOwnership
            && Str::isUuid($conversationId)
            && $this->conversations->conversationBelongsTo($conversationId, $user->getMorphClass(), $user->getKey());
    }

    /**
     * Lịch sử hội thoại để hiển thị lại khi mở trang.
     *
     * @return array<int, array{role: string, content: string}>
     */
    public function conversationMessages(string $conversationId, int $limit = 40): array
    {
        return $this->conversations->getLatestConversationMessages($conversationId, $limit)
            ->map(fn(Message $message) => ['role' => $message->role->value, 'content' => (string) $message->content])
            ->filter(fn(array $message) => in_array($message['role'], ['user', 'assistant'], true) && trim($message['content']) !== '')
            ->values()
            ->all();
    }

    /* ======================= 2. Sinh câu hỏi quiz ======================= */

    /**
     * @return array<int, array{question: string, answers: array<int, string>, correct_index: int, explanation: string}>
     */
    public function generateQuiz(User $user, string $source, int $count, string $difficulty): array
    {
        $levels = ['easy' => 'dễ (kiểm tra ghi nhớ khái niệm)', 'medium' => 'trung bình (hiểu và vận dụng)', 'hard' => 'khó (phân tích, tình huống thực tế)'];

        $response = $this->call($user, 'quiz', fn() => (new QuizGenerator)->prompt(
            "Hãy tạo đúng {$count} câu hỏi trắc nghiệm độ khó {$levels[$difficulty]} từ nội dung sau:\n\n" . AiText::plain($source, 30000),
            timeout: $this->timeout(),
        ));

        return collect($response['questions'] ?? [])
            ->map(function ($item) {
                $answers = collect($item['answers'] ?? [])->map(fn($a) => Str::limit(trim((string) $a), 250, ''))->filter()->unique()->values();

                return [
                    'question' => Str::limit(trim((string) ($item['question'] ?? '')), 2000, ''),
                    'answers' => $answers->all(),
                    'correct_index' => (int) ($item['correct_index'] ?? 0),
                    'explanation' => Str::limit(trim((string) ($item['explanation'] ?? '')), 2000, ''),
                ];
            })
            // Bỏ câu hỏng: thiếu nội dung, ít hơn 2 đáp án hoặc chỉ số đáp án đúng lệch
            ->filter(fn($q) => $q['question'] !== '' && count($q['answers']) >= 2 && $q['correct_index'] >= 0 && $q['correct_index'] < count($q['answers']))
            ->take($count)
            ->values()
            ->all();
    }

    /* ======================= 3. Viết mô tả khoá học ======================= */

    /**
     * @return array{short_description: string, description: string, what_you_learn: array<int, string>, requirements: array<int, string>, meta_description: string}
     */
    public function writeCourse(User $user, string $title, string $keyPoints, ?string $category = null, ?string $level = null): array
    {
        $prompt = "Tiêu đề khoá học: {$title}\n"
            . ($category ? "Danh mục: {$category}\n" : '')
            . ($level ? "Trình độ: {$level}\n" : '')
            . "Ý chính của giảng viên:\n" . AiText::plain($keyPoints, 3000);

        $response = $this->call($user, 'course_writer', fn() => (new CourseWriter)->prompt($prompt, timeout: $this->timeout()));

        $list = fn($items, int $max) => collect($items ?? [])->map(fn($i) => Str::limit(trim((string) $i), 200, ''))->filter()->take($max)->values()->all();

        return [
            'short_description' => Str::limit(trim((string) ($response['short_description'] ?? '')), 500, ''),
            'description' => Html::clean((string) ($response['description'] ?? '')),
            'what_you_learn' => $list($response['what_you_learn'] ?? [], 20),
            'requirements' => $list($response['requirements'] ?? [], 20),
            'meta_description' => Str::limit(trim((string) ($response['meta_description'] ?? '')), 160, ''),
        ];
    }

    /* ======================= 4. Tóm tắt bài học ======================= */

    /**
     * @return array{summary: string, key_points: array<int, string>, flashcards: array<int, array{front: string, back: string}>}
     */
    public function summarizeLesson(Lesson $lesson): array
    {
        $response = $this->call(null, 'summary', fn() => (new LessonSummarizer)->prompt(
            "BÀI HỌC: {$lesson->title}\n\nNỘI DUNG:\n" . AiText::plain($lesson->content, 15000) . "\n\nTRANSCRIPT:\n" . AiText::plain($lesson->transcript, 25000),
            timeout: $this->timeout(),
        ));

        return [
            'summary' => trim((string) ($response['summary'] ?? '')),
            'key_points' => collect($response['key_points'] ?? [])->map(fn($p) => trim((string) $p))->filter()->values()->all(),
            'flashcards' => collect($response['flashcards'] ?? [])
                ->map(fn($c) => ['front' => trim((string) ($c['front'] ?? '')), 'back' => trim((string) ($c['back'] ?? ''))])
                ->filter(fn($c) => $c['front'] !== '' && $c['back'] !== '')
                ->values()->all(),
        ];
    }

    /** Tạo và lưu tóm tắt cho bài (bỏ qua nếu đã có hoặc bài không đủ nội dung). Gọi từ job SummarizeLesson */
    public function storeLessonSummary(Lesson $lesson): void
    {
        if (! $lesson->ai_summary && $this->canSummarize($lesson)) {
            $this->lessons->saveAiSummary($lesson, $this->summarizeLesson($lesson));
        }
    }

    /** Đưa việc tóm tắt vào hàng đợi (nếu chưa có tóm tắt và bài đủ nội dung) */
    public function requestSummary(Lesson $lesson): void
    {
        if (! $lesson->ai_summary && $this->canSummarize($lesson)) {
            Cache::put(SummarizeLesson::statusKey($lesson), 'queued', now()->addMinutes(10));
            SummarizeLesson::dispatch($lesson);
        }
    }

    /**
     * Trạng thái tóm tắt của bài: ready (kèm dữ liệu) | pending | failed | none | unavailable
     *
     * @return array{status: string, summary?: array<string, mixed>, message?: string}
     */
    public function summaryState(Lesson $lesson): array
    {
        $queueStatus = Cache::get(SummarizeLesson::statusKey($lesson));

        return match (true) {
            (bool) $lesson->ai_summary => [
                'status' => 'ready',
                'summary' => $lesson->ai_summary,
            ],

            ! $this->canSummarize($lesson) => [
                'status' => 'unavailable',
                'message' => __('ai.summary.unavailable_description'),
            ],

            $queueStatus === 'failed' => [
                'status' => 'failed',
                'message' => __('ai.summary.error'),
            ],

            $queueStatus === 'queued' => [
                'status' => 'pending',
            ],

            default => [
                'status' => 'none',
            ],
        };
    }

    /** Bài học có đủ nội dung để tóm tắt hay không */
    public function canSummarize(Lesson $lesson): bool
    {
        return $lesson->type !== 'quiz'
            && mb_strlen(trim(strip_tags((string) $lesson->content) . ' ' . $lesson->transcript)) >= 200;
    }

    /* ======================= 5. Embedding, tìm kiếm thông minh, gợi ý ======================= */

    /** Văn bản đại diện cho khoá học dùng để tạo embedding */
    public function courseEmbeddingText(Course $course): string
    {
        return collect([
            $course->title,
            $course->short_description,
            AiText::plain($course->description, 4000),
            implode('. ', (array) $course->what_you_learn),
        ])->filter()->implode("\n");
    }

    /** Tạo (hoặc bỏ qua nếu nội dung không đổi) embedding cho khoá học */
    public function embedCourse(Course $course): void
    {
        $text = $this->courseEmbeddingText($course);
        $hash = hash('sha256', $text);

        if ($this->embeddings->existsForCourseWithHash($course, $hash)) {
            return;
        }

        $vector = $this->embed($text, null);

        $this->embeddings->saveForCourse($course, $vector, $hash);
        Cache::forget(self::VECTORS_CACHE_KEY);
    }

    /**
     * Điểm tương đồng ngữ nghĩa của các khoá đã xuất bản với câu truy vấn, giảm dần, đã lọc theo ngưỡng.
     *
     * @return array<int, float> course_id => cosine
     */
    public function semanticScores(string $query, ?User $user = null, int $limit = 50): array
    {
        $queryVector = $this->embed($query, $user, cache: true);
        $threshold = (float) config('eduverse.ai.search_threshold');

        return $this->courseVectors()
            ->map(fn(array $vector) => self::cosine($queryVector, $vector))
            ->filter(fn(float $score) => $score >= $threshold)
            ->sortDesc()
            ->take($limit)
            ->all();
    }

    /**
     * "Gợi ý dành cho bạn": vector trung bình các khoá đã mua, loại các khoá đã mua.
     *
     * @return Collection<int, Course>
     */
    public function recommendationsFor(User $user, int $limit = 4): Collection
    {
        $enrolledIds = $this->enrollments->courseIdsForUser($user);
        if (! $this->enabled() || ! $enrolledIds) {
            return collect();
        }

        $ids = Cache::remember('ai_recommend_' . $user->id . '_' . md5(implode(',', $enrolledIds)), now()->addMinutes(30), function () use ($enrolledIds, $limit) {
            $vectors = $this->courseVectors(includeUnpublished: true);
            $owned = $vectors->only($enrolledIds)->values();
            if ($owned->isEmpty()) {
                return [];
            }

            $profile = self::average($owned->all());

            return $this->courseVectors()
                ->except($enrolledIds)
                ->map(fn(array $vector) => self::cosine($profile, $vector))
                ->sortDesc()
                ->take($limit)
                ->keys()
                ->all();
        });

        if (! $ids) {
            return collect();
        }

        return $this->courses->publishedByIds($ids)
            ->sortBy(fn(Course $course) => array_search($course->id, $ids))
            ->values();
    }

    /**
     * Vector của các khoá học (cache 10 phút, xoá cache khi có embedding mới).
     *
     * @return Collection<int, array<int, float>> course_id => vector
     */
    private function courseVectors(bool $includeUnpublished = false): Collection
    {
        $all = Cache::remember(self::VECTORS_CACHE_KEY, now()->addMinutes(10), fn() => $this->embeddings->vectorsOfActiveCourses());

        return collect($all)
            ->when(! $includeUnpublished, fn(Collection $rows) => $rows->where('published', true))
            ->mapWithKeys(fn(array $row) => [$row['id'] => $row['vector']]);
    }

    /** @return array<int, float> */
    private function embed(string $text, ?User $user, bool $cache = false): array
    {
        $pending = Embeddings::for([Str::limit($text, 8000, '')])
            ->dimensions((int) config('eduverse.ai.embedding_dimensions'))
            ->timeout($this->timeout());

        if ($cache) {
            $pending->cache(60 * 60 * 24);
        }

        $response = $this->call($user, 'embedding', fn() => $pending->generate());

        return $response->first();
    }

    /** @param  array<int, float>  $a  @param  array<int, float>  $b */
    public static function cosine(array $a, array $b): float
    {
        $dot = $normA = $normB = 0.0;
        foreach ($a as $i => $value) {
            $other = $b[$i] ?? 0.0;
            $dot += $value * $other;
            $normA += $value * $value;
            $normB += $other * $other;
        }

        return $normA > 0 && $normB > 0 ? $dot / (sqrt($normA) * sqrt($normB)) : 0.0;
    }

    /**
     * @param  array<int, array<int, float>>  $vectors
     * @return array<int, float>
     */
    public static function average(array $vectors): array
    {
        $sum = [];
        foreach ($vectors as $vector) {
            foreach ($vector as $i => $value) {
                $sum[$i] = ($sum[$i] ?? 0.0) + $value;
            }
        }

        return array_map(fn(float $value) => $value / count($vectors), $sum);
    }

    /* ======================= 6. Kiểm duyệt nội dung ======================= */

    public function moderate(Review|Comment $item): void
    {
        $text = $item instanceof Review ? trim((string) $item->comment) : trim($item->content);

        // Đánh giá chỉ có số sao: suy ra cảm xúc từ điểm, không cần gọi AI
        if ($text === '' && $item instanceof Review) {
            $this->reviews->saveModeration($item, [
                'sentiment' => match (true) {
                    $item->rating >= 4 => 'positive',
                    $item->rating === 3 => 'neutral',
                    default => 'negative'
                },
                'is_flagged' => false,
                'flag_reason' => null,
                'moderated_at' => now(),
            ]);

            return;
        }

        $kind = $item instanceof Review ? "Đánh giá khoá học ({$item->rating}/5 sao)" : 'Câu hỏi/trả lời trong thảo luận bài học';

        $response = $this->call(null, 'moderation', fn() => (new ReviewModerator)->prompt(
            "Loại nội dung: {$kind}\nNội dung:\n\"\"\"\n" . Str::limit($text, 3000) . "\n\"\"\"",
            timeout: $this->timeout(),
        ));

        $sentiment = in_array($response['sentiment'] ?? null, ['positive', 'neutral', 'negative'], true) ? $response['sentiment'] : 'neutral';
        $flagged = (bool) ($response['is_flagged'] ?? false);

        $result = [
            'sentiment' => $sentiment,
            'is_flagged' => $flagged,
            'flag_reason' => $flagged ? Str::limit(trim((string) ($response['flag_reason'] ?? '')) ?: 'Nội dung có thể vi phạm', 250, '') : null,
            'moderated_at' => now(),
        ];

        $item instanceof Review
            ? $this->reviews->saveModeration($item, $result)
            : $this->comments->saveModeration($item, $result);
    }

    /* ======================= 7. Chatbot tư vấn khoá học ======================= */

    /**
     * @param  array<int, array{role: string, content: string}>  $history
     */
    public function advise(?User $user, array $history, string $message): string
    {
        $response = $this->call($user, 'advisor', fn() => (new CourseAdvisor($history))->prompt($message, timeout: $this->timeout()));

        return trim($response->text);
    }

    /* ======================= Hạ tầng chung ======================= */

    /**
     * Thực thi một lệnh gọi AI, ghi nhật ký sử dụng (cả khi lỗi) rồi ném lại ngoại lệ cho nơi gọi xử lý.
     *
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    private function call(?User $user, string $feature, callable $callback): mixed
    {
        try {
            $response = $callback();
        } catch (\Throwable $e) {
            $this->log($user, $feature, null, success: false);
            report($e);

            throw $e;
        }

        $this->log($user, $feature, $response->usage ?? null);

        return $response;
    }

    public function log(?User $user, string $feature, ?Usage $usage, bool $success = true): void
    {
        $this->usageLogs->create([
            'user_id' => $user?->id,
            'feature' => $feature,
            'tokens' => $usage?->totalTokens() ?? 0,
            'success' => $success,
        ]);
    }

    private function timeout(): int
    {
        return (int) config('eduverse.ai.timeout', 60);
    }
}
