<?php

namespace App\Repositories\Eloquent;

use App\Models\Question;
use App\Models\Quiz;
use App\Repositories\Contracts\QuestionRepositoryInterface;
use Illuminate\Support\Collection;

class QuestionRepository extends BaseRepository implements QuestionRepositoryInterface
{
    protected function model(): string
    {
        return Question::class;
    }

    /* ---------------- Giảng viên: soạn câu hỏi ---------------- */

    public function createForQuiz(Quiz $quiz, array $attributes): Question
    {
        return $quiz->questions()->create($attributes);
    }

    public function maxSortOrder(Quiz $quiz): int
    {
        return (int) $quiz->questions()->max('sort_order');
    }

    public function replaceAnswers(Question $question, array $answers, int $correctIndex): void
    {
        $question->answers()->delete();

        foreach (array_values($answers) as $i => $content) {
            $question->answers()->create(['content' => $content, 'is_correct' => $i === $correctIndex]);
        }
    }

    public function idsForQuiz(Quiz $quiz): Collection
    {
        return $quiz->questions()->pluck('id');
    }

    public function updateSortOrder(int $id, int $sortOrder): void
    {
        Question::whereKey($id)->update(['sort_order' => $sortOrder]);
    }
}
