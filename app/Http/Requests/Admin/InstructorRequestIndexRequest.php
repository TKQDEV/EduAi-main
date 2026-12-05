<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Bộ lọc danh sách đơn đăng ký giảng viên (?status=pending|approved|rejected|all&q=).
 * Trạng thái không hợp lệ quay về "pending".
 */
class InstructorRequestIndexRequest extends FormRequest
{
    public const STATUSES = ['pending', 'approved', 'rejected', 'all'];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:20'],
        ];
    }

    /** @return array{q: string, status: string} */
    public function filters(): array
    {
        $status = (string) ($this->validated('status') ?? 'pending');

        return [
            'q' => trim((string) $this->validated('q')),
            'status' => in_array($status, self::STATUSES, true) ? $status : 'pending',
        ];
    }
}
