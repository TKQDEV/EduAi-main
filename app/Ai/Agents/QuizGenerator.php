<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Attributes\Temperature;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;

/**
 * Sinh câu hỏi trắc nghiệm 4 đáp án từ nội dung bài học (structured output).
 * Giảng viên luôn xem trước và chỉnh sửa trước khi lưu.
 */
#[Temperature(0.6)]
class QuizGenerator implements Agent, HasStructuredOutput
{
    use Promptable;

    public function instructions(): string
    {
        return <<<'PROMPT'
        Bạn là chuyên gia ra đề trắc nghiệm cho khoá học trực tuyến.
        - Viết bằng tiếng Việt. Mỗi câu hỏi có đúng 4 đáp án, chỉ 1 đáp án đúng; correct_index là vị trí (0-3) của đáp án đúng.
        - Câu hỏi phải bám sát nội dung được cung cấp, rõ ràng, không đánh đố; đáp án sai phải hợp lý (không vô lý dễ loại).
        - Không lặp câu hỏi, không dùng đáp án "Tất cả đều đúng/sai". Phân bố vị trí đáp án đúng ngẫu nhiên.
        - explanation giải thích ngắn gọn (1-2 câu) vì sao đáp án đúng.
        - Mỗi đáp án tối đa 200 ký tự.
        PROMPT;
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'questions' => $schema->array()->items($schema->object([
                'question' => $schema->string()->required(),
                'answers' => $schema->array()->items($schema->string())->min(4)->max(4)->required(),
                'correct_index' => $schema->integer()->min(0)->max(3)->required(),
                'explanation' => $schema->string()->required(),
            ])->withoutAdditionalProperties())->required(),
        ];
    }
}
