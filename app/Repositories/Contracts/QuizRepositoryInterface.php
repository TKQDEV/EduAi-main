<?php

namespace App\Repositories\Contracts;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;

/**
 * Truy vấn dữ liệu Quiz.
 */
interface QuizRepositoryInterface extends BaseRepositoryInterface
{
    /* ---------------- Học viên làm bài ---------------- */

    public function hasQuestions(Quiz $quiz): bool;

    /** Nạp số câu hỏi (questions_count) */
    public function loadQuestionCount(Quiz $quiz): Quiz;

    /** Nạp câu hỏi + đáp án KHÔNG kèm cờ đúng/sai (màn hình làm bài) */
    public function loadQuestionsForTaking(Quiz $quiz): Quiz;

    /** Nạp câu hỏi + đáp án đầy đủ (màn hình kết quả) */
    public function loadQuestionsWithAnswersForResult(Quiz $quiz): Quiz;

    /** Nạp câu hỏi + đáp án + bài -> chương -> khoá (chấm điểm) */
    public function loadForGrading(Quiz $quiz): Quiz;

    /* ---------------- Chứng chỉ ---------------- */

    /**
     * ID mọi quiz thuộc các bài học của khoá học.
     *
     * @return list<int>
     */
    public function idsForCourse(Course $course): array;

    //

    /* ---------------- Giảng viên: soạn câu hỏi ---------------- */

    /**
     * Quiz của bài học; chưa có thì tạo với giá trị mặc định.
     *
     * @param  array<string, mixed>  $defaults
     */
    public function firstOrCreateForLesson(Lesson $lesson, array $defaults): Quiz;

    /**
     * Tạo hoặc cập nhật cấu hình quiz của bài học (điểm đạt, thời gian).
     *
     * @param  array<string, mixed>  $attributes
     */
    public function upsertForLesson(Lesson $lesson, array $attributes): Quiz;

    /** Nạp câu hỏi + đáp án (đáp án theo id) cho trình soạn câu hỏi */
    public function loadQuestionsWithAnswers(Quiz $quiz): Quiz;

    public function attemptsCount(Quiz $quiz): int;
}
