<?php

return [
    'common' => [
        'close' => 'Đóng thông báo',
    ],
    'locale' => [
        'updated' => 'Đã chuyển ngôn ngữ sang :language.',
    ],
    'auth' => [
        'registered' => 'Đăng ký thành công! Vui lòng kiểm tra email để xác thực tài khoản.',
        'welcome' => 'Chào mừng :name!',
    ],
    'status' => [
        'profile_updated' => 'Đã cập nhật hồ sơ.',
        'password_updated' => 'Đã đổi mật khẩu.',
        'verification_link_sent' => 'Đã gửi lại email xác thực.',
    ],
    'roles' => [
        'admin' => 'Quản trị viên',
        'instructor' => 'Giảng viên',
        'student' => 'Học viên',
    ],
    'admin' => [
        'ai' => [
            'review_unflagged' => 'Đã bỏ đánh dấu đánh giá.',
            'comment_unflagged' => 'Đã bỏ đánh dấu bình luận.',
            'comment_deleted' => 'Đã xoá bình luận vi phạm.',
        ],
        'banners' => [
            'reorder_saved' => 'Đã lưu thứ tự banner.',
            'created' => 'Đã thêm banner.',
            'updated' => 'Đã cập nhật banner.',
            'enabled' => 'Banner đang hiển thị.',
            'disabled' => 'Đã ẩn banner.',
            'deleted' => 'Đã xoá banner.',
        ],
        'categories' => [
            'created' => 'Đã thêm danh mục.',
            'updated' => 'Đã cập nhật danh mục “:name”.',
            'deleted' => 'Đã xoá danh mục “:name”.',
        ],
        'coupons' => [
            'created' => 'Đã tạo mã :code.',
            'updated' => 'Đã cập nhật mã :code.',
            'enabled' => 'Đã kích hoạt mã :code.',
            'disabled' => 'Đã tắt mã :code.',
            'deleted' => 'Đã xoá mã :code.',
            'used_cannot_delete' => 'Mã :code đã được dùng trong đơn hàng nên chỉ được tắt, không xoá.',
        ],
        'courses' => [
            'approved' => 'Đã duyệt và xuất bản khoá học “:title”.',
            'feedback_sent' => 'Đã gửi phản hồi cho giảng viên.',
            'featured' => 'Đã đưa khoá học lên mục nổi bật.',
            'unfeatured' => 'Đã bỏ khoá học khỏi mục nổi bật.',
        ],
        'instructor_requests' => [
            'approved' => ':name đã trở thành giảng viên.',
            'rejected' => 'Đã từ chối đơn của :name.',
        ],
        'orders' => [
            'refunded' => 'Đã hoàn tiền đơn #:code và thu hồi quyền học.',
        ],
        'reviews' => [
            'hidden' => 'Đã ẩn đánh giá. Điểm trung bình của khoá học được tính lại.',
            'visible' => 'Đã hiện lại đánh giá.',
            'deleted' => 'Đã xoá đánh giá.',
        ],
        'settings' => [
            'saved' => 'Đã lưu cài đặt.',
        ],
        'users' => [
            'role_updated' => 'Đã đổi vai trò của :name thành “:role”.',
            'locked' => 'Đã khoá tài khoản :name.',
            'unlocked' => 'Đã mở khoá tài khoản :name.',
        ],
    ],
    'become_instructor' => [
        'pending' => 'Bạn đã có đơn đang chờ duyệt.',
        'submitted' => 'Đã gửi đơn đăng ký. Chúng tôi sẽ phản hồi trong 1–3 ngày làm việc.',
    ],
    'instructor' => [
        'ai_questions_added' => 'Đã thêm :count câu hỏi do AI gợi ý.',
        'courses' => [
            'draft_created' => 'Đã tạo bản nháp khoá học. Tiếp tục bổ sung nội dung chi tiết nhé!',
            'saved' => 'Đã lưu thay đổi.',
            'deleted' => 'Đã xoá khoá học “:title”.',
            'submitted' => 'Đã gửi khoá học cho quản trị viên duyệt. Bạn sẽ nhận thông báo khi có kết quả.',
            'withdrawn' => 'Đã rút yêu cầu duyệt. Khoá học trở về trạng thái nháp.',
        ],
        'curriculum' => [
            'section_created' => 'Đã thêm chương mới.',
            'section_renamed' => 'Đã đổi tên chương.',
            'section_deleted' => 'Đã xoá chương “:title”.',
            'lesson_created' => 'Đã thêm bài học “:title”.',
            'lesson_updated' => 'Đã cập nhật bài học.',
            'lesson_deleted' => 'Đã xoá bài học “:title”.',
            'quiz_created' => 'Đã tạo bài trắc nghiệm. Hãy thêm câu hỏi cho bài này.',
            'reorder_saved' => 'Đã lưu thứ tự giáo trình.',
        ],
        'questions' => [
            'created' => 'Đã thêm câu hỏi.',
            'updated' => 'Đã cập nhật câu hỏi.',
            'deleted' => 'Đã xoá câu hỏi.',
            'reorder_saved' => 'Đã lưu thứ tự câu hỏi.',
            'answer_sent' => 'Đã gửi câu trả lời cho :name.',
        ],
    ],
    'student' => [
        'comments' => [
            'question_sent' => 'Đã gửi câu hỏi. Giảng viên sẽ sớm phản hồi!',
            'reply_sent' => 'Đã gửi câu trả lời.',
            'deleted' => 'Đã xoá.',
        ],
        'notes' => [
            'saved' => 'Đã lưu ghi chú.',
            'updated' => 'Đã cập nhật ghi chú.',
            'deleted' => 'Đã xoá ghi chú.',
        ],
        'enrollment' => [
            'success' => 'Đăng ký thành công! Bạn có thể bắt đầu học ngay.',
        ],
        'quiz' => [
            'expired' => 'Đã hết thời gian làm bài.',
            'late_submission' => 'Bài nộp quá thời gian cho phép nên không được tính điểm.',
        ],
        'reviews' => [
            'created' => 'Cảm ơn bạn đã đánh giá khoá học!',
            'updated' => 'Đã cập nhật đánh giá của bạn.',
            'deleted' => 'Đã xoá đánh giá.',
        ],
    ],
    'errors' => [
        'course_cannot_delete' => 'Không thể xoá khoá học đã có học viên. Bạn có thể ẩn bằng cách liên hệ quản trị viên.',
        'category_has_children' => 'Hãy xoá hoặc chuyển các danh mục con trước.',
        'category_has_courses' => 'Danh mục đang có khoá học, không thể xoá.',
        'order_not_refundable' => 'Chỉ hoàn tiền được đơn đã thanh toán.',
        'course_status_changed' => 'Trạng thái khoá học đã thay đổi, vui lòng tải lại trang.',
        'instructor_request_processed' => 'Đơn này đã được xử lý trước đó.',
        'course_incomplete' => 'Khoá học chưa đủ điều kiện gửi duyệt, vui lòng hoàn thiện các mục còn thiếu.',
        'curriculum_reorder' => 'Dữ liệu sắp xếp không khớp với giáo trình hiện tại. Vui lòng tải lại trang.',
        'questions_reorder' => 'Dữ liệu sắp xếp không khớp với danh sách câu hỏi hiện tại. Vui lòng tải lại trang.',
        'ai_course_content_missing' => 'Chương này chưa có đủ nội dung bài học để AI tạo câu hỏi. Hãy nhập nội dung tham khảo vào ô “Ghi chú thêm”.',
        'ai_invalid_questions' => 'AI chưa tạo được câu hỏi hợp lệ, vui lòng bấm “Tạo lại”.',
        'ai_invalid_correct_answer' => 'Câu :number: đáp án đúng không hợp lệ.',
        'advisor_rate_limited' => 'Bạn đã hỏi khá nhiều trong 1 giờ qua, vui lòng thử lại sau nhé.',
        'locale_unavailable' => 'Ngôn ngữ không tồn tại hoặc chưa được kích hoạt.',
        'locale_not_installed' => 'Ngôn ngữ chưa được cài đặt.',
        'locale_missing' => 'Ngôn ngữ không tồn tại.',
        'locale_default_cannot_disable' => 'Không thể tắt ngôn ngữ mặc định. Hãy chọn ngôn ngữ mặc định khác trước.',
        'locale_default_must_be_active' => 'Chỉ có thể chọn ngôn ngữ đang được bật làm mặc định.',
        'translation_key_exists' => 'Khoá bản dịch đã tồn tại.',
        'google_not_configured' => 'Đăng nhập Google chưa được cấu hình (thiếu GOOGLE_CLIENT_ID trong .env).',
        'google_failed' => 'Không thể đăng nhập bằng Google. Vui lòng thử lại.',
        'ai_conversation_forbidden' => 'Bạn không có quyền truy cập cuộc trò chuyện này.',
        'ai_rate_limited' => 'Bạn đã hỏi :count câu trong 1 giờ qua. Vui lòng thử lại sau :minutes phút.',
    ],
];
