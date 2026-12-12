<?php

namespace App\Http\Requests\Payment;

use App\Services\VNPayService;
use Illuminate\Foundation\Http\FormRequest;

/** Yêu cầu gửi kết quả từ cổng giả lập; chỉ hoạt động khi mock được bật trong config. */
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
            'bank' => ['required', 'in:NCB,VCB,TCB,BIDV,VISA,QR'],
        ];
    }

    /** Tham số gốc đã ký của URL thanh toán; service sẽ xác minh chữ ký và merchant. */
    public function params(): mixed
    {
        return $this->input('params', []);
    }
}
