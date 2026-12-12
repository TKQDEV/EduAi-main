<?php

/*
|--------------------------------------------------------------------------
| Cổng thanh toán VNPay
|--------------------------------------------------------------------------
|
| Khi chạy local/testing và chưa có VNPAY_TMN_CODE, ứng dụng có thể dùng
| cổng giả lập nội bộ. Mock và xác nhận tại Return URL đều mặc định tắt
| ở staging/production; chỉ bật live payment khi đã cấu hình đủ credentials.
|
*/

$localLike = in_array(env('APP_ENV', 'production'), ['local', 'testing'], true);

return [
    'tmn_code' => env('VNPAY_TMN_CODE'),

    'hash_secret' => env('VNPAY_HASH_SECRET'),

    'url' => env('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),

    'version' => '2.1.0',

    // VNPay nhận 'vn' hoặc 'en'; VNPayService sẽ ánh xạ từ locale của ứng dụng.
    'locale' => 'vn',

    // Cổng giả lập chỉ được bật mặc định trong local/testing.
    'mock_enabled' => filter_var(
        env('VNPAY_MOCK_ENABLED', $localLike),
        FILTER_VALIDATE_BOOL
    ),

    // Số phút link thanh toán còn hiệu lực.
    'expire_minutes' => (int) env('VNPAY_EXPIRE_MINUTES', 15),

    /*
     | VNPay chỉ gọi được IPN tới địa chỉ public. Localhost có thể bật xác nhận
     | tại Return URL để test; staging/production mặc định chỉ tin IPN.
     */
    'confirm_on_return' => filter_var(
        env('VNPAY_CONFIRM_ON_RETURN', $localLike),
        FILTER_VALIDATE_BOOL
    ),

    // Chỉ dùng để ký giao dịch giả lập trong local/testing.
    'mock_secret' => env('VNPAY_MOCK_SECRET', 'eduverse-local-mock-secret'),
];
