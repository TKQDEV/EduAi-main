<?php

namespace App\Http\Requests\Student;

/** Vị trí xem video (giây), gửi mỗi 10 giây từ trình phát (AJAX / sendBeacon) */
class LessonPositionRequest extends LessonAccessRequest
{
    public function rules(): array
    {
        return [
            'position' => ['required', 'integer', 'min:0', 'max:86400'],
        ];
    }
}
