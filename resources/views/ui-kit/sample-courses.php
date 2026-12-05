<?php

// Dữ liệu mẫu cho UI Kit (giai đoạn 2 sẽ thay bằng dữ liệu thật từ CSDL)
return [
    [
        'id' => 1, 'slug' => 'laravel-tu-co-ban-den-nang-cao', 'title' => 'Laravel 11 từ cơ bản đến nâng cao: Xây dựng website bán hàng',
        'instructor' => ['name' => 'Nguyễn Văn An'], 'rating_avg' => 4.8, 'reviews_count' => 1284,
        'total_duration' => 45600, 'lessons_count' => 86, 'price' => 1299000, 'sale_price' => 499000,
        'is_bestseller' => true, 'level' => 'beginner',
        'short_description' => 'Làm chủ Laravel qua dự án thực tế: routing, Eloquent, Blade, xác thực, thanh toán.',
        'what_you_learn' => ['Xây dựng website hoàn chỉnh với Laravel', 'Thiết kế CSDL và quan hệ Eloquent', 'Triển khai lên VPS'],
    ],
    [
        'id' => 2, 'slug' => 'flutter-xay-dung-app-mobile', 'title' => 'Flutter thực chiến: Xây dựng 5 ứng dụng mobile đa nền tảng',
        'instructor' => ['name' => 'Trần Thị Bình'], 'rating_avg' => 4.6, 'reviews_count' => 742,
        'total_duration' => 38400, 'lessons_count' => 72, 'price' => 999000, 'sale_price' => 399000,
        'is_new' => true, 'level' => 'intermediate',
        'short_description' => 'Từ widget cơ bản đến quản lý state và gọi API, phát hành lên store.',
        'what_you_learn' => ['Dart và Flutter từ con số 0', 'Quản lý state với Riverpod', 'Phát hành app lên Google Play'],
    ],
    [
        'id' => 3, 'slug' => 'python-data-science', 'title' => 'Python cho Data Science: Pandas, NumPy và trực quan hoá dữ liệu',
        'instructor' => ['name' => 'Lê Minh Cường'], 'rating_avg' => 4.9, 'reviews_count' => 2310,
        'total_duration' => 52200, 'lessons_count' => 104, 'price' => 1499000, 'sale_price' => 699000,
        'is_bestseller' => true, 'level' => 'all',
        'short_description' => 'Phân tích dữ liệu thực tế với Python, xây dựng báo cáo trực quan.',
        'what_you_learn' => ['Xử lý dữ liệu với Pandas', 'Vẽ biểu đồ với Matplotlib', 'Machine learning cơ bản'],
    ],
    [
        'id' => 4, 'slug' => 'figma-ui-ux', 'title' => 'Thiết kế UI/UX với Figma cho người mới bắt đầu',
        'instructor' => ['name' => 'Phạm Thu Dung'], 'rating_avg' => 4.7, 'reviews_count' => 538,
        'total_duration' => 21600, 'lessons_count' => 45, 'price' => 0, 'sale_price' => null,
        'level' => 'beginner',
        'short_description' => 'Học tư duy thiết kế và thành thạo Figma qua 3 dự án.',
        'what_you_learn' => ['Nguyên tắc thiết kế giao diện', 'Auto layout, component', 'Prototype tương tác'],
    ],
];
