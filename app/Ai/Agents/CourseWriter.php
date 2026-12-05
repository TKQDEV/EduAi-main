<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Attributes\Temperature;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;

/**
 * Viết nội dung giới thiệu khoá học từ tiêu đề + vài ý chính của giảng viên.
 */
#[Temperature(0.7)]
class CourseWriter implements Agent, HasStructuredOutput
{
    use Promptable;

    public function instructions(): string
    {
        return <<<'PROMPT'
        Bạn là copywriter chuyên viết trang giới thiệu khoá học trực tuyến bằng tiếng Việt, giọng văn chuyên nghiệp, truyền cảm hứng nhưng trung thực.
        - Không hứa hẹn quá mức (không cam kết việc làm, thu nhập), không bịa chứng chỉ hay số liệu.
        - short_description: 1-2 câu, tối đa 300 ký tự.
        - description: HTML đơn giản, chỉ dùng các thẻ <h2>, <h3>, <p>, <ul>, <ol>, <li>, <strong>, <em>; 250-500 từ; gồm giới thiệu, khoá học dành cho ai, nội dung chính.
        - what_you_learn: 4-8 mục, mỗi mục là một kết quả cụ thể bắt đầu bằng động từ, tối đa 150 ký tự.
        - requirements: 1-4 mục kiến thức/công cụ cần chuẩn bị, tối đa 150 ký tự mỗi mục.
        - meta_description: mô tả SEO 140-160 ký tự.
        PROMPT;
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'short_description' => $schema->string()->required(),
            'description' => $schema->string()->required(),
            'what_you_learn' => $schema->array()->items($schema->string())->required(),
            'requirements' => $schema->array()->items($schema->string())->required(),
            'meta_description' => $schema->string()->required(),
        ];
    }
}
