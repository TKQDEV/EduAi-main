<?php

namespace App\Http\Requests\Admin;

use App\Services\Admin\ReportService;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Kỳ báo cáo doanh thu (?preset=...&from=...&to=...).
 * Preset không hợp lệ quay về "30d"; ngày không đọc được sẽ dùng mặc định (xử lý ở ReportService).
 */
class ReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $preset = $this->input('preset');

        $this->merge(['preset' => is_string($preset) && array_key_exists($preset, ReportService::PRESETS) ? $preset : '30d']);
    }

    public function rules(): array
    {
        return [
            'preset' => ['required', 'string'],
            'from' => ['nullable', 'string', 'max:30'],
            'to' => ['nullable', 'string', 'max:30'],
        ];
    }

    /** @return array{preset: string, from: ?string, to: ?string} */
    public function period(): array
    {
        return [
            'preset' => $this->validated('preset'),
            'from' => $this->validated('from'),
            'to' => $this->validated('to'),
        ];
    }
}
