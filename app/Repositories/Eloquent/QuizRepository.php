<?php

namespace App\Repositories\Eloquent;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Repositories\Contracts\QuizRepositoryInterface;

class QuizRepository extends BaseRepository implements QuizRepositoryInterface
{
    protected function model(): string
    {
        return Quiz::class;
    }

    /* ---------------- Học viên làm bài ---------------- */

    public function hasQuestions(Quiz $quiz): bool
    {
        return $quiz->questions()->exists();
    }

    public function loadQuestionCount(Quiz $quiz): Quiz
    {
        return $quiz->loadCount('questions');
    }

    public function loadQuestionsForTaking(Quiz $quiz): Quiz
    {
        return $quiz->load('questions.answers:id,question_id,content');
    }

    public function loadQuestionsWithAnswersForResult(Quiz $quiz): Quiz
    {
        return $quiz->load('questions.answers');
    }

    public function loadForGrading(Quiz $quiz): Quiz
    {
        return $quiz->load('questions.answers', 'lesson.section.course');
    }

    /* ---------------- Chứng chỉ ---------------- */

    public function idsForCourse(Course $course): array
    {
        return Quiz::whereIn('lesson_id', $course->lessons()->select('lessons.id'))->pluck('id')->all();
    }

    /* ---------------- Giảng viên: soạn câu hỏi ---------------- */

    public function firstOrCreateForLesson(Lesson $lesson, array $defaults): Quiz
    {
        if (! $lesson->quiz) {
            $lesson->setRelation('quiz', $lesson->quiz()->create($defaults));
        }

        return $lesson->quiz;
    }

    public function upsertForLesson(Lesson $lesson, array $attributes): Quiz
    {
        return $lesson->quiz()->updateOrCreate([], $attributes);
    }

    public function loadQuestionsWithAnswers(Quiz $quiz): Quiz
    {
        return $quiz->load(['questions.answers' => fn ($q) => $q->orderBy('id')]);
    }

    public function attemptsCount(Quiz $quiz): int
    {
        return $quiz->attempts()->count();
    }
}
