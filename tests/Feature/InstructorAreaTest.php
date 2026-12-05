<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\InstructorRequest;
use App\Models\Lesson;
use App\Models\Order;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\Section;
use App\Models\User;
use App\Notifications\CourseSubmittedNotification;
use App\Notifications\InstructorRequestSubmittedNotification;
use App\Notifications\NewQuestionNotification;
use App\Services\InstructorStatsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Giai đoạn 6: khu vực giảng viên (wizard khoá học, giáo trình, quiz, gửi duyệt, thống kê, hỏi đáp).
 */
class InstructorAreaTest extends TestCase
{
    use RefreshDatabase;

    private User $instructor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->instructor = User::factory()->instructor()->create();
    }

    /** Khoá nháp đủ điều kiện gửi duyệt (có ảnh bìa, mô tả, 3 bài) */
    private function readyCourse(array $attrs = []): Course
    {
        $course = Course::factory()->draft()->create(['instructor_id' => $this->instructor->id, 'thumbnail' => 'courses/thumbnails/x.jpg'] + $attrs);
        $section = Section::factory()->for($course)->create(['sort_order' => 1]);
        Lesson::factory()->count(3)->for($section)->sequence(fn ($s) => ['sort_order' => $s->index + 1])->create();

        return $course;
    }

    public function test_pages_require_instructor_role(): void
    {
        $this->get('/instructor/dashboard')->assertRedirect('/login');
        $this->actingAs(User::factory()->student()->create())->get('/instructor/dashboard')->assertForbidden();
    }

    public function test_instructor_pages_render(): void
    {
        $course = $this->readyCourse();
        $quizLesson = Lesson::factory()->quiz()->for($course->sections->first())->create();
        Quiz::factory()->create(['lesson_id' => $quizLesson->id]);

        $this->actingAs($this->instructor);
        foreach (['/instructor/dashboard', '/instructor/courses', '/instructor/courses/create', '/instructor/students',
            '/instructor/questions', '/instructor/reviews', '/instructor/revenue'] as $url) {
            $this->get($url)->assertOk();
        }
        foreach ([1, 2, 3, 4] as $step) {
            $this->get(route('instructor.courses.edit', [$course, $step]))->assertOk()->assertSee($course->title);
        }
        $this->get(route('instructor.quiz.edit', [$course, $quizLesson]))->assertOk();
        $this->get(route('instructor.courses.edit', [$course, 5]))->assertNotFound();
    }

    public function test_cannot_manage_other_instructors_course(): void
    {
        $other = Course::factory()->draft()->create();
        $section = Section::factory()->for($other)->create();
        $lesson = Lesson::factory()->for($section)->create();

        $this->actingAs($this->instructor);
        $this->get(route('instructor.courses.edit', $other))->assertForbidden();
        $this->put(route('instructor.courses.update', [$other, 2]), ['description' => str_repeat('a', 60), 'what_you_learn' => ['a', 'b', 'c']])->assertForbidden();
        $this->post(route('instructor.sections.store', $other), ['title' => 'Hack'])->assertForbidden();
        $this->delete(route('instructor.lessons.destroy', [$other, $lesson]))->assertForbidden();
        $this->post(route('instructor.courses.submit', $other))->assertForbidden();

        // Lấy bài của khoá khác qua URL khoá của mình -> 404
        $mine = $this->readyCourse();
        $this->delete(route('instructor.lessons.destroy', [$mine, $lesson]))->assertNotFound();
        $this->assertModelExists($lesson);
    }

    public function test_wizard_creates_and_updates_course(): void
    {
        Storage::fake('public');
        $category = Category::factory()->create();
        $this->actingAs($this->instructor);

        $response = $this->post(route('instructor.courses.store'), [
            'title' => 'Lập trình Laravel thực chiến',
            'category_id' => $category->id,
            'level' => 'beginner',
            'language' => 'Tiếng Việt',
            'short_description' => 'Khoá học giúp bạn xây dựng ứng dụng web hoàn chỉnh.',
            'thumbnail' => UploadedFile::fake()->image('cover.jpg', 1280, 720),
        ]);

        $course = Course::where('title', 'Lập trình Laravel thực chiến')->firstOrFail();
        $response->assertRedirect(route('instructor.courses.edit', [$course, 2]));
        $this->assertSame('draft', $course->status);
        $this->assertSame($this->instructor->id, $course->instructor_id);
        $this->assertSame('lap-trinh-laravel-thuc-chien', $course->slug);
        Storage::disk('public')->assertExists($course->thumbnail);

        // Bước 2: dòng trống bị bỏ qua, cần >= 3 mục
        $this->put(route('instructor.courses.update', [$course, 2]), ['description' => 'ngắn', 'what_you_learn' => ['a', '', 'b']])
            ->assertSessionHasErrors(['description', 'what_you_learn']);
        $this->put(route('instructor.courses.update', [$course, 2]), [
            'description' => '<p>'.str_repeat('Nội dung chi tiết khoá học. ', 5).'</p>',
            'what_you_learn' => ['Hiểu MVC', '', 'Viết API', 'Triển khai'],
            'requirements' => [''],
        ])->assertRedirect(route('instructor.courses.edit', [$course, 3]));
        $this->assertSame(['Hiểu MVC', 'Viết API', 'Triển khai'], $course->fresh()->what_you_learn);

        // Bước 4: giá nhập có dấu chấm, giá sale phải nhỏ hơn giá gốc
        $this->put(route('instructor.courses.update', [$course, 4]), ['is_free' => '0', 'price' => '599.000', 'sale_price' => '699.000'])
            ->assertSessionHasErrors('sale_price');
        $this->put(route('instructor.courses.update', [$course, 4]), ['is_free' => '0', 'price' => '599.000', 'sale_price' => '299.000'])
            ->assertSessionHasNoErrors();
        $this->assertSame(599000, $course->fresh()->price);
        $this->assertSame(299000, $course->fresh()->sale_price);

        $this->put(route('instructor.courses.update', [$course, 4]), ['is_free' => '1', 'price' => '599.000']);
        $this->assertSame(0, $course->fresh()->price);
        $this->assertNull($course->fresh()->sale_price);
    }

    public function test_published_course_keeps_slug_when_renamed(): void
    {
        $course = Course::factory()->create(['instructor_id' => $this->instructor->id, 'slug' => 'slug-cu']);

        $this->actingAs($this->instructor)->put(route('instructor.courses.update', [$course, 1]), [
            'title' => 'Tiêu đề hoàn toàn mới cho khoá học',
            'slug' => 'slug-moi',
            'category_id' => $course->category_id,
            'level' => 'all',
            'language' => 'Tiếng Việt',
            'short_description' => 'Mô tả ngắn đủ dài để qua kiểm tra.',
        ])->assertSessionHasNoErrors();

        $this->assertSame('slug-cu', $course->fresh()->slug);
        $this->assertSame('Tiêu đề hoàn toàn mới cho khoá học', $course->fresh()->title);
    }

    public function test_curriculum_sections_and_lessons(): void
    {
        $course = Course::factory()->draft()->create(['instructor_id' => $this->instructor->id]);
        $this->actingAs($this->instructor);

        $this->post(route('instructor.sections.store', $course), ['title' => 'Chương 1'])->assertRedirect(route('instructor.courses.edit', [$course, 3]));
        $section = $course->sections()->firstOrFail();

        // Video YouTube: lưu ID, thời lượng phút -> giây, cập nhật thống kê khoá
        $this->post(route('instructor.lessons.store', $course), [
            'section_id' => $section->id, 'title' => 'Giới thiệu', 'type' => 'video',
            'video_source' => 'youtube', 'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ', 'duration_minutes' => 12.5,
        ])->assertSessionHasNoErrors();
        $video = Lesson::where('title', 'Giới thiệu')->firstOrFail();
        $this->assertSame('aqz-KE-bpKQ', $video->video_url);
        $this->assertSame(750, $video->duration);
        $this->assertSame(1, $course->fresh()->lessons_count);
        $this->assertSame(750, $course->fresh()->total_duration);

        // Tài liệu bắt buộc có nội dung
        $this->post(route('instructor.lessons.store', $course), ['section_id' => $section->id, 'title' => 'Đọc thêm', 'type' => 'document'])
            ->assertSessionHasErrors('content');

        // Quiz: tạo kèm cấu hình, chuyển sang trang soạn câu hỏi
        $response = $this->post(route('instructor.lessons.store', $course), [
            'section_id' => $section->id, 'title' => 'Kiểm tra', 'type' => 'quiz', 'pass_score' => 80, 'time_limit' => 15,
        ]);
        $quizLesson = Lesson::where('title', 'Kiểm tra')->firstOrFail();
        $response->assertRedirect(route('instructor.quiz.edit', [$course, $quizLesson]));
        $this->assertSame(80, $quizLesson->quiz->pass_score);

        // Không đổi bài quiz thành video
        $this->put(route('instructor.lessons.update', [$course, $quizLesson]), ['title' => 'X', 'type' => 'video', 'video_source' => 'youtube', 'video_url' => 'aqz-KE-bpKQ'])
            ->assertSessionHasErrors('type');

        // Xoá chương -> xoá luôn bài
        $this->delete(route('instructor.sections.destroy', [$course, $section]));
        $this->assertModelMissing($video);
        $this->assertSame(0, $course->fresh()->lessons_count);
    }

    public function test_lesson_file_uploads(): void
    {
        Storage::fake('public');
        $course = Course::factory()->draft()->create(['instructor_id' => $this->instructor->id]);
        $section = Section::factory()->for($course)->create();
        $this->actingAs($this->instructor);

        $this->post(route('instructor.lessons.store', $course), [
            'section_id' => $section->id, 'title' => 'Video tải lên', 'type' => 'video', 'video_source' => 'upload',
            'video_file' => UploadedFile::fake()->create('bai1.mp4', 1024, 'video/mp4'),
            'attachment' => UploadedFile::fake()->create('slide.pdf', 200, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $lesson = Lesson::where('title', 'Video tải lên')->firstOrFail();
        $this->assertSame('upload', $lesson->video_source);
        Storage::disk('public')->assertExists([$lesson->video_url, $lesson->attachment]);

        // Đổi sang YouTube -> file video cũ bị xoá; tick xoá tài liệu
        $oldVideo = $lesson->video_url;
        $oldAttachment = $lesson->attachment;
        $this->put(route('instructor.lessons.update', [$course, $lesson]), [
            'title' => 'Video tải lên', 'type' => 'video', 'video_source' => 'youtube', 'video_url' => 'aqz-KE-bpKQ', 'remove_attachment' => 1,
        ])->assertSessionHasNoErrors();
        Storage::disk('public')->assertMissing([$oldVideo, $oldAttachment]);
        $this->assertNull($lesson->fresh()->attachment);
    }

    public function test_reorder_curriculum_via_ajax(): void
    {
        $course = Course::factory()->draft()->create(['instructor_id' => $this->instructor->id]);
        [$s1, $s2] = Section::factory()->count(2)->for($course)->sequence(['sort_order' => 1], ['sort_order' => 2])->create();
        $a = Lesson::factory()->for($s1)->create(['sort_order' => 1]);
        $b = Lesson::factory()->for($s1)->create(['sort_order' => 2]);
        $c = Lesson::factory()->for($s2)->create(['sort_order' => 1]);
        $this->actingAs($this->instructor);

        // Đổi thứ tự chương, chuyển bài b sang chương 2 lên đầu
        $this->postJson(route('instructor.curriculum.reorder', $course), ['sections' => [
            ['id' => $s2->id, 'lessons' => [$b->id, $c->id]],
            ['id' => $s1->id, 'lessons' => [$a->id]],
        ]])->assertOk()->assertJson(['message' => 'Đã lưu thứ tự giáo trình.']);

        $this->assertSame(1, $s2->fresh()->sort_order);
        $this->assertSame(2, $s1->fresh()->sort_order);
        $this->assertSame([$s2->id, 1], [$b->fresh()->section_id, $b->fresh()->sort_order]);
        $this->assertSame(2, $c->fresh()->sort_order);

        // Chèn bài của khoá khác -> từ chối
        $foreign = Lesson::factory()->create();
        $this->postJson(route('instructor.curriculum.reorder', $course), ['sections' => [
            ['id' => $s2->id, 'lessons' => [$b->id, $c->id, $foreign->id]],
            ['id' => $s1->id, 'lessons' => [$a->id]],
        ]])->assertUnprocessable();
        $this->assertNotSame($s2->id, $foreign->fresh()->section_id);
    }

    public function test_quiz_question_crud(): void
    {
        $course = $this->readyCourse();
        $lesson = Lesson::factory()->quiz()->for($course->sections->first())->create();
        Quiz::factory()->create(['lesson_id' => $lesson->id]);
        $this->actingAs($this->instructor);

        $this->post(route('instructor.questions.store', [$course, $lesson]), ['content' => 'Câu?', 'answers' => ['Chỉ một'], 'correct' => 0])
            ->assertSessionHasErrors('answers');
        $this->post(route('instructor.questions.store', [$course, $lesson]), ['content' => 'Câu?', 'answers' => ['A', 'B'], 'correct' => 5])
            ->assertSessionHasErrors('correct');

        $this->post(route('instructor.questions.store', [$course, $lesson]), [
            'content' => 'Lệnh tạo migration?', 'answers' => ['make:model', 'make:migration', '', 'migrate'], 'correct' => 1, 'explanation' => 'Dùng make:migration',
        ])->assertSessionHasNoErrors();

        $question = Question::where('content', 'Lệnh tạo migration?')->firstOrFail();
        $this->assertCount(3, $question->answers);
        $this->assertSame('make:migration', $question->answers()->where('is_correct', true)->value('content'));

        $this->put(route('instructor.questions.update', [$course, $lesson, $question]), ['content' => 'Sửa', 'answers' => ['X', 'Y'], 'correct' => 0])
            ->assertSessionHasNoErrors();
        $this->assertSame(['X'], $question->answers()->where('is_correct', true)->pluck('content')->all());

        $this->delete(route('instructor.questions.destroy', [$course, $lesson, $question]));
        $this->assertModelMissing($question);
        $this->assertSame(0, Answer::count());
    }

    public function test_submit_requires_checklist_and_notifies_admins(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();
        $this->actingAs($this->instructor);

        // Thiếu bài học -> không gửi được
        $incomplete = Course::factory()->draft()->create(['instructor_id' => $this->instructor->id, 'thumbnail' => 'x.jpg']);
        $this->post(route('instructor.courses.submit', $incomplete))->assertSessionHasErrors('submit');
        $this->assertSame('draft', $incomplete->fresh()->status);

        // Quiz chưa có câu hỏi -> không đạt
        $course = $this->readyCourse(['reject_reason' => 'Thiếu nội dung']);
        $course->forceFill(['status' => 'rejected'])->save();
        $quizLesson = Lesson::factory()->quiz()->for($course->sections->first())->create();
        Quiz::factory()->create(['lesson_id' => $quizLesson->id]);
        $this->post(route('instructor.courses.submit', $course))->assertSessionHasErrors('submit');

        $quizLesson->delete();
        $this->post(route('instructor.courses.submit', $course->fresh()))->assertSessionHasNoErrors();
        $this->assertSame('pending', $course->fresh()->status);
        $this->assertNull($course->fresh()->reject_reason);
        Notification::assertSentTo($admin, CourseSubmittedNotification::class);

        // Đang chờ duyệt: không sửa được, nhưng rút về nháp được
        $this->put(route('instructor.courses.update', [$course, 2]), ['description' => str_repeat('a', 60), 'what_you_learn' => ['a', 'b', 'c']])->assertForbidden();
        $this->get(route('instructor.courses.edit', $course))->assertOk()->assertSee('Rút yêu cầu duyệt');
        $this->post(route('instructor.courses.withdraw', $course));
        $this->assertSame('draft', $course->fresh()->status);
    }

    public function test_cannot_delete_course_with_students(): void
    {
        $course = $this->readyCourse();
        Enrollment::factory()->create(['course_id' => $course->id]);
        $empty = Course::factory()->draft()->create(['instructor_id' => $this->instructor->id]);
        $this->actingAs($this->instructor);

        $this->delete(route('instructor.courses.destroy', $course->fresh()))->assertSessionHas('error');
        $this->assertNotSoftDeleted($course);

        $this->delete(route('instructor.courses.destroy', $empty))->assertRedirect(route('instructor.courses.index'));
        $this->assertSoftDeleted($empty);
    }

    public function test_revenue_stats_allocate_discount(): void
    {
        $course = Course::factory()->create(['instructor_id' => $this->instructor->id, 'price' => 600000]);
        $otherCourse = Course::factory()->create(['price' => 400000]);

        // Đơn 1.000.000đ giảm 100.000đ -> phần của giảng viên = 600.000 × 900/1000 = 540.000
        $order = Order::factory()->paid()->create(['subtotal' => 1000000, 'discount' => 100000, 'total' => 900000, 'paid_at' => now()]);
        $order->items()->create(['course_id' => $course->id, 'instructor_id' => $this->instructor->id, 'course_title' => $course->title, 'price' => 600000]);
        $order->items()->create(['course_id' => $otherCourse->id, 'instructor_id' => $otherCourse->instructor_id, 'course_title' => $otherCourse->title, 'price' => 400000]);
        // Đơn chưa thanh toán không tính
        $pending = Order::factory()->create(['subtotal' => 600000, 'total' => 600000]);
        $pending->items()->create(['course_id' => $course->id, 'instructor_id' => $this->instructor->id, 'course_title' => $course->title, 'price' => 600000]);

        $stats = app(InstructorStatsService::class);
        $this->assertSame(540000, $stats->sales($this->instructor->id)->sum('amount'));
        $this->assertSame(540000, $stats->monthly($this->instructor->id, now()->year)[now()->month]['revenue']);
        $this->assertSame(540000, $stats->summary($this->instructor->id)['revenue']['value']);

        $this->actingAs($this->instructor)->get('/instructor/revenue')->assertOk()->assertSee('540.000');
        $this->get('/instructor/revenue/export')->assertOk()->assertDownload('doanh-thu-'.now()->year.'.csv');
    }

    public function test_instructor_replies_to_question(): void
    {
        Notification::fake();
        $course = $this->readyCourse();
        $student = User::factory()->student()->create();
        $question = Comment::factory()->create(['lesson_id' => $course->sections->first()->lessons->first()->id, 'user_id' => $student->id, 'parent_id' => null]);
        $this->actingAs($this->instructor);

        $this->get('/instructor/questions')->assertOk()->assertSee($question->content);

        $this->post(route('instructor.questions.reply', $question), ['content' => 'Bạn xem lại bài 2 nhé.'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('comments', ['parent_id' => $question->id, 'user_id' => $this->instructor->id]);
        Notification::assertSentTo($student, NewQuestionNotification::class);

        // Đã trả lời -> không còn trong danh sách chờ
        $this->assertSame(0, app(InstructorStatsService::class)->unansweredQuestions($this->instructor->id)->count());

        // Không trả lời được câu hỏi khoá người khác
        $foreign = Comment::factory()->create(['parent_id' => null]);
        $this->post(route('instructor.questions.reply', $foreign), ['content' => 'Xin chào'])->assertForbidden();
    }

    public function test_become_instructor_application(): void
    {
        Notification::fake();
        $admin = User::factory()->admin()->create();
        $student = User::factory()->student()->create();

        $this->get('/become-instructor')->assertOk()->assertSee('Đăng nhập');
        $this->actingAs($this->instructor)->get('/become-instructor')->assertRedirect(route('instructor.dashboard'));

        $this->actingAs($student)->post('/become-instructor', ['expertise' => 'Web', 'experience' => 'ngắn'])
            ->assertSessionHasErrors(['experience', 'agree']);

        $this->post('/become-instructor', [
            'expertise' => 'Lập trình Web',
            'experience' => str_repeat('5 năm kinh nghiệm phát triển Laravel. ', 3),
            'cv_url' => 'https://linkedin.com/in/demo',
            'agree' => 1,
        ])->assertRedirect(route('become-instructor'));

        $this->assertDatabaseHas('instructor_requests', ['user_id' => $student->id, 'status' => 'pending']);
        Notification::assertSentTo($admin, InstructorRequestSubmittedNotification::class);
        $this->get('/become-instructor')->assertOk()->assertSee('đang được xem xét');

        // Không gửi trùng khi đang chờ
        $this->post('/become-instructor', ['expertise' => 'Web', 'experience' => str_repeat('x', 60), 'agree' => 1]);
        $this->assertSame(1, InstructorRequest::where('user_id', $student->id)->count());
    }
}
