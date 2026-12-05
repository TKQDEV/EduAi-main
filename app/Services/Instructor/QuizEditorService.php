<?php

namespace App\Services\Instructor;

use App\Exceptions\BusinessException;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Quiz;
use App\Repositories\Contracts\QuestionRepositoryInterface;
use App\Repositories\Contracts\QuizRepositoryInterface;
use Illuminate\Support\Facades\DB;

/**
 * Soạn câu hỏi cho bài trắc nghiệm: mỗi câu 2–6 đáp án, đúng một đáp án đúng.
 */
class QuizEditorService
{
    /** Điểm đạt mặc định khi bài trắc nghiệm chưa có cấu hình */
    public const DEFAULT_PASS_SCORE = 70;

    public function __construct(
        private readonly QuizRepositoryInterface $quizzes,
        private readonly QuestionRepositoryInterface $questions,
    ) {}

    /** Bài trắc nghiệm của bài học (tạo mới nếu chưa có) */
    public function quizFor(Lesson $lesson): Quiz
    {
        return $this->quizzes->firstOrCreateForLesson($lesson, ['pass_score' => self::DEFAULT_PASS_SCORE]);
    }

    /**
     * Dữ liệu trang soạn câu hỏi: quiz kèm câu hỏi + đáp án (hiện cả đáp án đúng), số lượt làm bài.
     *
     * @return array{quiz: Quiz, attemptsCount: int}
     */
    public function editorData(Lesson $lesson): array
    {
        $quiz = $this->quizzes->loadQuestionsWithAnswers($this->quizFor($lesson));
        $quiz->questions->each(fn ($q) => $q->answers->each->makeVisible('is_correct'));

        return ['quiz' => $quiz, 'attemptsCount' => $this->quizzes->attemptsCount($quiz)];
    }

    /**
     * Thêm câu hỏi vào cuối bài.
     *
     * @param  list<string>  $answers
     */
    public function addQuestion(Lesson $lesson, string $content, ?string $explanation, array $answers, int $correct): Question
    {
        $quiz = $this->quizFor($lesson);

        return DB::transaction(function () use ($quiz, $content, $explanation, $answers, $correct) {
            $question = $this->questions->createForQuiz($quiz, [
                'content' => $content,
                'explanation' => $explanation,
                'sort_order' => $this->questions->maxSortOrder($quiz) + 1,
            ]);
            $this->questions->replaceAnswers($question, $answers, $correct);

            return $question;
        });
    }

    /** @param  list<string>  $answers */
    public function updateQuestion(Question $question, string $content, ?string $explanation, array $answers, int $correct): Question
    {
        return DB::transaction(function () use ($question, $content, $explanation, $answers, $correct) {
            $this->questions->update($question, ['content' => $content, 'explanation' => $explanation]);
            $this->questions->replaceAnswers($question, $answers, $correct);

            return $question;
        });
    }

    public function deleteQuestion(Question $question): void
    {
        $this->questions->delete($question);
    }

    /**
     * Lưu thứ tự câu hỏi sau khi kéo thả: phải gửi đủ và đúng các câu của bài.
     *
     * @param  list<int>  $ids
     *
     * @throws BusinessException
     */
    public function reorder(Lesson $lesson, array $ids): void
    {
        $quiz = $this->quizFor($lesson);

        if (collect($ids)->sort()->values()->all() !== $this->questions->idsForQuiz($quiz)->sort()->values()->all()) {
            throw new BusinessException('Dữ liệu sắp xếp không khớp với danh sách câu hỏi hiện tại. Vui lòng tải lại trang.');
        }

        DB::transaction(fn () => collect($ids)->each(fn ($id, $i) => $this->questions->updateSortOrder($id, $i + 1)));
    }

    /**
     * Lưu nhiều câu hỏi (VD do AI gợi ý) vào cuối bài trong một transaction.
     *
     * @param  list<array{question: string, answers: list<string>, correct_index: int, explanation?: ?string}>  $items
     */
    public function addMany(Quiz $quiz, array $items): void
    {
        DB::transaction(function () use ($quiz, $items) {
            $order = $this->questions->maxSortOrder($quiz);

            foreach ($items as $item) {
                $question = $this->questions->createForQuiz($quiz, [
                    'content' => $item['question'],
                    'explanation' => $item['explanation'] ?? null,
                    'sort_order' => ++$order,
                ]);
                $this->questions->replaceAnswers($question, array_values($item['answers']), (int) $item['correct_index']);
            }
        });
    }
}
