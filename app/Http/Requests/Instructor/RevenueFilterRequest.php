<?php

namespace App\Http\Requests\Instructor;

use Illuminate\Foundation\Http\FormRequest;

/** Năm xem báo cáo doanh thu (2000 → năm nay; giá trị ngoài khoảng quay về năm nay) */
class RevenueFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route đã giới hạn role:instructor,admin
    }

    protected function prepareForValidation(): void
    {
        $year = $this->integer('year', now()->year);

        $this->merge(['year' => $year >= 2000 && $year <= now()->year ? $year : now()->year]);
    }

    public function rules(): array
    {
        return ['year' => ['required', 'integer', 'min:2000']];
    }

    public function year(): int
    {
        return (int) $this->validated('year');
    }
}
