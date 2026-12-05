<?php

namespace App\Repositories\Contracts;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Support\Collection;

/**
 * Truy vấn dữ liệu Question.
 */
interface QuestionRepositoryInterface extends BaseRepositoryInterface
{
    /* ---------------- Giảng viên: soạn câu hỏi ---------------- */

    /** @param  array<string, mixed>  $attributes */
    public function createForQuiz(Quiz $quiz, array $attributes): Question;

    /** sort_order lớn nhất trong bài trắc nghiệm (0 khi chưa có câu hỏi) */
    public function maxSortOrder(Quiz $quiz): int;

    /**
     * Thay toàn bộ đáp án của câu hỏi (đơn giản, tránh lệch chỉ số khi thêm/bớt đáp án).
     *
     * @param  list<string>  $answers
     * @param  int  $correctIndex  vị trí đáp án đúng trong $answers
     */
    public function replaceAnswers(Question $question, array $answers, int $correctIndex): void;

    /** @return Collection<int, int> */
    public function idsForQuiz(Quiz $quiz): Collection;

    public function updateSortOrder(int $id, int $sortOrder): void;
}
