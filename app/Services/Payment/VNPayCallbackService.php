<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\CheckoutService;
use App\Services\VNPayService;
use Illuminate\Support\Facades\Log;

/**
 * Xử lý dữ liệu VNPay gửi về (Return URL, IPN) và cổng thanh toán giả lập.
 * Chữ ký luôn được kiểm tra bằng VNPayService trước khi đụng tới đơn hàng.
 */
class VNPayCallbackService
{
    public function __construct(
        private readonly VNPayService $vnpay,
        private readonly CheckoutService $checkout,
        private readonly OrderRepositoryInterface $orders,
    ) {}

    /**
     * Return URL: chỉ hiển thị kết quả; việc xác nhận đơn do IPN đảm nhiệm
     * (trừ khi bật vnpay.confirm_on_return cho môi trường localhost).
     *
     * @param  array<string, mixed>  $params
     * @return array{url: string, error: ?string} trang chuyển tới + thông báo lỗi (nếu có)
     */
    public function handleReturn(array $params): array
    {
        if (! $this->vnpay->verify($params)) {
            return ['url' => route('orders.index'), 'error' => 'Dữ liệu thanh toán không hợp lệ (sai chữ ký).'];
        }

        $order = $this->orders->findByCode((string) ($params['vnp_TxnRef'] ?? ''));

        if (! $order || ! $this->amountMatches($order, $params)) {
            return ['url' => route('orders.index'), 'error' => 'Không tìm thấy đơn hàng tương ứng hoặc số tiền không khớp.'];
        }

        if ($this->vnpay->isSuccess($params)) {
            if (config('vnpay.confirm_on_return')) {
                $this->checkout->markPaid($order, $params);
            }

            return ['url' => route('checkout.result', $order), 'error' => null];
        }

        $this->checkout->markFailed($order, $params);

        return ['url' => route('checkout.result', $order), 'error' => VNPayService::message($params['vnp_ResponseCode'] ?? null)];
    }

    /**
     * IPN: xử lý dữ liệu VNPay gọi server-to-server, trả về mã phản hồi {RspCode, Message} theo đặc tả VNPay.
     * Đây là nơi chính thức chuyển đơn sang "đã thanh toán".
     *
     * @param  array<string, mixed>  $params
     * @return array{RspCode: string, Message: string}
     */
    public function handleIpn(array $params): array
    {
        try {
            if (! $this->vnpay->verify($params)) {
                return ['RspCode' => '97', 'Message' => 'Invalid signature'];
            }

            $order = $this->orders->findByCode((string) ($params['vnp_TxnRef'] ?? ''));

            if (! $order) {
                return ['RspCode' => '01', 'Message' => 'Order not found'];
            }

            if (! $this->amountMatches($order, $params)) {
                return ['RspCode' => '04', 'Message' => 'Invalid amount'];
            }

            if (! $order->isPending()) {
                return ['RspCode' => '02', 'Message' => 'Order already confirmed'];
            }

            if ($this->vnpay->isSuccess($params)) {
                $this->checkout->markPaid($order, $params);
            } else {
                $this->checkout->markFailed($order, $params);
            }

            return ['RspCode' => '00', 'Message' => 'Confirm Success'];
        } catch (\Throwable $e) {
            Log::error('VNPay IPN lỗi', ['error' => $e->getMessage(), 'params' => $params]);

            return ['RspCode' => '99', 'Message' => 'Unknown error'];
        }
    }

    /**
     * Dữ liệu trang cổng giả lập.
     *
     * @param  array<string, mixed>  $params
     * @return array{params: array<string, mixed>, valid: bool, order: ?Order, amount: int|float}
     */
    public function mockPage(array $params): array
    {
        $valid = $this->vnpay->verify($params);
        $order = $valid ? $this->orders->findByCode((string) ($params['vnp_TxnRef'] ?? ''), ['items']) : null;

        return [
            'params' => $params,
            'valid' => $valid && $order,
            'order' => $order,
            'amount' => (int) ($params['vnp_Amount'] ?? 0) / 100,
        ];
    }

    /**
     * Người dùng chọn kết quả ở cổng giả lập: gửi IPN nội bộ rồi trả về Return URL như VNPay thật.
     *
     * @param  mixed  $params  tham số gốc đã ký của URL thanh toán
     * @param  string  $result  success | cancel | insufficient
     */
    public function mockSubmit(mixed $params, string $result, string $bank): string
    {
        abort_unless(is_array($params) && $this->vnpay->verify($params), 400, 'Chữ ký không hợp lệ.');

        $code = ['success' => '00', 'cancel' => '24', 'insufficient' => '51'][$result];

        $response = $this->vnpay->sign([
            'vnp_Amount' => $params['vnp_Amount'],
            'vnp_BankCode' => $bank,
            'vnp_BankTranNo' => $code === '00' ? 'VNP'.random_int(10000000, 99999999) : null,
            'vnp_CardType' => 'ATM',
            'vnp_OrderInfo' => $params['vnp_OrderInfo'] ?? '',
            'vnp_PayDate' => now('Asia/Ho_Chi_Minh')->format('YmdHis'),
            'vnp_ResponseCode' => $code,
            'vnp_TmnCode' => $params['vnp_TmnCode'],
            'vnp_TransactionNo' => $code === '00' ? (string) random_int(14000000, 14999999) : '0',
            'vnp_TransactionStatus' => $code === '00' ? '00' : '02',
            'vnp_TxnRef' => $params['vnp_TxnRef'],
        ]);

        // Giả lập VNPay gọi IPN về hệ thống trước khi chuyển hướng trình duyệt
        $this->handleIpn($response);

        return route('payment.vnpay.return', $response);
    }

    /** Số tiền VNPay gửi về (× 100) khớp tổng đơn */
    private function amountMatches(Order $order, array $params): bool
    {
        return (int) ($params['vnp_Amount'] ?? 0) === $order->total * 100;
    }
}
