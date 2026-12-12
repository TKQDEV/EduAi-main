<?php

return [
    'page_title' => 'Checkout',
    'breadcrumb' => [
        'cart' => 'Cart',
        'checkout' => 'Checkout',
    ],
    'steps' => [
        'aria_label' => 'Checkout steps',
        'cart' => 'Cart',
        'checkout' => 'Checkout',
        'complete' => 'Complete',
    ],
    'sections' => [
        'buyer' => 'Buyer information',
        'payment_method' => 'Payment method',
        'courses' => 'Courses (:count)',
    ],
    'buyer' => [
        'email_notice' => 'The receipt and course access instructions will be sent to this email address.',
    ],
    'payment' => [
        'vnpay_method' => 'VNPay Wallet / ATM Card / International Card / QR',
        'redirect_notice' => 'You will be redirected to VNPay to complete the payment.',
        'secure_notice' => 'You will be redirected to the secure VNPay payment gateway.',
    ],
    'terms' => [
        'prefix' => 'I agree to the',
        'link' => 'Terms of Use',
        'suffix' => 'and EduVerse refund policy.',
    ],
    'actions' => [
        'pay_amount' => 'Pay :amount',
        'complete_enrollment' => 'Complete enrollment',
    ],
    'messages' => [
        'empty_cart' => 'Your cart is empty. Choose a course before proceeding to checkout.',
    ],
    'validation' => [
        'payment_method' => 'payment method',
        'terms' => 'Terms of Use',
        'terms_accepted' => 'Please agree to the Terms of Use before completing your payment.',
    ],
    'result' => [
        'success_title' => 'Payment successful',
        'page_title' => 'Payment result',
        'success_heading' => 'Payment successful!',
        'success_message' => 'Thank you for choosing EduVerse. The courses have been added to your account, and a confirmation email has been sent to :email.',
        'pending_heading' => 'Waiting for payment confirmation',
        'pending_message' => 'The system is waiting for VNPay to confirm the transaction. Please refresh this page in a few minutes.',
        'failed_heading' => 'Payment was unsuccessful',
        'failure_note' => 'Please check the transaction status with your bank before trying again. If your account was charged, contact EduVerse support.',
    ],
    'status' => [
        'success' => 'Paid',
        'pending' => 'Pending payment',
        'failed' => 'Payment failed',
    ],
    'details' => [
        'order_code' => 'Order number',
        'amount' => 'Amount',
        'transaction_code' => 'Transaction ID',
        'status' => 'Status',
    ],
    'course' => [
        'learn_now' => 'Start learning',
    ],
    'buttons' => [
        'retry_payment' => 'Try payment again',
        'back_to_cart' => 'Back to cart',
        'reload' => 'Refresh',
        'order_history' => 'Order history',
        'my_courses' => 'Go to my courses',
        'view_invoice' => 'View invoice',
    ],
];
