<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;
use LogicException;

/**
 * Tích hợp VNPay phiên bản 2.1.0 và cổng giả lập nội bộ.
 *
 * - Tạo URL: sắp xếp tham số, urlencode và ký HMAC-SHA512.
 * - Return URL / IPN: bỏ trường chữ ký, ký lại và so sánh an toàn.
 * - Mock chỉ hoạt động khi được cho phép rõ ràng trong config.
 */
class VNPayService
{
    public function isMock(): bool
    {
        return blank(config('vnpay.tmn_code'))
            && (bool) config('vnpay.mock_enabled', false);
    }

    public function tmnCode(): string
    {
        return $this->isMock()
            ? 'EDUVERSE'
            : (string) config('vnpay.tmn_code', '');
    }

    private function secret(): string
    {
        return $this->isMock()
            ? (string) config('vnpay.mock_secret', '')
            : (string) config('vnpay.hash_secret', '');
    }

    /** Ném lỗi cấu hình thay vì âm thầm chạy với merchant/secret rỗng. */
    private function assertConfigured(): void
    {
        if ($this->isMock()) {
            if (blank(config('vnpay.mock_secret'))) {
                throw new LogicException('VNPay mock secret is not configured.');
            }

            return;
        }

        if (blank(config('vnpay.tmn_code')) || blank(config('vnpay.hash_secret'))) {
            throw new LogicException('VNPay live credentials are not configured.');
        }
    }

    /** Tạo link chuyển người dùng sang cổng thanh toán. */
    public function createPaymentUrl(Order $order, string $ipAddress): string
    {
        $this->assertConfigured();

        $now = now('Asia/Ho_Chi_Minh');

        $params = [
            'vnp_Version' => config('vnpay.version'),
            'vnp_Command' => 'pay',
            'vnp_TmnCode' => $this->tmnCode(),
            'vnp_Amount' => $order->total * 100,
            'vnp_CurrCode' => 'VND',
            'vnp_TxnRef' => $order->code,
            'vnp_OrderInfo' => 'EduVerse order '.$order->code,
            'vnp_OrderType' => 'other',
            'vnp_Locale' => app()->getLocale() === 'en' ? 'en' : 'vn',
            'vnp_ReturnUrl' => route('payment.vnpay.return'),
            'vnp_IpAddr' => $ipAddress,
            'vnp_CreateDate' => $now->format('YmdHis'),
            'vnp_ExpireDate' => $now->copy()->addMinutes(config('vnpay.expire_minutes'))->format('YmdHis'),
        ];

        $query = $this->buildQuery($params);
        $base = $this->isMock() ? route('payment.vnpay.mock') : config('vnpay.url');

        return $base.'?'.$query.'&vnp_SecureHash='.$this->hash($query);
    }

    /** Ký bộ tham số, chủ yếu dùng để tạo phản hồi ở cổng giả lập. */
    public function sign(array $params): array
    {
        $this->assertConfigured();

        $params = $this->onlyVnpParams($params);
        $params['vnp_SecureHash'] = $this->hash($this->buildQuery($params));

        return $params;
    }

    /** Kiểm tra chữ ký vnp_SecureHash của dữ liệu VNPay gửi về. */
    public function verify(array $params): bool
    {
        if (! $this->hasUsableCredentials()) {
            return false;
        }

        $received = (string) ($params['vnp_SecureHash'] ?? '');

        if ($received === '') {
            return false;
        }

        $expected = $this->hash($this->buildQuery($this->onlyVnpParams($params)));

        return hash_equals($expected, strtolower($received));
    }

    /** Chỉ coi giao dịch thành công khi cả hai mã phản hồi đều hiện diện và bằng 00. */
    public function isSuccess(array $params): bool
    {
        return ($params['vnp_ResponseCode'] ?? null) === '00'
            && ($params['vnp_TransactionStatus'] ?? null) === '00';
    }

    /** Nội dung phản hồi được dịch theo locale hiện tại; mã IPN vẫn giữ nguyên chuẩn VNPay. */
    public static function message(?string $code): string
    {
        $key = 'payment.responses.'.($code ?? 'unknown');

        if (Lang::has($key)) {
            return __($key);
        }

        return __('payment.responses.unknown', ['code' => $code ?? '?']);
    }

    private function hasUsableCredentials(): bool
    {
        if ($this->isMock()) {
            return filled(config('vnpay.mock_secret'));
        }

        return filled(config('vnpay.tmn_code')) && filled(config('vnpay.hash_secret'));
    }

    /** Chỉ giữ tham số vnp_*, bỏ chữ ký, sắp xếp theo khoá. */
    private function onlyVnpParams(array $params): array
    {
        $params = array_filter(
            $params,
            fn ($value, $key) => Str::startsWith((string) $key, 'vnp_')
                && ! in_array($key, ['vnp_SecureHash', 'vnp_SecureHashType'], true)
                && $value !== null && $value !== '',
            ARRAY_FILTER_USE_BOTH
        );
        ksort($params);

        return $params;
    }

    /** Nối tham số đúng định dạng VNPay: key=value&... với urlencode. */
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
