<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Certificate;
use App\Models\Comment;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Note;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Section;
use App\Models\User;
use App\Notifications\CertificateIssuedNotification;
use App\Notifications\NewQuestionNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;
use Database\Seeders\LanguageSeeder;

/**
 * Giai đoạn 5: trang học, tiến độ, ghi chú, hỏi đáp, quiz, đánh giá, chứng chỉ.
 */
class LearningTest extends TestCase
{
    use RefreshDatabase;

    private Course $course;

    private Lesson $video1;

    private Lesson $video2;

    private Lesson $quizLesson;

    private Quiz $quiz;

    /** @var array<int, array{question: Question, correct: Answer, wrong: Answer}> */
    private array $questions = [];

    private User $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(LanguageSeeder::class);

        // Phần khởi tạo Course, Section, Lesson, Quiz giữ nguyên.


        // Khoá học: 1 chương, 2 bài video + 1 bài quiz (2 câu hỏi)
        $this->course = Course::factory()->create();
        $section = Section::factory()->for($this->course)->create(['sort_order' => 1]);
        $this->video1 = Lesson::factory()->for($section)->create(['sort_order' => 1, 'duration' => 600]);
        $this->video2 = Lesson::factory()->for($section)->create(['sort_order' => 2]);
        $this->quizLesson = Lesson::factory()->quiz()->for($section)->create(['sort_order' => 3]);
        $this->quiz = Quiz::factory()->create(['lesson_id' => $this->quizLesson->id, 'pass_score' => 50, 'time_limit' => 10]);

        foreach ([1, 2] as $order) {
            $question = Question::factory()->for($this->quiz)->create(['sort_order' => $order, 'explanation' => 'Giải thích câu ' . $order]);
            $this->questions[] = [
                'question' => $question,
                'correct' => Answer::factory()->correct()->for($question)->create(),
                'wrong' => Answer::factory()->for($question)->create(),
            ];
        }

