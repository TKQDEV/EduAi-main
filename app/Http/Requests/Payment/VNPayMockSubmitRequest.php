<?php

namespace App\Http\Requests\Payment;

use App\Services\VNPayService;
use Illuminate\Foundation\Http\FormRequest;

/** Người dùng chọn kết quả ở cổng giả lập (chỉ khi chưa cấu hình VNPAY_TMN_CODE, ngược lại 404) */
class VNPayMockSubmitRequest extends FormRequest
{
    public function authorize(): bool
    {
        abort_unless(app(VNPayService::class)->isMock(), 404);

        return true;
    }

    public function rules(): array
    {
        return [
            'result' => ['required', 'in:success,cancel,insufficient'],
            'bank' => ['required', 'string', 'max:20'],
        ];
    }

    /**
     * Tham số gốc đã ký của URL thanh toán (chữ ký được kiểm tra ở service, sai -> 400).
     */
    public function params(): mixed
    {
        return $this->input('params', []);
    }
}
