<?php

namespace App\Http\Requests\Student;

/** Câu hỏi gửi trợ lý AI của bài học (có thể tiếp tục một cuộc trò chuyện) */
class AiChatRequest extends AiLessonRequest
{
    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'min:2', 'max:1000'],
            'conversation_id' => ['nullable', 'string', 'max:64'],
        ];
    }

    public function chatMessage(): string
    {
        return trim($this->validated('message'));
    }

    public function conversationId(): ?string
    {
        return $this->validated('conversation_id');
    }
}
