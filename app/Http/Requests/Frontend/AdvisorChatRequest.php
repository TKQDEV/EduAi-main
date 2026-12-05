<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

/** Tin nhắn gửi chatbot tư vấn khoá học (khách cũng dùng được) */
class AdvisorChatRequest extends FormRequest
{
    /** Tắt AI -> ẩn hẳn endpoint (404), kiểm tra trước khi validate */
    public function authorize(): bool
    {
        abort_unless(ai_enabled(), 404);

        return true;
    }

    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'min:2', 'max:1000'],
        ];
    }

    /** Nội dung tin nhắn đã cắt khoảng trắng hai đầu */
    public function chatMessage(): string
    {
        return trim($this->validated('message'));
    }
}
