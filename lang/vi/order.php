<?php

return [
    'summary' => [
        'title' => 'Tóm tắt đơn hàng',
        'original_price' => 'Giá gốc (:count khóa học)',
        'course_promotion' => 'Khuyến mãi khóa học',
        'coupon_code' => 'Mã',
        'total' => 'Tổng thanh toán',
        'saved' => 'Bạn tiết kiệm được :amount',
        'remove_coupon' => 'Gỡ mã',
        'coupon_label' => 'Mã giảm giá',
        'coupon_placeholder' => 'Nhập mã, VD: WELCOME10',
        'apply_coupon' => 'Áp dụng',
    ],

    'statuses' => [
        'pending' => 'Đang chờ thanh toán',
        'paid' => 'Đã thanh toán',
        'failed' => 'Thanh toán thất bại',
        'refunded' => 'Đã hoàn tiền',
    ],

    'history' => [
        'title' => 'Lịch sử đơn hàng',
        'breadcrumb' => 'Đơn hàng',
        'subtitle' => 'Theo dõi các đơn hàng và tải hóa đơn của bạn',
        'filter_aria' => 'Lọc theo trạng thái đơn hàng',
        'tabs' => [
            'all' => 'Tất cả',
        ],
        'payment_total' => 'Tổng thanh toán',
        'pay' => 'Thanh toán',
        'details' => 'Chi tiết',
        'empty' => [
            'title' => 'Chưa có đơn hàng nào',
            'filtered_description' => 'Không có đơn hàng ở trạng thái này.',
            'description' => 'Khi bạn mua khóa học, đơn hàng sẽ xuất hiện tại đây.',
            'action' => 'Khám phá khóa học',
        ],
    ],

    'detail' => [
        'title' => 'Đơn hàng :code',
        'print' => 'In hóa đơn',
        'download_pdf' => 'Tải PDF',
        'retry_payment' => 'Thanh toán ngay',
        'invoice_title' => 'Hóa đơn',
        'platform_name' => 'Nền tảng học trực tuyến EduVerse',
        'customer' => 'Khách hàng',
        'created_at' => 'Ngày tạo',
        'paid_at' => 'Ngày thanh toán',
        'payment_method' => 'Phương thức thanh toán',
        'free_payment' => 'Miễn phí (mã giảm giá)',
        'vnpay' => 'VNPay',
        'transaction_no' => 'Mã giao dịch',
        'bank_code' => 'Ngân hàng',
        'columns' => [
            'number' => '#',
            'course' => 'Khóa học',
            'instructor' => 'Giảng viên',
            'amount' => 'Thành tiền',
        ],
        'subtotal' => 'Tạm tính',
        'discount' => 'Giảm giá (:code)',
        'total' => 'Tổng cộng',
        'thank_you' => 'Cảm ơn bạn đã học tập cùng EduVerse!',
        'back' => 'Quay lại lịch sử đơn hàng',
    ],

    'messages' => [
        'retry_blocked' => 'Không thể thanh toán lại đơn này. :reason',
    ],
];