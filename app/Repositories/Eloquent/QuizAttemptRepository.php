<?php

namespace App\Repositories\Eloquent;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Repositories\Contracts\QuizAttemptRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class QuizAttemptRepository extends BaseRepository implements QuizAttemptRepositoryInterface
{
    protected function model(): string
    {
        return QuizAttempt::class;
    }

    public function submittedForUser(User $user, Quiz $quiz): Collection
    {
        return QuizAttempt::where('user_id', $user->id)->where('quiz_id', $quiz->id)
            ->whereNotNull('submitted_at')->latest('submitted_at')->get();
    }

    public function latestOpenForUser(User $user, Quiz $quiz): ?QuizAttempt
    {
        return QuizAttempt::where('user_id', $user->id)->where('quiz_id', $quiz->id)
            ->whereNull('submitted_at')->latest('id')->first();
    }

    public function countPassedQuizzes(User $user, iterable $quizIds): int
    {
        return QuizAttempt::where('user_id', $user->id)->whereIn('quiz_id', $quizIds)->where('passed', true)
            ->distinct()->count('quiz_id');
    }
}
