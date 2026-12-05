<?php

namespace App\Repositories\Contracts;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * Truy vấn dữ liệu QuizAttempt.
 */
interface QuizAttemptRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Các lượt đã nộp của người dùng cho quiz, mới nộp trước.
     *
     * @return Collection<int, QuizAttempt>
     */
    public function submittedForUser(User $user, Quiz $quiz): Collection;

    /** Lượt chưa nộp gần nhất của người dùng cho quiz */
    public function latestOpenForUser(User $user, Quiz $quiz): ?QuizAttempt;

    /**
     * Số quiz (không trùng) trong danh sách mà người dùng đã đạt ít nhất một lần.
     *
     * @param  iterable<int>  $quizIds
     */
    public function countPassedQuizzes(User $user, iterable $quizIds): int;

    //
}
