<?php

/*
|--------------------------------------------------------------------------
| Cổng thanh toán VNPay (sandbox)
|--------------------------------------------------------------------------
|
| Đăng ký tài khoản test tại https://sandbox.vnpayment.vn/devreg để nhận
| vnp_TmnCode và vnp_HashSecret, rồi điền vào .env.
|
| Khi để trống VNPAY_TMN_CODE, hệ thống dùng "cổng giả lập nội bộ"
| (/payment/vnpay/mock) để demo luồng thanh toán mà không cần tài khoản VNPay.
|
*/

return [
    'tmn_code' => env('VNPAY_TMN_CODE'),

    'hash_secret' => env('VNPAY_HASH_SECRET'),

    'url' => env('VNPAY_URL', 'https://sandbox.vnpayment.vn/paymentv2/vpcpay.html'),

    'version' => '2.1.0',

    'locale' => 'vn',

    // Số phút link thanh toán còn hiệu lực
    'expire_minutes' => (int) env('VNPAY_EXPIRE_MINUTES', 15),

    /*
     | VNPay chỉ gọi được IPN tới địa chỉ public. Khi chạy ở localhost, IPN không tới được
     | nên cho phép xác nhận đơn ngay ở Return URL (sau khi đã kiểm tra chữ ký).
     | Trên server thật nên đặt false để chỉ IPN được quyền chuyển đơn sang "đã thanh toán".
     */
    'confirm_on_return' => (bool) env('VNPAY_CONFIRM_ON_RETURN', true),

    // Khoá ký dùng cho cổng giả lập nội bộ (chỉ khi chưa cấu hình VNPay thật)
    'mock_secret' => env('VNPAY_MOCK_SECRET', 'eduverse-local-mock-secret'),
];
