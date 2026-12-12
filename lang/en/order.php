<?php

return [
    'summary' => [
        'title' => 'Order Summary',
        'original_price' => 'Original price (:count courses)',
        'course_promotion' => 'Course discounts',
        'coupon_code' => 'Code',
        'total' => 'Total payment',
        'saved' => 'You save :amount',
        'remove_coupon' => 'Remove coupon',
        'coupon_label' => 'Discount code',
        'coupon_placeholder' => 'Enter code, e.g. WELCOME10',
        'apply_coupon' => 'Apply',
    ],

    'statuses' => [
        'pending' => 'Pending payment',
        'paid' => 'Paid',
        'failed' => 'Payment failed',
        'refunded' => 'Refunded',
    ],

    'history' => [
        'title' => 'Order History',
        'breadcrumb' => 'Orders',
        'subtitle' => 'Track your orders and download your invoices',
        'filter_aria' => 'Filter orders by status',
        'tabs' => [
            'all' => 'All orders',
        ],
        'payment_total' => 'Total',
        'pay' => 'Pay now',
        'details' => 'Details',
        'empty' => [
            'title' => 'No orders yet',
            'filtered_description' => 'There are no orders with this status.',
            'description' => 'Your orders will appear here when you purchase courses.',
            'action' => 'Explore courses',
        ],
    ],

    'detail' => [
        'title' => 'Order :code',
        'print' => 'Print invoice',
        'download_pdf' => 'Download PDF',
        'retry_payment' => 'Pay now',
        'invoice_title' => 'Invoice',
        'platform_name' => 'EduVerse Online Learning Platform',
        'customer' => 'Customer',
        'created_at' => 'Created at',
        'paid_at' => 'Paid at',
        'payment_method' => 'Payment method',
        'free_payment' => 'Free (discount coupon)',
        'vnpay' => 'VNPay',
        'transaction_no' => 'Transaction ID',
        'bank_code' => 'Bank',
        'columns' => [
            'number' => '#',
            'course' => 'Course',
            'instructor' => 'Instructor',
            'amount' => 'Amount',
        ],
        'subtotal' => 'Subtotal',
        'discount' => 'Discount (:code)',
        'total' => 'Grand total',
        'thank_you' => 'Thank you for learning with EduVerse!',
        'back' => 'Back to order history',
    ],

    'messages' => [
        'retry_blocked' => 'This order cannot be paid again. :reason',
    ],
];