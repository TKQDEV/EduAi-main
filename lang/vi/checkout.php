<?php

return [
    'page_title' => 'Thanh toán',
    'breadcrumb' => [
        'cart' => 'Giỏ hàng',
        'checkout' => 'Thanh toán',
    ],
    'steps' => [
        'aria_label' => 'Các bước thanh toán',
        'cart' => 'Giỏ hàng',
        'checkout' => 'Thanh toán',
        'complete' => 'Hoàn tất',
    ],
    'sections' => [
        'buyer' => 'Thông tin người mua',
        'payment_method' => 'Phương thức thanh toán',
        'courses' => 'Khoá học (:count)',
    ],
    'buyer' => [
        'email_notice' => 'Hoá đơn và hướng dẫn truy cập khoá học sẽ được gửi về email này.',
    ],
    'payment' => [
        'vnpay_method' => 'Ví VNPay / Thẻ ATM / Thẻ quốc tế / QR',
        'redirect_notice' => 'Chuyển sang cổng VNPay để hoàn tất thanh toán.',
        'secure_notice' => 'Bạn sẽ được chuyển sang cổng thanh toán VNPay an toàn.',
    ],
    'terms' => [
        'prefix' => 'Tôi đồng ý với',
        'link' => 'điều khoản sử dụng',
        'suffix' => 'và chính sách hoàn tiền của EduVerse.',
    ],
    'actions' => [
        'pay_amount' => 'Thanh toán :amount',
        'complete_enrollment' => 'Hoàn tất đăng ký',
    ],
    'messages' => [
        'empty_cart' => 'Giỏ hàng trống, hãy chọn khoá học trước khi thanh toán.',
    ],
    'validation' => [
        'payment_method' => 'phương thức thanh toán',
        'terms' => 'điều khoản sử dụng',
        'terms_accepted' => 'Vui lòng đồng ý với điều khoản sử dụng trước khi thanh toán.',
    ],
    'result' => [
        'success_title' => 'Thanh toán thành công',
        'page_title' => 'Kết quả thanh toán',
        'success_heading' => 'Thanh toán thành công!',
        'success_message' => 'Cảm ơn bạn đã tin tưởng EduVerse. Các khoá học đã được thêm vào tài khoản, email xác nhận đã được gửi tới :email.',
        'pending_heading' => 'Đang chờ xác nhận thanh toán',
        'pending_message' => 'Hệ thống đang chờ VNPay xác nhận giao dịch. Vui lòng tải lại trang sau ít phút.',
        'failed_heading' => 'Thanh toán không thành công',
        'failure_note' => 'Vui lòng kiểm tra trạng thái giao dịch với ngân hàng trước khi thử lại. Nếu tài khoản đã bị trừ tiền, hãy liên hệ bộ phận hỗ trợ của EduVerse.',
    ],
    'status' => [
        'success' => 'Đã thanh toán',
        'pending' => 'Đang chờ thanh toán',
        'failed' => 'Thanh toán thất bại',
    ],
    'details' => [
        'order_code' => 'Mã đơn hàng',
        'amount' => 'Số tiền',
        'transaction_code' => 'Mã giao dịch',
        'status' => 'Trạng thái',
    ],
    'course' => [
        'learn_now' => 'Học ngay',
    ],
    'buttons' => [
        'retry_payment' => 'Thanh toán lại',
        'back_to_cart' => 'Về giỏ hàng',
        'reload' => 'Tải lại',
        'order_history' => 'Lịch sử đơn hàng',
        'my_courses' => 'Vào khoá học của tôi',
        'view_invoice' => 'Xem hoá đơn',
    ],
];
