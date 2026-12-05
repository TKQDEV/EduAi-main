<?php

namespace Tests\Feature;

use App\Ai\Agents\CourseAdvisor;
use App\Ai\Agents\CourseWriter;
use App\Ai\Agents\LessonSummarizer;
use App\Ai\Agents\LessonTutor;
use App\Ai\Agents\QuizGenerator;
use App\Ai\Agents\ReviewModerator;
use App\Ai\Tools\SearchCourses;
use App\Models\AiUsageLog;
use App\Models\Comment;
use App\Models\Course;
use App\Models\CourseEmbedding;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\Review;
use App\Models\Section;
use App\Models\User;
use App\Services\AiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Ai\Embeddings;
use Laravel\Ai\Prompts\EmbeddingsPrompt;
use Laravel\Ai\Tools\Request;
use RuntimeException;
use Tests\TestCase;

/**
 * Tích hợp AI: mọi lệnh gọi đều dùng fake của Laravel AI SDK, không gọi API thật.
 */
class AiFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    private Lesson $lesson;

    private User $student;

    protected function setUp(): void
    {
        parent::setUp();

        config(['eduverse.ai.enabled' => true]);

        // Hook tự động (embedding khoá học, kiểm duyệt) chạy đồng bộ trong test -> luôn fake
        Embeddings::fake();
        ReviewModerator::fake();

        $this->course = Course::factory()->create(['title' => 'Laravel từ cơ bản']);
        $section = Section::factory()->for($this->course)->create();
        $this->lesson = Lesson::factory()->for($section)->create([
            'title' => 'Eloquent ORM',
            'content' => '<p>'.str_repeat('Eloquent là ORM của Laravel giúp làm việc với cơ sở dữ liệu bằng model. ', 6).'</p>',
            'transcript' => 'Trong video này chúng ta tìm hiểu quan hệ hasMany và belongsTo.',
        ]);

        $this->student = User::factory()->create();
        $this->student->enrollments()->create(['course_id' => $this->course->id]);
    }

    /* ---------------- 1. Trợ lý học tập ---------------- */

    public function test_enrolled_student_gets_streamed_answer_and_conversation_is_remembered(): void
    {
        LessonTutor::fake(['Eloquent giúp truy vấn bằng model.', 'hasMany là quan hệ một-nhiều.']);

        $response = $this->actingAs($this->student)
            ->post(route('learn.ai.chat', [$this->course, $this->lesson]), ['message' => 'Eloquent là gì?']);

        $response->assertOk()->assertHeader('content-type', 'text/event-stream; charset=utf-8');
        $events = $this->sseEvents($response->streamedContent());

        $this->assertSame('conversation', $events[0]['type']);
        $conversationId = $events[0]['id'];
        $this->assertNotEmpty($conversationId);
        $this->assertSame('Eloquent giúp truy vấn bằng model.', collect($events)->where('type', 'delta')->pluck('text')->implode(''));
        $this->assertSame('done', collect($events)->last()['type']);

        // Ngữ cảnh bài học nằm trong instructions (RAG đơn giản)
        LessonTutor::assertPrompted(fn ($prompt) => str_contains($prompt->agent->instructions(), 'Eloquent ORM')
            && str_contains($prompt->agent->instructions(), 'hasMany và belongsTo'));

        // Tiếp tục hội thoại + xem lại lịch sử
        $this->actingAs($this->student)->post(route('learn.ai.chat', [$this->course, $this->lesson]), [
            'message' => 'Còn hasMany?', 'conversation_id' => $conversationId,
        ])->assertOk()->streamedContent();

        $history = $this->actingAs($this->student)
            ->getJson(route('learn.ai.history', [$this->course, $this->lesson]).'?conversation_id='.$conversationId)
            ->assertOk()->json('messages');
        $this->assertCount(4, $history);
        $this->assertSame(['user', 'assistant'], [$history[0]['role'], $history[1]['role']]);

        $this->assertSame(2, AiUsageLog::where('feature', 'tutor')->count());
    }

    public function test_tutor_requires_enrollment_and_conversation_ownership(): void
    {
        LessonTutor::fake(['Trả lời']);
        $outsider = User::factory()->create();

        $this->actingAs($outsider)->postJson(route('learn.ai.chat', [$this->course, $this->lesson]), ['message' => 'Xin chào'])->assertForbidden();

        // Học viên khác của khoá không được tiếp tục hội thoại của người khác
        $events = $this->sseEvents($this->actingAs($this->student)
            ->post(route('learn.ai.chat', [$this->course, $this->lesson]), ['message' => 'Xin chào'])->streamedContent());
        $classmate = User::factory()->create();
        $classmate->enrollments()->create(['course_id' => $this->course->id]);

        $this->actingAs($classmate)->postJson(route('learn.ai.chat', [$this->course, $this->lesson]), [
            'message' => 'Cho tôi xem', 'conversation_id' => $events[0]['id'],
        ])->assertForbidden();
        $this->actingAs($classmate)
            ->getJson(route('learn.ai.history', [$this->course, $this->lesson]).'?conversation_id='.$events[0]['id'])
            ->assertNotFound();
    }

    public function test_tutor_is_rate_limited_per_hour(): void
    {
        LessonTutor::fake();
        for ($i = 0; $i < 30; $i++) {
            RateLimiter::hit('ai-tutor:'.$this->student->id, 3600);
        }

        $this->actingAs($this->student)->postJson(route('learn.ai.chat', [$this->course, $this->lesson]), ['message' => 'Câu thứ 31'])
            ->assertStatus(429)->assertJsonFragment(['message' => 'Bạn đã hỏi 30 câu trong 1 giờ qua. Vui lòng thử lại sau 60 phút.']);
        LessonTutor::assertNeverPrompted();
    }

    public function test_tutor_shows_friendly_message_when_provider_fails(): void
    {
        LessonTutor::fake(fn () => throw new RuntimeException('Gemini 503'));

        $events = $this->sseEvents($this->actingAs($this->student)
            ->post(route('learn.ai.chat', [$this->course, $this->lesson]), ['message' => 'Eloquent là gì?'])->streamedContent());

        $this->assertSame(['type' => 'error', 'message' => AiService::BUSY_MESSAGE], collect($events)->last());
    }

    public function test_ai_endpoints_are_hidden_when_ai_is_disabled(): void
    {
        config(['eduverse.ai.enabled' => false]);

        $this->actingAs($this->student)->postJson(route('learn.ai.chat', [$this->course, $this->lesson]), ['message' => 'Xin chào'])->assertNotFound();
        $this->postJson(route('ai.advisor'), ['message' => 'Xin chào'])->assertNotFound();
        $this->actingAs($this->student)->get(route('learn.show', [$this->course, $this->lesson]))->assertOk()->assertDontSee('Trợ lý AI');
    }

    public function test_learning_page_shows_ai_tabs(): void
    {
        $this->actingAs($this->student)->get(route('learn.show', [$this->course, $this->lesson]))
            ->assertOk()->assertSee('Trợ lý AI')->assertSee('Tóm tắt AI')->assertSee('x-data="aiChat(', false)->assertSee('x-data="aiSummary(', false);
    }

    /* ---------------- 2. Sinh câu hỏi quiz ---------------- */

    public function test_instructor_generates_previews_and_saves_quiz_questions(): void
    {
        $quizLesson = Lesson::factory()->quiz()->for($this->lesson->section)->create();
        Quiz::factory()->create(['lesson_id' => $quizLesson->id]);
        QuizGenerator::fake([[
            'questions' => [
                ['question' => 'Eloquent là gì?', 'answers' => ['ORM', 'Router', 'View', 'Queue'], 'correct_index' => 0, 'explanation' => 'Eloquent là ORM.'],
                ['question' => 'Câu hỏng', 'answers' => ['Chỉ một đáp án'], 'correct_index' => 3, 'explanation' => ''],
            ],
        ]]);
        $instructor = $this->course->instructor;

        $questions = $this->actingAs($instructor)
            ->postJson(route('instructor.ai.quiz.generate', [$this->course, $quizLesson]), ['count' => 5, 'difficulty' => 'easy'])
            ->assertOk()->json('questions');

        // Câu hỏng (thiếu đáp án / chỉ số sai) bị loại
        $this->assertCount(1, $questions);
        QuizGenerator::assertPrompted(fn ($prompt) => str_contains($prompt->prompt, 'Eloquent là ORM của Laravel'));

        $questions[0]['answers'][1] = 'Bộ định tuyến'; // giảng viên sửa trước khi lưu
        $this->actingAs($instructor)
            ->postJson(route('instructor.ai.quiz.store', [$this->course, $quizLesson]), ['questions' => $questions])
            ->assertOk()->assertJson(['redirect' => route('instructor.quiz.edit', [$this->course, $quizLesson])]);

        $saved = $quizLesson->quiz->questions()->with('answers')->sole();
        $this->assertSame('Eloquent là gì?', $saved->content);
        $this->assertSame(['ORM', 'Bộ định tuyến', 'View', 'Queue'], $saved->answers->pluck('content')->all());
        $this->assertSame('ORM', $saved->answers->firstWhere('is_correct', true)->content);
    }

    public function test_quiz_generation_is_only_for_course_owner_and_validates_input(): void
    {
        $quizLesson = Lesson::factory()->quiz()->for($this->lesson->section)->create();
        QuizGenerator::fake();

        $this->actingAs(User::factory()->instructor()->create())
            ->postJson(route('instructor.ai.quiz.generate', [$this->course, $quizLesson]), ['count' => 5, 'difficulty' => 'easy'])
            ->assertForbidden();
        $this->actingAs($this->course->instructor)
            ->postJson(route('instructor.ai.quiz.generate', [$this->course, $quizLesson]), ['count' => 50, 'difficulty' => 'easy'])
            ->assertUnprocessable()->assertJsonValidationErrors('count');
        $this->actingAs($this->course->instructor)
            ->postJson(route('instructor.ai.quiz.store', [$this->course, $quizLesson]), ['questions' => [
                ['question' => 'Q', 'answers' => ['A', 'B'], 'correct_index' => 5],
            ]])->assertUnprocessable();

        QuizGenerator::assertNeverPrompted();
    }

    /* ---------------- 3. Viết nội dung khoá học ---------------- */

    public function test_course_writer_returns_sanitized_content(): void
    {
        CourseWriter::fake([[
            'short_description' => 'Khoá học Laravel thực chiến.',
            'description' => '<h2>Giới thiệu</h2><p>Học Laravel</p><script>alert(1)</script>',
            'what_you_learn' => ['Xây dựng REST API', 'Dùng Eloquent'],
            'requirements' => ['Biết PHP cơ bản'],
            'meta_description' => 'Học Laravel từ cơ bản đến nâng cao.',
        ]]);

        $data = $this->actingAs($this->course->instructor)
            ->postJson(route('instructor.ai.course-content', $this->course), ['key_points' => 'REST API, Eloquent'])
            ->assertOk()->json();

        $this->assertStringContainsString('<h2>Giới thiệu</h2>', $data['description']);
        $this->assertStringNotContainsString('<script', $data['description']);
        $this->assertSame(['Xây dựng REST API', 'Dùng Eloquent'], $data['what_you_learn']);
        CourseWriter::assertPrompted(fn ($prompt) => str_contains($prompt->prompt, 'Laravel từ cơ bản') && str_contains($prompt->prompt, 'REST API, Eloquent'));
    }

    public function test_course_writer_reports_busy_provider(): void
    {
        CourseWriter::fake(fn () => throw new RuntimeException('quota'));

        $this->actingAs($this->course->instructor)
            ->postJson(route('instructor.ai.course-content', $this->course))
            ->assertStatus(503)->assertJson(['message' => AiService::BUSY_MESSAGE]);
        $this->assertDatabaseHas('ai_usage_logs', ['feature' => 'course_writer', 'success' => false]);
    }

    /* ---------------- 4. Tóm tắt bài học ---------------- */

    public function test_lesson_summary_is_generated_once_via_queue_and_reset_when_content_changes(): void
    {
        LessonSummarizer::fake([[
            'summary' => 'Bài học giới thiệu Eloquent.',
            'key_points' => ['Eloquent là ORM'],
            'flashcards' => [['front' => 'ORM là gì?', 'back' => 'Ánh xạ bảng thành model']],
        ]]);
        $url = route('learn.ai.summary', [$this->course, $this->lesson]);

        $this->actingAs($this->student)->getJson($url)->assertOk()->assertJson(['status' => 'none']);
        $this->actingAs($this->student)->postJson(route('learn.ai.summary.generate', [$this->course, $this->lesson]))
            ->assertOk()->assertJsonPath('status', 'ready')->assertJsonPath('summary.flashcards.0.front', 'ORM là gì?');

        // Gọi lại không tốn thêm lượt AI
        $this->actingAs($this->student)->postJson(route('learn.ai.summary.generate', [$this->course, $this->lesson]))->assertJsonPath('status', 'ready');
        LessonSummarizer::assertPromptedTimes(1);

        $this->lesson->update(['transcript' => 'Transcript mới hoàn toàn.']);
        $this->assertNull($this->lesson->fresh()->ai_summary);
    }

    public function test_short_lesson_cannot_be_summarized(): void
    {
        LessonSummarizer::fake();
        $this->lesson->update(['content' => 'Ngắn', 'transcript' => null]);

        $this->actingAs($this->student)->postJson(route('learn.ai.summary.generate', [$this->course, $this->lesson]))
            ->assertOk()->assertJsonPath('status', 'unavailable');
        LessonSummarizer::assertNeverPrompted();
    }

    /* ---------------- 5. Embedding, tìm kiếm thông minh, gợi ý ---------------- */

    public function test_course_embedding_is_created_and_skipped_when_content_unchanged(): void
    {
        $this->assertDatabaseHas('course_embeddings', ['course_id' => $this->course->id]);
        $hash = CourseEmbedding::find($this->course->id)->content_hash;

        // Đổi giá không ảnh hưởng nội dung -> không tạo lại
        Embeddings::fake()->preventStrayEmbeddings();
        $this->course->update(['price' => 123000]);
        $this->assertSame($hash, CourseEmbedding::find($this->course->id)->content_hash);
    }

    public function test_smart_search_finds_courses_by_meaning(): void
    {
        // Vector giả lập: "web" và "laravel" gần nhau, "nấu ăn" ở hướng khác
        Embeddings::fake(fn (EmbeddingsPrompt $prompt) => array_map(fn (string $text) => match (true) {
            str_contains(mb_strtolower($text), 'nấu') || str_contains(mb_strtolower($text), 'bếp') => [0.0, 1.0, 0.0],
            default => [1.0, 0.0, 0.0],
        }, $prompt->inputs));

        $cooking = Course::factory()->create(['title' => 'Nấu ăn gia đình', 'short_description' => 'Bếp Việt', 'description' => '<p>Nấu ăn</p>', 'what_you_learn' => ['Nấu cơm']]);
        // Xoá vector ngẫu nhiên tạo lúc setUp để khoá được embed lại bằng fake ở trên
        CourseEmbedding::where('course_id', $this->course->id)->delete();
        app(AiService::class)->embedCourse($this->course->fresh());

        $this->get(route('courses.index', ['q' => 'học vào bếp', 'smart' => 1]))
            ->assertOk()->assertSee($cooking->title)->assertDontSee($this->course->title);

        // Không bật công tắc -> tìm theo từ khoá như cũ (không ra kết quả)
        $this->get(route('courses.index', ['q' => 'học vào bếp']))->assertOk()->assertDontSee($cooking->title);
    }

    public function test_smart_search_falls_back_to_keywords_when_ai_fails(): void
    {
        Embeddings::fake(fn () => throw new RuntimeException('down'));

        $this->get(route('courses.index', ['q' => 'Laravel', 'smart' => 1]))
            ->assertOk()->assertSee($this->course->title)->assertSee('Tìm kiếm thông minh tạm thời không khả dụng');
    }

    public function test_home_page_recommends_similar_courses_not_owned(): void
    {
        $similar = Course::factory()->create(['title' => 'Laravel nâng cao']);
        $different = Course::factory()->create(['title' => 'Thiết kế logo']);
        CourseEmbedding::query()->delete();
        foreach ([[$this->course, [1, 0]], [$similar, [0.9, 0.1]], [$different, [0, 1]]] as [$course, $vector]) {
            CourseEmbedding::create(['course_id' => $course->id, 'vector' => $vector, 'content_hash' => 'x']);
        }

        $recommended = app(AiService::class)->recommendationsFor($this->student, 1);

        $this->assertSame([$similar->id], $recommended->pluck('id')->all());
        $this->actingAs($this->student)->get('/')->assertOk()->assertSee('Gợi ý dành cho bạn')->assertSee($similar->title);
    }

    /* ---------------- 6. Kiểm duyệt nội dung ---------------- */

    public function test_new_review_and_question_are_moderated(): void
    {
        ReviewModerator::fake([
            ['sentiment' => 'negative', 'is_flagged' => true, 'flag_reason' => 'Chứa số điện thoại quảng cáo'],
            ['sentiment' => 'neutral', 'is_flagged' => false, 'flag_reason' => ''],
        ]);

        $this->actingAs($this->student)->post(route('reviews.store', $this->course), ['rating' => 1, 'comment' => 'Mua khoá rẻ hơn gọi 0909xxxxxx'])->assertRedirect();
        $this->actingAs($this->student)->post(route('comments.store', $this->lesson), ['content' => 'Thầy ơi cho em hỏi phần này?']);

        $review = Review::sole();
        $this->assertSame('negative', $review->sentiment);
        $this->assertTrue($review->is_flagged);
        $this->assertSame('Chứa số điện thoại quảng cáo', $review->flag_reason);
        $comment = Comment::sole();
        $this->assertSame('neutral', $comment->sentiment);
        $this->assertFalse($comment->is_flagged);

        // Admin thấy trong danh sách cần xem xét và bỏ đánh dấu được
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->get(route('admin.ai.index'))->assertOk()->assertSee('Chứa số điện thoại quảng cáo');
        $this->actingAs($admin)->patch(route('admin.ai.reviews.dismiss', $review))->assertRedirect();
        $this->assertFalse($review->fresh()->is_flagged);
    }

    public function test_rating_only_review_is_classified_without_ai(): void
    {
        ReviewModerator::fake()->preventStrayPrompts();

        $this->actingAs($this->student)->post(route('reviews.store', $this->course), ['rating' => 5]);

        $this->assertSame('positive', Review::sole()->sentiment);
        ReviewModerator::assertNeverPrompted();
    }

    public function test_admin_ai_page_requires_admin(): void
    {
        $this->actingAs($this->student)->get(route('admin.ai.index'))->assertForbidden();
    }

    /* ---------------- 7. Chatbot tư vấn ---------------- */

    public function test_advisor_answers_and_keeps_short_history_in_session(): void
    {
        CourseAdvisor::fake(['Bạn có thể học [Laravel từ cơ bản](/courses/x).', 'Khoá này phù hợp người mới.']);

        $this->postJson(route('ai.advisor'), ['message' => 'Mình muốn học làm web'])
            ->assertOk()->assertJson(['reply' => 'Bạn có thể học [Laravel từ cơ bản](/courses/x).']);
        $this->postJson(route('ai.advisor'), ['message' => 'Có hợp người mới không?'])->assertOk();

        CourseAdvisor::assertPrompted(fn ($prompt) => $prompt->prompt === 'Có hợp người mới không?'
            && count($prompt->agent->history) === 2);
    }

    public function test_home_page_shows_chatbot_only_when_ai_is_enabled(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('x-data="aiAdvisor(', false)->assertSee('Hỏi trợ lý AI');

        config(['eduverse.ai.enabled' => false]);
        $this->get(route('home'))->assertOk()->assertDontSee('x-data="aiAdvisor(', false)->assertDontSee('Hỏi trợ lý AI');
    }

    public function test_search_courses_tool_only_returns_published_courses(): void
    {
        $draft = Course::factory()->draft()->create(['title' => 'Laravel bản nháp']);
        Embeddings::fake(fn () => throw new RuntimeException('down')); // chỉ tìm theo từ khoá

        $result = app(SearchCourses::class)->handle(new Request(['topic' => 'Laravel']));

        $this->assertStringContainsString($this->course->title, (string) $result);
        $this->assertStringNotContainsString($draft->title, (string) $result);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function sseEvents(string $body): array
    {
        return collect(explode("\n\n", trim($body)))
            ->filter(fn ($chunk) => str_starts_with($chunk, 'data: '))
            ->map(fn ($chunk) => json_decode(substr($chunk, 6), true))
            ->values()
            ->all();
    }
}
