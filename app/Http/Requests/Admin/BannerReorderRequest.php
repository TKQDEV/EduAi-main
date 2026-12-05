<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** Kéo thả sắp xếp banner: danh sách id theo thứ tự mới */
class BannerReorderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:banners,id'],
        ];
    }

    /** @return list<int> */
    public function ids(): array
    {
        return array_map('intval', array_values($this->validated('ids')));
    }
}
