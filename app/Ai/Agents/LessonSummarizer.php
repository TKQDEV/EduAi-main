<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Attributes\Temperature;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;

/**
 * Tóm tắt bài học + tạo flashcard ôn tập. Chạy qua queue một lần, kết quả lưu ở lessons.ai_summary.
 */
#[Temperature(0.3)]
class LessonSummarizer implements Agent, HasStructuredOutput
{
    use Promptable;

    public function instructions(): string
    {
        return <<<'PROMPT'
        Bạn tóm tắt bài học cho học viên ôn tập, viết bằng tiếng Việt và chỉ dựa trên nội dung được cung cấp (không thêm kiến thức ngoài bài).
        - summary: đoạn tóm tắt 80-150 từ.
        - key_points: 3-7 ý chính, mỗi ý một câu ngắn.
        - flashcards: 4-8 thẻ; front là câu hỏi hoặc thuật ngữ, back là câu trả lời / định nghĩa ngắn gọn.
        PROMPT;
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'summary' => $schema->string()->required(),
            'key_points' => $schema->array()->items($schema->string())->required(),
            'flashcards' => $schema->array()->items($schema->object([
                'front' => $schema->string()->required(),
                'back' => $schema->string()->required(),
            ])->withoutAdditionalProperties())->required(),
        ];
    }
}
