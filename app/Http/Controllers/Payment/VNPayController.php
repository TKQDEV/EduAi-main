<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\VNPayCallbackRequest;
use App\Http\Requests\Payment\VNPayMockRequest;
use App\Http\Requests\Payment\VNPayMockSubmitRequest;
use App\Services\Payment\VNPayCallbackService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VNPayController extends Controller
{
    public function __construct(private readonly VNPayCallbackService $callbacks) {}

    /**
     * Return URL: VNPay chuyển trình duyệt người dùng về đây sau khi thanh toán.
     * Chỉ hiển thị kết quả; việc xác nhận đơn do IPN đảm nhiệm
     * (trừ khi bật vnpay.confirm_on_return cho môi trường localhost).
     */
    public function return(VNPayCallbackRequest $request): RedirectResponse
    {
        ['url' => $url, 'error' => $error] = $this->callbacks->handleReturn($request->params());

        return redirect()->to($url)->with(array_filter(['error' => $error]));
    }

    /**
     * IPN: VNPay gọi server-to-server để thông báo kết quả. Đây là nơi chính thức chuyển đơn sang "đã thanh toán".
     * Phải trả về JSON {RspCode, Message} theo đặc tả VNPay.
     */
    public function ipn(VNPayCallbackRequest $request): JsonResponse
    {
        return response()->json($this->callbacks->handleIpn($request->params()));
    }

    /** Cổng thanh toán giả lập (chỉ dùng khi chưa cấu hình VNPAY_TMN_CODE) */
    public function mock(VNPayMockRequest $request): View
    {
        return view('payment.vnpay-mock', $this->callbacks->mockPage($request->params()));
    }

    /** Người dùng chọn kết quả ở cổng giả lập: gửi IPN nội bộ rồi chuyển về Return URL như VNPay thật */
    public function mockSubmit(VNPayMockSubmitRequest $request): RedirectResponse
    {
        return redirect()->to($this->callbacks->mockSubmit(
            $request->params(),
            $request->validated('result'),
            $request->validated('bank'),
        ));
    }
}
