<?php

return [
    'title' => 'Thông báo',
    'breadcrumb' => 'Thông báo',
    'mark_all_read' => 'Đánh dấu tất cả đã đọc',
    'fallback_title' => 'Thông báo',
    'unread' => 'Chưa đọc',

    'empty' => [
        'title' => 'Chưa có thông báo nào',
        'description' => 'Thông báo về đơn hàng, hỏi đáp, khóa học và chứng chỉ sẽ hiển thị tại đây.',
    ],

    'messages' => [
        'all_read' => 'Đã đánh dấu tất cả thông báo là đã đọc.',
    ],

    'events' => [
        'order_paid' => [
            'title' => 'Thanh toán thành công',
            'message' => 'Đơn hàng :code (:count khóa học, :amount) đã được xác nhận. Chúc bạn học tốt!',
        ],
        'certificate_issued' => [
            'title' => 'Bạn đã nhận chứng chỉ',
            'message' => 'Chúc mừng bạn đã hoàn thành khóa học “:course”.',
        ],
        'course_approved' => [
            'title' => 'Khóa học “:course” đã được duyệt 🎉',
            'message' => 'Khóa học đã được duyệt và đang hiển thị với học viên.',
        ],
        'course_rejected' => [
            'title' => 'Khóa học “:course” chưa được duyệt',
            'message' => 'Lý do: :reason',
        ],
        'course_unpublished' => [
            'title' => 'Khóa học “:course” đã bị gỡ khỏi hệ thống',
            'message' => 'Khóa học đã tạm ngừng hiển thị; học viên đã mua vẫn có thể tiếp tục học.',
        ],
        'course_submitted' => [
            'title' => 'Khóa học mới chờ duyệt',
            'message' => '“:course” của :instructor đang chờ quản trị viên xét duyệt.',
        ],
        'instructor_request_submitted' => [
            'title' => ':name muốn trở thành giảng viên',
            'message' => 'Lĩnh vực: :expertise',
        ],
        'instructor_approved' => [
            'title' => 'Bạn đã trở thành giảng viên 🎉',
            'message' => 'Bắt đầu tạo khóa học đầu tiên ngay hôm nay.',
        ],
        'instructor_rejected' => [
            'title' => 'Đơn đăng ký giảng viên chưa được chấp nhận',
            'message' => 'Lý do: :reason',
        ],
        'new_question' => [
            'title' => ':name vừa đặt câu hỏi',
            'message' => '“:excerpt” — bài “:lesson”.',
        ],
        'question_replied' => [
            'title' => ':name đã trả lời câu hỏi của bạn',
            'message' => '“:excerpt” — bài “:lesson”.',
        ],
    ],

    'mail' => [
        'greeting' => 'Xin chào :name!',
        'certificate' => [
            'subject' => '[EduVerse] Chúc mừng! Bạn đã nhận chứng chỉ “:course”',
            'body' => 'Bạn đã hoàn thành xuất sắc khóa học **:course** và được cấp chứng chỉ hoàn thành.',
            'code' => 'Mã xác minh: :code',
            'action' => 'Xem chứng chỉ',
            'verify' => 'Bạn có thể chia sẻ đường dẫn xác minh công khai để nhà tuyển dụng kiểm tra: :url',
        ],
        'course_review' => [
            'approved_subject' => 'Khóa học của bạn đã được duyệt',
            'result_subject' => 'Kết quả duyệt khóa học',
            'approved_body' => 'Khóa học **:course** đã được duyệt và đang hiển thị với học viên trên :site.',
            'approved_action' => 'Xem trang khóa học',
            'approved_footer' => 'Chúc khóa học của bạn thành công!',
            'unpublished_body' => 'Khóa học **:course** đã bị tạm gỡ khỏi trang bán. Học viên đã mua vẫn tiếp tục học bình thường.',
            'rejected_body' => 'Khóa học **:course** chưa đáp ứng yêu cầu để xuất bản.',
            'reason' => 'Lý do: :reason',
            'edit_action' => 'Chỉnh sửa khóa học',
            'resubmit' => 'Sau khi chỉnh sửa, bạn có thể gửi duyệt lại.',
        ],
        'instructor_request' => [
            'approved_subject' => 'Chào mừng bạn trở thành giảng viên!',
            'approved_body' => 'Đơn đăng ký giảng viên của bạn đã được chấp nhận. Từ giờ bạn có thể tạo và bán khóa học trên :site.',
            'approved_action' => 'Tạo khóa học đầu tiên',
            'rejected_subject' => 'Kết quả đơn đăng ký giảng viên',
            'rejected_body' => 'Rất tiếc, đơn đăng ký giảng viên của bạn chưa được chấp nhận.',
            'reason' => 'Lý do: :reason',
            'reapply_action' => 'Gửi lại đơn',
        ],
        'order_paid' => [
            'subject' => '[EduVerse] Xác nhận thanh toán đơn hàng :code',
        ],
    ],
];