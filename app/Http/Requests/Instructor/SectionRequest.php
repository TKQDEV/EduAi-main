<?php

namespace App\Http\Requests\Instructor;

/** Thêm / đổi tên chương trong builder giáo trình */
class SectionRequest extends ManageSectionRequest
{
    public function rules(): array
    {
        return ['title' => ['required', 'string', 'max:255']];
    }

    public function attributes(): array
    {
        return ['title' => 'tên chương'];
    }
}
