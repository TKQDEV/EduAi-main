<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Str;

/**
 * Tích hợp VNPay phiên bản 2.1.0.
 *
 * - Tạo URL thanh toán: tham số sắp xếp theo khoá, nối dạng query string (urlencode),
 *   ký HMAC-SHA512 bằng vnp_HashSecret, gắn vào vnp_SecureHash.
 * - Return URL / IPN: bỏ vnp_SecureHash(+Type), ký lại phần còn lại và so khớp.
 *
 * Khi chưa cấu hình VNPAY_TMN_CODE, dịch vụ chạy ở chế độ giả lập: URL thanh toán trỏ tới
 * trang /payment/vnpay/mock trong hệ thống, chữ ký vẫn được tạo và kiểm tra như thật.
 */
class VNPayService
{
    /** Mã phản hồi vnp_ResponseCode thường gặp */
    public const RESPONSE_MESSAGES = [
        '00' => 'Giao dịch thành công.',
        '07' => 'Trừ tiền thành công nhưng giao dịch bị nghi ngờ gian lận.',
        '09' => 'Thẻ/Tài khoản chưa đăng ký dịch vụ InternetBanking.',
        '10' => 'Xác thực thông tin thẻ/tài khoản không đúng quá 3 lần.',
        '11' => 'Đã hết thời gian chờ thanh toán.',
        '12' => 'Thẻ/Tài khoản bị khoá.',
        '13' => 'Nhập sai mật khẩu xác thực giao dịch (OTP).',
        '24' => 'Bạn đã huỷ giao dịch.',
        '51' => 'Tài khoản không đủ số dư.',
        '65' => 'Tài khoản đã vượt quá hạn mức giao dịch trong ngày.',
        '75' => 'Ngân hàng thanh toán đang bảo trì.',
        '79' => 'Nhập sai mật khẩu thanh toán quá số lần quy định.',
        '99' => 'Lỗi không xác định.',
    ];

    public function isMock(): bool
    {
        return blank(config('vnpay.tmn_code'));
    }

    public function tmnCode(): string
    {
        return $this->isMock() ? 'EDUVERSE' : (string) config('vnpay.tmn_code');
    }

    private function secret(): string
    {
        return $this->isMock() ? (string) config('vnpay.mock_secret') : (string) config('vnpay.hash_secret');
    }

    /** Tạo link chuyển người dùng sang cổng thanh toán */
    public function createPaymentUrl(Order $order, string $ipAddress): string
    {
        $now = now('Asia/Ho_Chi_Minh');

        $params = [
            'vnp_Version' => config('vnpay.version'),
            'vnp_Command' => 'pay',
            'vnp_TmnCode' => $this->tmnCode(),
            'vnp_Amount' => $order->total * 100, // VNPay yêu cầu số tiền × 100
            'vnp_CurrCode' => 'VND',
            'vnp_TxnRef' => $order->code,
            'vnp_OrderInfo' => 'Thanh toan don hang '.$order->code,
            'vnp_OrderType' => 'other',
            'vnp_Locale' => config('vnpay.locale'),
            'vnp_ReturnUrl' => route('payment.vnpay.return'),
            'vnp_IpAddr' => $ipAddress,
            'vnp_CreateDate' => $now->format('YmdHis'),
            'vnp_ExpireDate' => $now->copy()->addMinutes(config('vnpay.expire_minutes'))->format('YmdHis'),
        ];

        $query = $this->buildQuery($params);
        $base = $this->isMock() ? route('payment.vnpay.mock') : config('vnpay.url');

        return $base.'?'.$query.'&vnp_SecureHash='.$this->hash($query);
    }

    /** Ký bộ tham số (dùng cho cổng giả lập khi tạo dữ liệu trả về) */
    public function sign(array $params): array
    {
        $params = $this->onlyVnpParams($params);
        $params['vnp_SecureHash'] = $this->hash($this->buildQuery($params));

        return $params;
    }

    /** Kiểm tra chữ ký vnp_SecureHash của dữ liệu VNPay gửi về */
    public function verify(array $params): bool
    {
        $received = (string) ($params['vnp_SecureHash'] ?? '');

        if ($received === '') {
            return false;
        }

        $expected = $this->hash($this->buildQuery($this->onlyVnpParams($params)));

        return hash_equals($expected, strtolower($received));
    }

    public function isSuccess(array $params): bool
    {
        return ($params['vnp_ResponseCode'] ?? null) === '00'
            && ($params['vnp_TransactionStatus'] ?? '00') === '00';
    }

    public static function message(?string $code): string
    {
        return self::RESPONSE_MESSAGES[$code] ?? 'Giao dịch không thành công (mã '.($code ?? '?').').';
    }

    /** Chỉ giữ tham số vnp_*, bỏ chữ ký, sắp xếp theo khoá */
    private function onlyVnpParams(array $params): array
    {
        $params = array_filter(
            $params,
            fn ($value, $key) => Str::startsWith($key, 'vnp_')
                && ! in_array($key, ['vnp_SecureHash', 'vnp_SecureHashType'], true)
                && $value !== null && $value !== '',
            ARRAY_FILTER_USE_BOTH
        );
        ksort($params);

        return $params;
    }

    /** Nối tham số đúng định dạng VNPay: key=value&... với urlencode */
    private function buildQuery(array $params): string
    {
        ksort($params);

        return collect($params)
            ->map(fn ($value, $key) => urlencode((string) $key).'='.urlencode((string) $value))
            ->implode('&');
    }

    private function hash(string $data): string
    {
        return hash_hmac('sha512', $data, $this->secret());
    }
}
