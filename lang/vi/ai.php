<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Legacy keys - giữ tương thích với AI Advisor hiện tại
    |--------------------------------------------------------------------------
    */
    'title' => 'Trợ lý AI',
    'online' => 'Đang trực tuyến',
    'online_detail' => 'Trả lời trong vài giây',
    'new_chat' => 'Cuộc trò chuyện mới',
    'close' => 'Đóng',
    'dismiss' => 'Ẩn lời chào',
    'message' => 'Tin nhắn',
    'placeholder' => 'Nhập câu hỏi của bạn...',
    'enter_to_send' => 'Nhấn Enter để gửi',
    'send' => 'Gửi',
    'open_chat' => 'Mở trò chuyện với trợ lý AI',
    'thinking' => 'Đang trả lời',
    'warning' => 'AI có thể đưa ra thông tin chưa chính xác. Vui lòng kiểm chứng thông tin quan trọng.',
    'teaser_title' => 'Bạn cần tư vấn học tập?',
    'teaser_description' => 'Hãy để AI giúp bạn tìm khóa học phù hợp và giải đáp thắc mắc.',
    'teaser_action' => 'Trò chuyện ngay',
    'busy' => 'Trợ lý AI đang bận, vui lòng thử lại sau ít phút.',
    'session_expired' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại.',
    'course_writer_filled' => 'Đã điền nội dung do AI gợi ý. Hãy đọc lại, chỉnh sửa rồi bấm Lưu.',
    'greeting' => 'Xin chào! 👋 Mình là **Trợ lý AI :site**. Mình có thể giúp bạn tìm khóa học, tư vấn lộ trình học tập và giải đáp các câu hỏi. Bạn muốn tìm hiểu điều gì?',
    'suggestions' => [
        'Mình mới bắt đầu học lập trình, nên học gì?',
        'Giải thích API là gì cho người mới',
        'Khóa nào học thiết kế miễn phí?',
        'Làm sao để nhận chứng chỉ?',
    ],

    /*
    |--------------------------------------------------------------------------
    | Common - dùng chung cho các tính năng AI
    |--------------------------------------------------------------------------
    */
    'common' => [
        'title' => 'Trợ lý AI',
        'online' => 'Đang trực tuyến',
        'loading' => 'Đang tải...',
        'thinking' => 'AI đang suy nghĩ...',
        'generating' => 'AI đang tạo nội dung...',
        'send' => 'Gửi',
        'submit' => 'Xác nhận',
        'cancel' => 'Hủy',
        'close' => 'Đóng',
        'retry' => 'Thử lại',
        'clear' => 'Xóa',
        'reset' => 'Làm mới',
        'save' => 'Lưu',
        'copy' => 'Sao chép',
        'copied' => 'Đã sao chép',
        'error' => 'Đã xảy ra lỗi. Vui lòng thử lại.',
        'busy' => 'Trợ lý AI đang bận. Vui lòng thử lại sau ít phút.',
        'session_expired' => 'Phiên làm việc đã hết hạn. Vui lòng tải lại trang và thử lại.',
        'warning' => 'Nội dung do AI tạo có thể chưa chính xác. Vui lòng kiểm tra trước khi sử dụng.',
        'required' => 'Vui lòng nhập thông tin bắt buộc.',
        'no_result' => 'Chưa có kết quả.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Tutor - trợ lý học tập trong bài học
    |--------------------------------------------------------------------------
    */
    'tutor' => [
        'title' => 'Trợ lý học tập AI',
        'subtitle' => 'Hỏi bất cứ điều gì về bài học “:lesson”.',
        'placeholder' => 'Nhập câu hỏi... (Enter để gửi, Shift+Enter xuống dòng)',
        'greeting' => 'Xin chào! Mình có thể giúp gì cho bạn?',
        'send' => 'Gửi câu hỏi',
        'thinking' => 'Trợ lý đang trả lời',
        'empty' => 'Hãy đặt câu hỏi để bắt đầu cuộc trò chuyện.',
        'new_chat' => 'Cuộc trò chuyện mới',
        'input_label' => 'Câu hỏi cho trợ lý',
        'clear_confirm' => 'Bạn có chắc muốn xóa cuộc trò chuyện này không?',
        'error' => 'Không thể gửi câu hỏi. Vui lòng thử lại.',
        'warning' => 'Trợ lý chỉ trả lời trong phạm vi bài học này. Câu trả lời do AI tạo, có thể chưa chính xác hoàn toàn.',

        'suggestions' => [
            'Tóm tắt bài này',
            'Giải thích lại dễ hiểu hơn',
            'Cho tôi ví dụ',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Summary - tóm tắt bài học
    |--------------------------------------------------------------------------
    */
    'summary' => [
        'title' => 'Tóm tắt bài học bằng AI',
        'subtitle' => 'AI giúp bạn nắm bắt những nội dung quan trọng.',
        'generate' => 'Tạo tóm tắt',
        'regenerate' => 'Tạo lại tóm tắt',
        'generating' => 'Đang tóm tắt bài học...',
        'loading' => 'Đang tải bản tóm tắt...',
        'content_title' => 'Nội dung tóm tắt',
        'empty' => 'Chưa có bản tóm tắt. Hãy nhấn nút bên dưới để tạo.',
        'success' => 'Đã tạo bản tóm tắt thành công.',
        'error' => 'Không thể tạo bản tóm tắt. Vui lòng thử lại.',
        'warning' => 'Bản tóm tắt được tạo tự động. Bạn nên đối chiếu với nội dung bài học.',
        'heading' => 'Tóm tắt bài học bằng AI',
        'description' => 'AI đọc nội dung và transcript bài học, tạo bản tóm tắt, các ý chính và bộ flashcard để bạn ôn tập nhanh.',
        'retry' => 'Thử lại',
        'unavailable_title' => 'Chưa thể tóm tắt',
        'unavailable_description' => 'Bài học chưa có đủ nội dung văn bản hoặc transcript để AI tóm tắt.',
        'generating_aria' => 'Đang tạo tóm tắt',
        'summary_label' => 'Tóm tắt',
        'key_points' => 'Ý chính',
        'flashcards' => 'Flashcard ôn tập',
        'flip_hint' => 'Bấm thẻ để lật',
        'question' => 'Câu hỏi',
        'answer' => 'Đáp án',
        'aria_front' => 'Mặt trước thẻ, bấm để xem đáp án',
        'aria_back' => 'Mặt sau thẻ, bấm để lật lại',
        'previous' => 'Trước',
        'next' => 'Tiếp',
        'disclaimer' => 'Nội dung do AI tạo từ bài học, có thể chưa chính xác hoàn toàn. Hãy đối chiếu với bài giảng.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Quiz - tạo câu hỏi trắc nghiệm bằng AI
    |--------------------------------------------------------------------------
    */
    'quiz' => [
        'title' => 'Tạo câu hỏi bằng AI',
        'subtitle' => 'Tạo câu hỏi trắc nghiệm dựa trên nội dung khóa học.',
        'generate' => 'Tạo câu hỏi',
        'regenerate' => 'Tạo lại câu hỏi',
        'generating' => 'AI đang tạo câu hỏi...',
        'question_count' => 'Số lượng câu hỏi',
        'difficulty' => 'Độ khó',
        'difficulty_easy' => 'Dễ',
        'difficulty_medium' => 'Trung bình',
        'difficulty_hard' => 'Khó',
        'topic' => 'Chủ đề',
        'topic_placeholder' => 'Nhập chủ đề câu hỏi...',
        'instructions' => 'Yêu cầu bổ sung',
        'instructions_placeholder' => 'Nhập yêu cầu bổ sung (nếu có)...',
        'preview' => 'Xem trước câu hỏi',
        'answer' => 'Đáp án',
        'explanation' => 'Giải thích',
        'save' => 'Lưu câu hỏi',
        'saving' => 'Đang lưu câu hỏi...',
        'success' => 'Đã tạo câu hỏi thành công.',
        'error' => 'Không thể tạo câu hỏi. Vui lòng thử lại.',
        'empty' => 'Chưa có câu hỏi nào được tạo.',
        'warning' => 'Vui lòng kiểm tra câu hỏi và đáp án trước khi lưu.',
        'open' => 'Tạo bằng AI',
        'chapter_source' => 'Nguồn: nội dung và transcript các bài trong chương “:section”.',
        'notes_label' => 'Ghi chú thêm / nội dung tham khảo',
        'optional' => '(không bắt buộc)',
        'notes_placeholder' => 'Ví dụ: tập trung vào phần Eloquent relationships; hoặc dán nội dung bài giảng nếu các bài chưa có mô tả / transcript.',
        'loading_detail' => 'AI đang soạn câu hỏi, thường mất 10–30 giây...',
        'preview_instruction' => 'Kiểm tra lại từng câu: sửa trực tiếp nội dung, chọn đáp án đúng và bỏ tích các câu không muốn dùng.',
        'include_question' => 'Dùng câu :number',
        'question_number' => 'Câu :number',
        'correct_answer_aria' => 'Đáp án đúng :letter',
        'disclaimer' => 'AI có thể sai: hãy kiểm tra kỹ trước khi lưu.',
        'change_options' => 'Đổi tuỳ chọn',
        'use_selected' => 'Dùng :count câu này',
    ],

    /*
    |--------------------------------------------------------------------------
    | Writer - trợ lý tạo nội dung khóa học
    |--------------------------------------------------------------------------
    */
    'writer' => [
        'title' => 'Trợ lý tạo nội dung khóa học',
        'subtitle' => 'Sử dụng AI để gợi ý nội dung cho khóa học của bạn.',
        'generate' => 'Tạo nội dung bằng AI',
        'regenerate' => 'Tạo lại nội dung',
        'generating' => 'AI đang soạn nội dung...',
        'course_title' => 'Tên khóa học',
        'course_title_placeholder' => 'Nhập tên khóa học...',
        'description' => 'Mô tả khóa học',
        'description_placeholder' => 'Nhập mô tả khóa học...',
        'requirements' => 'Yêu cầu đầu vào',
        'requirements_placeholder' => 'Nhập kiến thức hoặc kỹ năng cần có...',
        'objectives' => 'Mục tiêu học tập',
        'objectives_placeholder' => 'Nhập mục tiêu học tập...',
        'audience' => 'Đối tượng học viên',
        'audience_placeholder' => 'Nhập đối tượng học viên...',
        'apply' => 'Sử dụng nội dung này',
        'success' => 'Đã điền nội dung do AI gợi ý. Hãy đọc lại, chỉnh sửa rồi bấm Lưu.',
        'error' => 'Không thể tạo nội dung. Vui lòng thử lại.',
        'warning' => 'Hãy kiểm tra và chỉnh sửa nội dung AI đề xuất trước khi xuất bản khóa học.',
        'banner_title' => 'Viết nội dung bằng AI',
        'banner_description' => 'Nhập vài ý chính, AI sẽ soạn mô tả khóa học, nội dung bạn sẽ học được và yêu cầu đầu vào để bạn xem lại.',
        'open_button' => 'Viết bằng AI',
        'modal_title' => 'Viết nội dung khóa học',
        'course_title_label' => 'Tiêu đề:',
        'key_points_label' => 'Ý chính của khóa học',
        'key_points_placeholder' => 'Ví dụ: dành cho người mới; học Laravel 12 từ cơ bản; xây dựng dự án blog và REST API; triển khai lên VPS...',
        'loading_label' => 'Đang viết...',
        'description_heading' => 'Mô tả chi tiết',
        'learning_outcomes_heading' => 'Bạn sẽ học được gì',
        'requirements_heading' => 'Yêu cầu',
        'step_one_heading' => 'Gợi ý thêm cho bước 1',
        'short_description_label' => 'Mô tả ngắn:',
        'seo_description_label' => 'Mô tả SEO:',
        'copy_short_description_button' => 'Sao chép mô tả ngắn',
        'copied_short_description_toast' => 'Đã sao chép mô tả ngắn',
        'disclaimer' => 'Nội dung do AI tạo: hãy đọc lại và chỉnh sửa để phù hợp chính xác với khóa học của bạn.',
        'generate_button' => 'Tạo nội dung',
        'regenerate_button' => 'Tạo lại',
        'apply_button' => 'Dùng nội dung này',
        'content_applied' => 'Nội dung AI gợi ý đã được điền vào biểu mẫu. Hãy kiểm tra và chỉnh sửa trước khi lưu.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Messages - thông báo dùng trong giao diện AI
    |--------------------------------------------------------------------------
    */
    'messages' => [
        'network_error' => 'Không thể kết nối đến máy chủ. Vui lòng kiểm tra kết nối mạng.',
        'request_error' => 'Không thể xử lý yêu cầu. Vui lòng thử lại.',
        'empty_response' => 'AI chưa trả về nội dung. Vui lòng thử lại.',
        'rate_limit' => 'Bạn đã gửi quá nhiều yêu cầu. Vui lòng đợi một chút rồi thử lại.',
        'unauthorized' => 'Bạn không có quyền thực hiện thao tác này.',
        'validation_error' => 'Thông tin nhập vào chưa hợp lệ. Vui lòng kiểm tra lại.',
    ],
];
