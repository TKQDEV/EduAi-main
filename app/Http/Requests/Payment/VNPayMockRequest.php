<?php

namespace App\Http\Requests\Payment;

use App\Services\VNPayService;

/** Trang cổng thanh toán giả lập: chỉ mở khi chưa cấu hình VNPAY_TMN_CODE (ngược lại 404) */
class VNPayMockRequest extends VNPayCallbackRequest
{
    public function authorize(): bool
    {
        abort_unless(app(VNPayService::class)->isMock(), 404);

        return true;
    }
}
