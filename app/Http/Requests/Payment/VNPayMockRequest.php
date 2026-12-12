<?php

namespace App\Http\Requests\Payment;

use App\Services\VNPayService;

/** Mock gateway chỉ mở khi chưa có TMN code và vnpay.mock_enabled được bật. */
class VNPayMockRequest extends VNPayCallbackRequest
{
    public function authorize(): bool
    {
        abort_unless(app(VNPayService::class)->isMock(), 404);

        return true;
    }
}
