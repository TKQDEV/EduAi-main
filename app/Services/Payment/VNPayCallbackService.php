<?php

namespace App\Services\Payment;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\CheckoutService;
use App\Services\VNPayService;
use Illuminate\Support\Facades\Log;

/** Xử lý Return URL, IPN và luồng cổng giả lập VNPay. */
class VNPayCallbackService
{
    public function __construct(
        private readonly VNPayService $vnpay,
        private readonly CheckoutService $checkout,
        private readonly OrderRepositoryInterface $orders,
    ) {}

    /**
     * Return URL: chỉ xác nhận tại đây khi bật rõ ràng vnpay.confirm_on_return.
     * Trong production, IPN là nguồn xác nhận chính thức.
     *
     * @param  array<string, mixed>  $params
     * @return array{url: string, error: ?string}
     */
    public function handleReturn(array $params): array
    {
        if (! $this->vnpay->verify($params) || ! $this->merchantMatches($params)) {
            return [
                'url' => route('orders.index'),
                'error' => __('payment.errors.invalid_signature'),
            ];
        }

        $order = $this->orders->findByCode((string) ($params['vnp_TxnRef'] ?? ''));

        if (! $order || ! $this->amountMatches($order, $params)) {
            return [
                'url' => route('orders.index'),
                'error' => __('payment.errors.order_amount_mismatch'),
            ];
        }

        if ($this->vnpay->isSuccess($params)) {
            if (config('vnpay.confirm_on_return', false)) {
                $this->checkout->markPaid($order, $params);
            }

            return ['url' => route('checkout.result', $order), 'error' => null];
        }

        // Mã 07 có thể đã trừ tiền nhưng bị cảnh báo rủi ro: giữ đơn pending để đối soát,
        // không mở nút thanh toán lại khiến người dùng có nguy cơ bị trừ tiền lần nữa.
        if (($params['vnp_ResponseCode'] ?? null) !== '07') {
            $this->checkout->markFailed($order, $params);
        }

        return [
            'url' => route('checkout.result', $order),
            'error' => VNPayService::message($params['vnp_ResponseCode'] ?? null),
        ];
    }

    /** IPN: trả về mã phản hồi cố định theo giao thức VNPay, không dịch các Message này. */
    public function handleIpn(array $params): array
    {
        try {
            if (! $this->vnpay->verify($params) || ! $this->merchantMatches($params)) {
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
            } elseif (($params['vnp_ResponseCode'] ?? null) !== '07') {
                // Mã 07 cần giữ pending để đối soát vì phía ngân hàng có thể đã trừ tiền.
                $this->checkout->markFailed($order, $params);
            }

            return ['RspCode' => '00', 'Message' => 'Confirm Success'];
        } catch (\Throwable $e) {
            Log::error('VNPay IPN error', ['error' => $e->getMessage(), 'params' => $params]);

            return ['RspCode' => '99', 'Message' => 'Unknown error'];
        }
    }

    /** Dữ liệu trang cổng giả lập. */
    public function mockPage(array $params): array
    {
        $signatureValid = $this->vnpay->verify($params)
            && $this->merchantMatches($params);
        $order = $signatureValid
            ? $this->orders->findByCode((string) ($params['vnp_TxnRef'] ?? ''), ['items'])
            : null;
        $valid = $order && $this->amountMatches($order, $params);

        return [
            'params' => $params,
            'valid' => (bool) $valid,
            'order' => $valid ? $order : null,
            'amount' => $valid ? ((int) $params['vnp_Amount'] / 100) : 0,
        ];
    }

    /** Người dùng chọn kết quả ở cổng giả lập: gọi IPN nội bộ rồi chuyển về Return URL. */
    public function mockSubmit(mixed $params, string $result, string $bank): string
    {
        abort_unless(
            is_array($params)
                && $this->vnpay->verify($params)
                && $this->merchantMatches($params),
            400,
            __('payment.errors.invalid_signature')
        );

        $order = $this->orders->findByCode((string) ($params['vnp_TxnRef'] ?? ''));

        abort_unless(
            $order && $this->amountMatches($order, $params),
            400,
            __('payment.errors.order_amount_mismatch')
        );

        $codes = ['success' => '00', 'cancel' => '24', 'insufficient' => '51'];
        abort_unless(isset($codes[$result]), 422);
        $code = $codes[$result];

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

        // Giả lập VNPay gọi IPN nội bộ trước khi chuyển hướng trình duyệt.
        $this->handleIpn($response);

        return route('payment.vnpay.return', $response);
    }

    private function merchantMatches(array $params): bool
    {
        $merchantCode = $params['vnp_TmnCode'] ?? null;

        return is_string($merchantCode)
            && $merchantCode !== ''
            && hash_equals($this->vnpay->tmnCode(), $merchantCode);
    }

    /** VNPay gửi số tiền theo đơn vị × 100; chỉ chấp nhận chuỗi số nguyên hợp lệ. */
    private function amountMatches(Order $order, array $params): bool
    {
        $amount = $params['vnp_Amount'] ?? null;

        if (! is_string($amount) && ! is_int($amount)) {
            return false;
        }

        if (! preg_match('/\A[0-9]+\z/', (string) $amount)) {
            return false;
        }

        return (int) $amount === ((int) $order->total * 100);
    }
}