        $this->student = User::factory()->create();
        $this->student->enrollments()->create(['course_id' => $this->course->id]);
    }

    private function complete(Lesson $lesson, bool $completed = true)
    {
        return $this->actingAs($this->student)->postJson(route('learn.complete', [$this->course, $lesson]), ['completed' => $completed]);
    }

    private function passQuiz(): QuizAttempt
    {
        $this->actingAs($this->student)->post(route('quiz.start', [$this->course, $this->quiz]));
        $attempt = QuizAttempt::latest('id')->firstOrFail();

        $this->actingAs($this->student)->post(route('quiz.submit', [$this->course, $attempt]), [
            'answers' => collect($this->questions)->mapWithKeys(fn($q) => [$q['question']->id => $q['correct']->id])->all(),
        ]);

        return $attempt->fresh();
    }

    // ---------------- Truy cập trang học ----------------

    public function test_learning_requires_enrollment(): void
    {
        $this->get(route('learn.show', [$this->course, $this->video1]))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())->get(route('learn.show', [$this->course, $this->video1]))
            ->assertRedirect(route('courses.show', $this->course));
    }

    public function test_instructor_and_admin_can_open_learning_page(): void
    {
        $this->actingAs($this->course->instructor)->get(route('learn.show', [$this->course, $this->video1]))->assertOk();
        $this->actingAs(User::factory()->admin()->create())->get(route('learn.show', [$this->course, $this->video1]))->assertOk();
    }

    public function test_learning_page_uses_current_locale_for_layout_and_learning_labels(): void
    {
        $previousLocale = app()->getLocale();
        app()->setLocale('en');
        $this->student->forceFill([
            'preferred_locale' => 'en',
        ])->save();

        try {
            $this->actingAs($this->student)
                ->get(route('learn.show', [$this->course, $this->video1]))
                ->assertOk()
                ->assertSee('<html lang="en">', false)
                ->assertSee('Course progress')
                ->assertSee('Course content')
                ->assertSee('Mark as complete');
        } finally {
            app()->setLocale($previousLocale);
        }
    }

    public function test_learning_access_warning_uses_the_current_locale(): void
    {
        $previousLocale = app()->getLocale();
        app()->setLocale('en');
        $user = User::factory()->create([
            'preferred_locale' => 'en',
        ]);

        try {
            $this->actingAs($user)
                ->from(route('courses.show', $this->course))
                ->get(route('learn.show', [$this->course, $this->video1]))
                ->assertRedirect(route('courses.show', $this->course))
                ->assertSessionHas(
                    'warning',
                    'You need to enroll in this course to start learning.'
                );
        } finally {
            app()->setLocale($previousLocale);
        }
    }

    public function test_learning_duration_formatter_respects_the_current_locale(): void
    {
        $previousLocale = app()->getLocale();

        try {
            app()->setLocale('en');
            $this->assertSame(
                '1 hour 30 minutes',
                \App\Support\LearningFormatter::duration(5400)
            );

            app()->setLocale('vi');
            $this->assertSame(
                '1 giờ 30 phút',
                \App\Support\LearningFormatter::duration(5400)
            );
        } finally {
            app()->setLocale($previousLocale);
        }
    }
    public function test_enrolled_student_sees_lesson_and_resumes_last_lesson(): void
    {
        $this->actingAs($this->student)->get(route('learn.show', $this->course))
            ->assertRedirect(route('learn.show', [$this->course, $this->video1]));

        $this->actingAs($this->student)->get(route('learn.show', [$this->course, $this->video2]))
            ->assertOk()->assertSee($this->video2->title)->assertSee('data-plyr-provider="youtube"', false);

        // Lần sau vào khoá -> mở lại bài đang học dở
        $this->actingAs($this->student)->get(route('learn.show', $this->course))
            ->assertRedirect(route('learn.show', [$this->course, $this->video2]));
    }

    public function test_lesson_from_another_course_returns_404(): void
    {
        $other = Lesson::factory()->create();

        $this->actingAs($this->student)->get(route('learn.show', [$this->course, $other]))->assertNotFound();
        $this->complete($other)->assertNotFound();
    }

    // ---------------- Tiến độ ----------------

    public function test_progress_is_calculated_from_completed_lessons(): void
    {
        $this->complete($this->video1)->assertOk()->assertJson(['completed' => true, 'progress' => 33]);
        $this->complete($this->video2)->assertJson(['progress' => 66]);
        $this->complete($this->video2, false)->assertJson(['completed' => false, 'progress' => 33]);

        $this->assertSame(33, $this->student->enrollments()->first()->progress_percent);
    }

    public function test_quiz_lesson_cannot_be_completed_manually(): void
    {
        $this->complete($this->quizLesson)->assertStatus(422);
    }

    public function test_video_position_is_saved(): void
    {
        $this->actingAs($this->student)->postJson(route('learn.position', [$this->course, $this->video1]), ['position' => 125])->assertOk();
        $this->assertDatabaseHas('lesson_progress', ['user_id' => $this->student->id, 'lesson_id' => $this->video1->id, 'last_position' => 125]);

        // Không vượt quá thời lượng bài
        $this->actingAs($this->student)->postJson(route('learn.position', [$this->course, $this->video1]), ['position' => 9999]);
        $this->assertDatabaseHas('lesson_progress', ['lesson_id' => $this->video1->id, 'last_position' => 600]);
    }

    // ---------------- Ghi chú ----------------

    public function test_notes_crud_and_privacy(): void
    {
        $response = $this->actingAs($this->student)->postJson(route('notes.store', $this->video1), ['content' => 'Ghi chú quan trọng', 'timestamp' => 95])
            ->assertCreated()->assertJsonPath('note.timestamp', 95);
        $note = Note::findOrFail($response->json('note.id'));

        $this->actingAs($this->student)->patchJson(route('notes.update', $note), ['content' => 'Đã sửa'])->assertOk();
        $this->assertSame('Đã sửa', $note->fresh()->content);

        $stranger = User::factory()->create();
        $stranger->enrollments()->create(['course_id' => $this->course->id]);
        $this->actingAs($stranger)->patchJson(route('notes.update', $note), ['content' => 'Hack'])->assertForbidden();
        $this->actingAs($stranger)->deleteJson(route('notes.destroy', $note))->assertForbidden();
        $this->actingAs(User::factory()->create())->postJson(route('notes.store', $this->video1), ['content' => 'x'])->assertForbidden();

        $this->actingAs($this->student)->deleteJson(route('notes.destroy', $note))->assertOk();
        $this->assertModelMissing($note);
    }

    // ---------------- Hỏi đáp ----------------

    public function test_question_and_reply_send_notifications(): void
    {
        Notification::fake();
        $instructor = $this->course->instructor;

        $this->actingAs($this->student)->post(route('comments.store', $this->video1), ['content' => 'Em chưa hiểu phần này ạ?'])->assertRedirect();
        $question = Comment::firstOrFail();
        Notification::assertSentTo($instructor, NewQuestionNotification::class);

        $this->actingAs($instructor)->post(route('comments.store', $this->video1), ['content' => 'Bạn xem lại phút thứ 3 nhé', 'parent_id' => $question->id]);
        $reply = Comment::whereNotNull('parent_id')->firstOrFail();
        Notification::assertSentTo($this->student, NewQuestionNotification::class);

        // Trả lời một câu trả lời -> vẫn gắn vào câu hỏi gốc (lồng 1 cấp)
        $this->actingAs($this->student)->post(route('comments.store', $this->video1), ['content' => 'Em cảm ơn thầy ạ', 'parent_id' => $reply->id]);
        $this->assertSame(2, $question->replies()->count());

        $this->actingAs($this->student)->get(route('learn.show', [$this->course, $this->video1]) . '?tab=qa')->assertOk()
            ->assertSee('Em chưa hiểu phần này ạ?')->assertSee('Giảng viên');
    }

    public function test_comment_delete_permissions(): void
    {
        $comment = Comment::factory()->create(['lesson_id' => $this->video1->id, 'user_id' => $this->student->id]);
        $other = User::factory()->create();
        $other->enrollments()->create(['course_id' => $this->course->id]);

        $this->actingAs($other)->delete(route('comments.destroy', $comment))->assertForbidden();
        $this->actingAs($this->course->instructor)->delete(route('comments.destroy', $comment))->assertRedirect();
        $this->assertModelMissing($comment);
    }

    public function test_not_enrolled_user_cannot_ask(): void
    {
        $this->actingAs(User::factory()->create())->post(route('comments.store', $this->video1), ['content' => 'Câu hỏi linh tinh'])->assertForbidden();
    }

    // ---------------- Quiz ----------------

    public function test_quiz_scoring_and_passing_completes_lesson(): void
    {
        $this->actingAs($this->student)->post(route('quiz.start', [$this->course, $this->quiz]))->assertRedirect();
        $attempt = QuizAttempt::firstOrFail();

        $this->actingAs($this->student)->get(route('quiz.take', [$this->course, $attempt]))
            ->assertOk()->assertSee($this->questions[0]['question']->content)
            ->assertDontSee('is_correct');

        // 1 đúng, 1 sai -> 50% (đạt vì pass_score = 50)
        $this->actingAs($this->student)->post(route('quiz.submit', [$this->course, $attempt]), ['answers' => [
            $this->questions[0]['question']->id => $this->questions[0]['correct']->id,
            $this->questions[1]['question']->id => $this->questions[1]['wrong']->id,
        ]])->assertRedirect(route('quiz.result', [$this->course, $attempt]));

        $attempt->refresh();
        $this->assertSame(50, $attempt->score);
        $this->assertTrue($attempt->passed);
        $this->assertDatabaseHas('lesson_progress', ['lesson_id' => $this->quizLesson->id, 'is_completed' => true]);

        $this->actingAs($this->student)->get(route('quiz.result', [$this->course, $attempt]))
            ->assertOk()->assertSee('50%')->assertSee('Đáp án đúng')->assertSee('Giải thích câu 1');

        // Nộp lại cùng lượt -> không chấm lại
        $this->actingAs($this->student)->post(route('quiz.submit', [$this->course, $attempt]), ['answers' => []])
            ->assertRedirect(route('quiz.result', [$this->course, $attempt]));
        $this->assertSame(50, $attempt->fresh()->score);
    }

    public function test_quiz_rejects_foreign_answers_and_late_submission(): void
    {
        $this->actingAs($this->student)->post(route('quiz.start', [$this->course, $this->quiz]));
        $attempt = QuizAttempt::firstOrFail();

        // Đáp án của câu khác không được tính
        $this->actingAs($this->student)->post(route('quiz.submit', [$this->course, $attempt]), ['answers' => [
            $this->questions[0]['question']->id => $this->questions[1]['correct']->id,
        ]]);
        $this->assertSame(0, $attempt->fresh()->score);

        // Lượt mới, nộp sau khi hết giờ (10 phút + 60 giây ân hạn)
        $this->actingAs($this->student)->post(route('quiz.start', [$this->course, $this->quiz]));
        $late = QuizAttempt::latest('id')->firstOrFail();
        $late->update(['started_at' => now()->subMinutes(15)]);

        $this->actingAs($this->student)->post(route('quiz.submit', [$this->course, $late]), ['answers' => [
            $this->questions[0]['question']->id => $this->questions[0]['correct']->id,
        ]])->assertSessionHas('warning');
        $this->assertSame(0, $late->fresh()->score);
    }

    public function test_cannot_view_other_students_attempt(): void
    {
        $this->actingAs($this->student)->post(route('quiz.start', [$this->course, $this->quiz]));
        $attempt = QuizAttempt::firstOrFail();

        $this->actingAs(User::factory()->create())->get(route('quiz.take', [$this->course, $attempt]))->assertForbidden();
    }

    // ---------------- Chứng chỉ ----------------

    public function test_certificate_issued_when_all_lessons_done_and_quiz_passed(): void
    {
        Notification::fake();

        $this->complete($this->video1);
        $this->complete($this->video2)->assertJson(['progress' => 66, 'certificate_url' => null]);
        $this->assertDatabaseCount('certificates', 0);

        $this->passQuiz();

        $certificate = Certificate::firstOrFail();
        $this->assertSame(100, $this->student->enrollments()->first()->progress_percent);
        $this->assertNotNull($this->student->enrollments()->first()->completed_at);
        Notification::assertSentTo($this->student, CertificateIssuedNotification::class);

        $this->actingAs($this->student)->get(route('certificates.show', $certificate))->assertOk()->assertSee($this->student->name);
        $this->actingAs($this->student)->get(route('certificates.download', $certificate))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->actingAs(User::factory()->create())->get(route('certificates.show', $certificate))->assertForbidden();

        // Trang xác minh công khai
        $this->get(route('certificates.verify', $certificate->code))->assertOk()->assertSee('Chứng chỉ hợp lệ')->assertSee($this->course->title);
        $this->get(route('certificates.verify', 'ma-gia'))->assertOk()->assertSee('Không tìm thấy chứng chỉ');
        $this->get(route('certificates.verify'))->assertOk()->assertSee('Kiểm tra');
    }

    public function test_no_certificate_without_passing_quiz(): void
    {
        $this->complete($this->video1);
        $this->complete($this->video2);

        $this->actingAs($this->student)->post(route('quiz.start', [$this->course, $this->quiz]));
        $attempt = QuizAttempt::firstOrFail();
        $this->actingAs($this->student)->post(route('quiz.submit', [$this->course, $attempt]), ['answers' => []]);

        $this->assertFalse($attempt->fresh()->passed);
        $this->assertDatabaseCount('certificates', 0);
        $this->assertSame(66, $this->student->enrollments()->first()->progress_percent);
    }

    // ---------------- Đánh giá ----------------

    public function test_review_only_when_enrolled_and_editable(): void
    {
        $outsider = User::factory()->create();
        $this->actingAs($outsider)->post(route('reviews.store', $this->course), ['rating' => 5])->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->post(route('reviews.store', $this->course), ['rating' => 1])->assertForbidden();

        $this->actingAs($this->student)->post(route('reviews.store', $this->course), ['rating' => 4, 'comment' => 'Khoá học hay'])->assertSessionHas('success');
        $this->actingAs($this->student)->post(route('reviews.store', $this->course), ['rating' => 5, 'comment' => 'Rất hay'])->assertSessionHas('success');

        $this->assertDatabaseCount('reviews', 1);
        $this->assertSame(5.0, (float) $this->course->fresh()->rating_avg);
        $this->assertSame(1, $this->course->fresh()->reviews_count);

        $this->actingAs($this->student)->post(route('reviews.store', $this->course), ['rating' => 9])->assertSessionHasErrors('rating');

        $this->actingAs($this->student)->delete(route('reviews.destroy', $this->course));
        $this->assertDatabaseCount('reviews', 0);
    }

    // ---------------- Khoá học của tôi, thông báo ----------------

    public function test_my_courses_tabs(): void
    {
        $previousLocale = app()->getLocale();

        $this->student->forceFill([
            'preferred_locale' => 'vi',
        ])->save();
        try {
            $this->actingAs($this->student)
                ->get(route('student.my-courses'))
                ->assertOk()
                ->assertSee('<html lang="vi">', false)
                ->assertSee($this->course->title)
                ->assertSee('Bắt đầu học');

            $this->actingAs($this->student)
                ->get(route('student.my-courses', ['tab' => 'completed']))
                ->assertOk()
                ->assertDontSee($this->course->title);

            $this->complete($this->video1);
            $this->complete($this->video2);
            $this->passQuiz();

            $this->actingAs($this->student)
                ->get(route('student.my-courses', ['tab' => 'completed']))
                ->assertOk()
                ->assertSee($this->course->title)
                ->assertSee('Có chứng chỉ');

            $this->actingAs($this->student)
                ->get(route('student.my-courses', ['tab' => 'wishlist']))
                ->assertOk();

            $this->actingAs($this->student)
                ->get(route('certificates.index'))
                ->assertOk()
                ->assertSee($this->course->title);
        } finally {
            app()->setLocale($previousLocale);
        }
    }

    public function test_notifications_page_and_mark_read(): void
    {
        $this->actingAs($this->course->instructor);
        $this->actingAs($this->student)->post(route('comments.store', $this->video1), ['content' => 'Câu hỏi để có thông báo']);

        $instructor = $this->course->instructor;
        $notification = $instructor->notifications()->firstOrFail();

        $this->actingAs($instructor)->get(route('notifications.index'))->assertOk()->assertSee('vừa đặt câu hỏi');
        $this->actingAs($instructor)->get(route('notifications.show', $notification->id))->assertRedirect();
        $this->assertNotNull($notification->fresh()->read_at);
    }
}
