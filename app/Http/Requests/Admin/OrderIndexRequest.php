<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

/**
 * Bộ lọc đơn hàng (?q=&status=&from=&to=&method=), dùng cho cả danh sách lẫn xuất Excel.
 * Trạng thái / ngày không hợp lệ được bỏ qua thay vì báo lỗi.
 */
class OrderIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:20'],
            'from' => ['nullable', 'string', 'max:30'],
            'to' => ['nullable', 'string', 'max:30'],
            'method' => ['nullable', 'string', 'max:20'],
        ];
    }

    /** @return array{q: string, status: string, from: ?Carbon, to: ?Carbon, method: ?string} */
    public function filters(): array
    {
        $status = (string) $this->validated('status');

        return [
            'q' => trim((string) $this->validated('q')),
            'status' => array_key_exists($status, config('eduverse.order_statuses')) ? $status : '',
            'from' => rescue(fn () => $this->date('from')?->startOfDay(), null, false),
            'to' => rescue(fn () => $this->date('to')?->endOfDay(), null, false),
            'method' => $this->filled('method') ? (string) $this->validated('method') : null,
        ];
    }
}
