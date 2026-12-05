<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\QuizAttemptRequest;
use App\Http\Requests\Student\QuizStartRequest;
use App\Http\Requests\Student\QuizSubmitRequest;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\QuizService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function __construct(private readonly QuizService $quizzes) {}

    /** Bắt đầu (hoặc tiếp tục) một lượt làm bài */
    public function start(QuizStartRequest $request, Course $course, Quiz $quiz): RedirectResponse
    {
        $attempt = $this->quizzes->start($request->user(), $quiz);

        return redirect()->route('quiz.take', [$course, $attempt]);
    }

    /** Màn hình làm bài: từng câu, thanh tiến độ, đồng hồ đếm ngược */
    public function take(QuizAttemptRequest $request, Course $course, QuizAttempt $attempt): View|RedirectResponse
    {
        $page = $this->quizzes->takePage($request->user(), $course, $attempt);

        return match ($page['status']) {
            'open' => view('learning.quiz', $page['data']),
            // Hết giờ khi đang rời trang -> đã chấm luôn những gì đã có
            'expired' => redirect()->route('quiz.result', [$course, $attempt])->with('warning', 'Đã hết thời gian làm bài.'),
            default => redirect()->route('quiz.result', [$course, $attempt]),
        };
    }

    public function submit(QuizSubmitRequest $request, Course $course, QuizAttempt $attempt): RedirectResponse
    {
        $result = $this->quizzes->submitIfOpen($attempt, $request->answers());

        $redirect = redirect()->route('quiz.result', [$course, $attempt]);

        if ($result['late'] ?? false) {
            $redirect->with('warning', 'Bài nộp quá thời gian cho phép nên không được tính điểm.');
        }

        if ($result['progress']['certificate'] ?? null) {
            $redirect->with('certificate_url', route('certificates.show', $result['progress']['certificate']));
        }

        return $redirect;
    }

    /** Kết quả: điểm dạng vòng tròn, đáp án đúng và giải thích */
    public function result(QuizAttemptRequest $request, Course $course, QuizAttempt $attempt): View|RedirectResponse
    {
        $page = $this->quizzes->resultPage($request->user(), $course, $attempt);

        return $page ? view('learning.quiz-result', $page) : redirect()->route('quiz.take', [$course, $attempt]);
    }
}
