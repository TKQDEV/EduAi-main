<?php

namespace App\Http\Requests\Student;

/** Xem lại lịch sử một cuộc trò chuyện với trợ lý AI */
class AiHistoryRequest extends AiLessonRequest
{
    public function rules(): array
    {
        return [
            'conversation_id' => ['nullable', 'string'],
        ];
    }

    public function conversationId(): string
    {
        return (string) $this->validated('conversation_id');
    }
}
