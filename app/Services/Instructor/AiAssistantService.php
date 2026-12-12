<?php

namespace App\Services\Instructor;

use App\Exceptions\BusinessException;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use App\Repositories\Contracts\LessonRepositoryInterface;
use App\Services\AiService;
use Throwable;

/**
 * Công cụ AI cho giảng viên: sinh câu hỏi trắc nghiệm, viết nội dung giới thiệu khoá học.
 * AI chỉ đề xuất: giảng viên xem trước, chỉnh sửa rồi mới lưu.
 */
class AiAssistantService
{
    /** Nội dung nguồn tối thiểu (ký tự) để AI tạo câu hỏi */
    private const MIN_SOURCE_LENGTH = 100;

    public function __construct(
        private readonly AiService $ai,
        private readonly LessonRepositoryInterface $lessons,
        private readonly QuizEditorService $quizEditor,
    ) {}

    /**
     * Sinh câu hỏi từ nội dung các bài trong cùng chương (+ ghi chú thêm của giảng viên).
     *
     * @return list<array<string, mixed>>
     *
     * @throws BusinessException 422 thiếu nội dung, 503 AI bận, 502 AI trả kết quả không hợp lệ
     */
    public function generateQuiz(User $user, Lesson $lesson, int $count, string $difficulty, ?string $notes): array
    {
        $source = $this->quizSource($lesson, (string) $notes);
        if (mb_strlen(trim(strip_tags($source))) < self::MIN_SOURCE_LENGTH) {
            throw new BusinessException('Chương này chưa có đủ nội dung bài học để AI tạo câu hỏi. Hãy nhập nội dung tham khảo vào ô "Ghi chú thêm".');
        }

        try {
            $questions = $this->ai->generateQuiz($user, $source, $count, $difficulty);
        } catch (Throwable) {
            throw new BusinessException(AiService::busyMessage(), 503);
        }

        if (! $questions) {
            throw new BusinessException('AI chưa tạo được câu hỏi hợp lệ, vui lòng bấm "Tạo lại".', 502);
        }

        return $questions;
    }

    /**
     * Lưu các câu hỏi giảng viên đã duyệt trong modal xem trước. Trả về số câu đã lưu.
     *
     * @param  list<array{question: string, answers: list<string>, correct_index: int, explanation?: ?string}>  $items
     *
     * @throws BusinessException đáp án đúng nằm ngoài danh sách đáp án
     */
    public function storeQuiz(Lesson $lesson, array $items): int
    {
        foreach ($items as $i => $item) {
            if ($item['correct_index'] >= count($item['answers'])) {
                throw new BusinessException('Câu '.($i + 1).': đáp án đúng không hợp lệ.');
            }
        }

        $this->quizEditor->addMany($this->quizEditor->quizFor($lesson), $items);

        return count($items);
    }

    /**
     * Viết mô tả, "Bạn sẽ học được gì", yêu cầu đầu vào từ tiêu đề + ý chính.
     *
     * @return array<string, mixed>
     *
     * @throws BusinessException 503 khi AI bận
     */
    public function writeCourse(User $user, Course $course, ?string $keyPoints): array
    {
        try {
            return $this->ai->writeCourse(
                $user,
                $course->title,
                (string) $keyPoints ?: (string) $course->short_description,
                $course->category?->name,
                config('eduverse.levels')[$course->level] ?? null,
            );
        } catch (Throwable) {
            throw new BusinessException(AiService::busyMessage(), 503);
        }
    }

    /** Nội dung nguồn: các bài video / tài liệu trong cùng chương với bài trắc nghiệm */
    private function quizSource(Lesson $lesson, string $notes): string
    {
        $parts = $this->lessons->contentLessonsInSection($lesson->section_id)
            ->map(fn (Lesson $l) => "## {$l->title}\n".strip_tags((string) $l->content)."\n".$l->transcript);

        if (trim($notes) !== '') {
            $parts->push("## Ghi chú của giảng viên\n".$notes);
        }

        return $parts->implode("\n\n");
    }
}
