<?php

/*
|--------------------------------------------------------------------------
| Cấu hình riêng của EduVerse
|--------------------------------------------------------------------------
*/

return [

    // Danh mục gốc mặc định: dùng cho seeder và làm dự phòng cho menu khi chưa có dữ liệu.
    'categories' => [
        ['name' => 'Lập trình Web', 'slug' => 'lap-trinh-web', 'icon' => 'code'],
        ['name' => 'Mobile', 'slug' => 'mobile', 'icon' => 'device-phone'],
        ['name' => 'Data Science', 'slug' => 'data-science', 'icon' => 'chart-bar'],
        ['name' => 'Thiết kế', 'slug' => 'thiet-ke', 'icon' => 'swatch'],
        ['name' => 'Marketing', 'slug' => 'marketing', 'icon' => 'megaphone'],
        ['name' => 'Ngoại ngữ', 'slug' => 'ngoai-ngu', 'icon' => 'language'],
        ['name' => 'Kinh doanh', 'slug' => 'kinh-doanh', 'icon' => 'briefcase'],
        ['name' => 'Phát triển bản thân', 'slug' => 'phat-trien-ban-than', 'icon' => 'sparkles'],
    ],

    'levels' => [
        'beginner' => 'Cơ bản',
        'intermediate' => 'Trung cấp',
        'advanced' => 'Nâng cao',
        'all' => 'Mọi trình độ',
    ],

    'course_statuses' => [
        'draft' => ['label' => 'Nháp', 'color' => 'gray'],
        'pending' => ['label' => 'Chờ duyệt', 'color' => 'amber'],
        'published' => ['label' => 'Đã xuất bản', 'color' => 'emerald'],
        'rejected' => ['label' => 'Bị từ chối', 'color' => 'rose'],
    ],

    'order_statuses' => [
        'pending' => ['label' => 'Chờ thanh toán', 'color' => 'amber'],
        'paid' => ['label' => 'Đã thanh toán', 'color' => 'emerald'],
        'failed' => ['label' => 'Thất bại', 'color' => 'rose'],
        'refunded' => ['label' => 'Hoàn tiền', 'color' => 'gray'],
    ],

    /*
    | Tích hợp AI (Laravel AI SDK). Bật mặc định khi có GEMINI_API_KEY; dùng nhà cung cấp khác
    | (OpenAI/Anthropic...) thì đặt AI_PROVIDER + khoá tương ứng và AI_ENABLED=true.
    */
    'ai' => [
        'enabled' => (bool) env('AI_ENABLED', filled(env('GEMINI_API_KEY'))),
        'timeout' => (int) env('AI_TIMEOUT', 60),
        // Số câu hỏi tối đa mỗi học viên gửi trợ lý học tập / chatbot trong 1 giờ
        'tutor_per_hour' => 30,
        'advisor_per_hour' => 20,
        // Số chiều vector embedding (Gemini hỗ trợ rút gọn; 768 đủ tốt và gọn khi lưu JSON)
        'embedding_dimensions' => 768,
        // Ngưỡng cosine tối thiểu để coi là khoá học liên quan trong tìm kiếm thông minh
        'search_threshold' => 0.55,
    ],
];
