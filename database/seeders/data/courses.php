<?php

/*
|--------------------------------------------------------------------------
| 24 khoá học mẫu (3 khoá / danh mục)
|--------------------------------------------------------------------------
| instructor: chỉ số giảng viên trong InstructorSeeder (0-4)
| sections: 'Tên chương' => ['Bài 1', 'Bài 2', ...]
|   - Bài bắt đầu bằng "Tài liệu:" được tạo dạng bài đọc (document)
|   - Seeder tự thêm 1 bài quiz cuối khoá
*/

return [
    /* ================= Lập trình Web ================= */
    [
        'category' => 'lap-trinh-web', 'instructor' => 0, 'level' => 'beginner', 'price' => 1299000, 'sale' => 499000, 'featured' => true,
        'title' => 'Laravel 11 từ cơ bản đến nâng cao: Xây dựng website bán hàng',
        'short' => 'Làm chủ Laravel qua dự án website bán hàng hoàn chỉnh: routing, Eloquent, Blade, xác thực, giỏ hàng và thanh toán.',
        'learn' => ['Nắm vững kiến trúc MVC và vòng đời request trong Laravel', 'Thiết kế CSDL, migration và quan hệ Eloquent', 'Xây dựng giao diện với Blade Component và Tailwind CSS', 'Xác thực, phân quyền bằng Middleware và Policy', 'Tích hợp thanh toán VNPay và gửi email qua Queue', 'Triển khai website lên VPS với Nginx'],
        'requirements' => ['Biết PHP cơ bản (biến, hàm, mảng, OOP)', 'Máy tính cài được Docker hoặc XAMPP'],
        'sections' => [
            'Làm quen với Laravel' => ['Laravel là gì và vì sao nên học?', 'Cài đặt môi trường với Docker', 'Cấu trúc thư mục dự án', 'Tài liệu: Cheat sheet lệnh Artisan'],
            'Routing, Controller và View' => ['Định nghĩa route và route có tham số', 'Controller và Form Request', 'Blade layout, component và slot', 'Truyền dữ liệu ra view an toàn'],
            'Cơ sở dữ liệu với Eloquent' => ['Migration và Seeder', 'Model và các quan hệ 1-n, n-n', 'Eager loading và vấn đề N+1', 'Query scope và accessor', 'Phân trang và tìm kiếm'],
            'Hoàn thiện website bán hàng' => ['Giỏ hàng lưu trong session', 'Thanh toán VNPay sandbox', 'Gửi email xác nhận đơn hàng qua Queue', 'Triển khai lên VPS'],
        ],
    ],
    [
        'category' => 'lap-trinh-web', 'instructor' => 2, 'level' => 'intermediate', 'price' => 999000, 'sale' => 399000,
        'title' => 'ReactJS thực chiến: Xây dựng ứng dụng quản lý công việc',
        'short' => 'Học React hiện đại với Hooks, React Router và gọi API qua dự án ứng dụng quản lý công việc kiểu Trello.',
        'learn' => ['Tư duy component và luồng dữ liệu một chiều', 'Sử dụng thành thạo useState, useEffect, useContext', 'Điều hướng nhiều trang với React Router', 'Gọi API và quản lý trạng thái tải dữ liệu', 'Kéo thả thẻ công việc như Trello'],
        'requirements' => ['Nắm vững HTML, CSS và JavaScript ES6'],
        'sections' => [
            'Nền tảng React' => ['Giới thiệu React và Vite', 'JSX và component', 'Props và state', 'Xử lý sự kiện và form'],
            'React Hooks' => ['useEffect và vòng đời component', 'useContext chia sẻ dữ liệu', 'Tự viết custom hook', 'Tài liệu: Tổng hợp các Hook thường dùng'],
            'Dự án quản lý công việc' => ['Thiết kế giao diện bảng công việc', 'Gọi API với fetch và axios', 'Kéo thả thẻ công việc', 'Build và deploy lên Vercel'],
        ],
    ],
    [
        'category' => 'lap-trinh-web', 'instructor' => 0, 'level' => 'beginner', 'price' => 0, 'sale' => null, 'featured' => true,
        'title' => 'HTML, CSS và JavaScript cho người mới bắt đầu',
        'short' => 'Khoá học miễn phí giúp bạn tự tay làm trang web đầu tiên chỉ sau 2 tuần, không cần kiến thức lập trình trước.',
        'learn' => ['Hiểu cách một trang web hoạt động', 'Viết HTML đúng chuẩn ngữ nghĩa', 'Dàn trang responsive với Flexbox và Grid', 'Làm trang web tương tác bằng JavaScript'],
        'requirements' => ['Không cần kiến thức lập trình', 'Máy tính có trình duyệt Chrome'],
        'sections' => [
            'HTML cơ bản' => ['Trang web hoạt động như thế nào?', 'Thẻ HTML thông dụng', 'Form và bảng'],
            'CSS và Responsive' => ['Selector và box model', 'Flexbox', 'CSS Grid', 'Responsive với media query'],
            'JavaScript nhập môn' => ['Biến, kiểu dữ liệu và hàm', 'DOM và sự kiện', 'Tài liệu: Bài tập thực hành JavaScript'],
        ],
    ],

    /* ================= Mobile ================= */
    [
        'category' => 'mobile', 'instructor' => 0, 'level' => 'intermediate', 'price' => 1199000, 'sale' => 549000, 'featured' => true,
        'title' => 'Flutter thực chiến: Xây dựng 5 ứng dụng mobile đa nền tảng',
        'short' => 'Từ widget cơ bản đến quản lý state, gọi API và phát hành ứng dụng lên Google Play, App Store.',
        'learn' => ['Lập trình Dart từ con số 0', 'Xây dựng giao diện đẹp với widget', 'Quản lý state với Provider và Riverpod', 'Kết nối Firebase: đăng nhập, Firestore', 'Phát hành ứng dụng lên store'],
        'requirements' => ['Biết lập trình cơ bản với một ngôn ngữ bất kỳ', 'Máy tính RAM tối thiểu 8GB'],
        'sections' => [
            'Ngôn ngữ Dart' => ['Cài đặt Flutter SDK', 'Biến, hàm và lớp trong Dart', 'Bất đồng bộ với Future và async/await'],
            'Widget và giao diện' => ['Stateless và Stateful widget', 'Layout: Row, Column, Stack', 'ListView và GridView', 'Điều hướng giữa các màn hình'],
            'Quản lý state' => ['Provider', 'Riverpod', 'Tài liệu: So sánh các thư viện quản lý state'],
            'Dự án ứng dụng ghi chú' => ['Thiết kế giao diện', 'Lưu dữ liệu với Firebase', 'Đăng nhập Google', 'Phát hành lên Google Play'],
        ],
    ],
    [
        'category' => 'mobile', 'instructor' => 4, 'level' => 'beginner', 'price' => 899000, 'sale' => 449000,
        'title' => 'React Native: Lập trình ứng dụng di động với JavaScript',
        'short' => 'Dùng kiến thức JavaScript để làm ứng dụng iOS và Android với React Native và Expo.',
        'learn' => ['Khởi tạo dự án nhanh với Expo', 'Xây dựng giao diện với component gốc', 'Điều hướng với React Navigation', 'Gọi API và lưu dữ liệu cục bộ'],
        'requirements' => ['Biết JavaScript cơ bản', 'Có điện thoại để chạy thử ứng dụng'],
        'sections' => [
            'Bắt đầu với React Native' => ['React Native và Expo', 'Component cơ bản: View, Text, Image', 'Style và Flexbox trên mobile'],
            'Điều hướng và dữ liệu' => ['Stack và Tab navigation', 'Gọi API thời tiết', 'AsyncStorage lưu dữ liệu', 'Tài liệu: Danh sách thư viện hữu ích'],
            'Dự án ứng dụng thời tiết' => ['Thiết kế màn hình chính', 'Lấy vị trí người dùng', 'Build file APK'],
        ],
    ],
    [
        'category' => 'mobile', 'instructor' => 0, 'level' => 'advanced', 'price' => 1499000, 'sale' => 799000,
        'title' => 'Lập trình Android với Kotlin và Jetpack Compose',
        'short' => 'Xây dựng ứng dụng Android hiện đại theo kiến trúc MVVM với Kotlin, Jetpack Compose và Room.',
        'learn' => ['Kotlin hiện đại: coroutine, flow', 'Giao diện khai báo với Jetpack Compose', 'Kiến trúc MVVM và Clean Architecture', 'Lưu trữ với Room, gọi API với Retrofit', 'Dependency injection với Hilt'],
        'requirements' => ['Đã biết lập trình hướng đối tượng', 'Cài Android Studio'],
        'sections' => [
            'Kotlin cho Android' => ['Cú pháp Kotlin', 'Null safety', 'Coroutine và Flow'],
            'Jetpack Compose' => ['Composable function', 'State trong Compose', 'Danh sách với LazyColumn', 'Theme và Material 3'],
            'Kiến trúc ứng dụng' => ['MVVM với ViewModel', 'Room database', 'Retrofit gọi API', 'Hilt dependency injection'],
            'Hoàn thiện ứng dụng' => ['Xử lý lỗi và trạng thái tải', 'Viết unit test', 'Tài liệu: Checklist phát hành ứng dụng'],
        ],
    ],

    /* ================= Data Science ================= */
    [
        'category' => 'data-science', 'instructor' => 2, 'level' => 'all', 'price' => 1499000, 'sale' => 699000, 'featured' => true,
        'title' => 'Python cho Data Science: Pandas, NumPy và trực quan hoá dữ liệu',
        'short' => 'Phân tích dữ liệu thực tế với Python, làm sạch dữ liệu và xây dựng báo cáo trực quan thuyết phục.',
        'learn' => ['Lập trình Python cho phân tích dữ liệu', 'Xử lý mảng với NumPy', 'Làm sạch và biến đổi dữ liệu với Pandas', 'Vẽ biểu đồ với Matplotlib và Seaborn', 'Phân tích bộ dữ liệu bán hàng thực tế'],
        'requirements' => ['Không cần biết lập trình trước', 'Biết sử dụng Excel là một lợi thế'],
        'sections' => [
            'Python căn bản' => ['Cài đặt Anaconda và Jupyter', 'Kiểu dữ liệu và cấu trúc điều khiển', 'Hàm và module'],
            'NumPy và Pandas' => ['Mảng NumPy', 'DataFrame trong Pandas', 'Lọc, nhóm và tổng hợp dữ liệu', 'Xử lý dữ liệu thiếu', 'Tài liệu: Bộ dữ liệu thực hành'],
            'Trực quan hoá dữ liệu' => ['Biểu đồ cơ bản với Matplotlib', 'Seaborn cho thống kê', 'Kể chuyện bằng dữ liệu'],
            'Dự án cuối khoá' => ['Phân tích doanh số bán hàng', 'Trình bày kết quả'],
        ],
    ],
    [
        'category' => 'data-science', 'instructor' => 2, 'level' => 'intermediate', 'price' => 1999000, 'sale' => 999000,
        'title' => 'Machine Learning cơ bản với Scikit-learn',
        'short' => 'Hiểu bản chất các thuật toán học máy phổ biến và áp dụng vào bài toán dự đoán thực tế.',
        'learn' => ['Quy trình một dự án Machine Learning', 'Hồi quy tuyến tính và logistic', 'Cây quyết định và Random Forest', 'Đánh giá và tinh chỉnh mô hình'],
        'requirements' => ['Biết Python và Pandas cơ bản', 'Kiến thức toán cấp 3'],
        'sections' => [
            'Tổng quan Machine Learning' => ['Machine Learning là gì?', 'Học có giám sát và không giám sát', 'Chuẩn bị dữ liệu'],
            'Các thuật toán phổ biến' => ['Hồi quy tuyến tính', 'Hồi quy logistic', 'Cây quyết định', 'Random Forest', 'K-Means'],
            'Đánh giá mô hình' => ['Train/test split và cross validation', 'Các độ đo đánh giá', 'Tài liệu: Bảng chọn thuật toán'],
        ],
    ],
    [
        'category' => 'data-science', 'instructor' => 2, 'level' => 'beginner', 'price' => 599000, 'sale' => 299000,
        'title' => 'SQL cho phân tích dữ liệu từ A đến Z',
        'short' => 'Truy vấn, tổng hợp và phân tích dữ liệu với SQL – kỹ năng bắt buộc của mọi Data Analyst.',
        'learn' => ['Viết câu truy vấn SELECT thành thạo', 'Kết hợp bảng với JOIN', 'Tổng hợp với GROUP BY và hàm cửa sổ', 'Phân tích dữ liệu kinh doanh thực tế'],
        'requirements' => ['Không cần kiến thức trước'],
        'sections' => [
            'Truy vấn cơ bản' => ['Cơ sở dữ liệu quan hệ là gì?', 'SELECT, WHERE, ORDER BY', 'Hàm xử lý chuỗi và ngày tháng'],
            'Kết hợp và tổng hợp' => ['INNER JOIN và LEFT JOIN', 'GROUP BY và HAVING', 'Subquery', 'Hàm cửa sổ (window function)'],
            'Thực hành phân tích' => ['Phân tích khách hàng quay lại', 'Tài liệu: 50 câu SQL luyện tập'],
        ],
    ],

    /* ================= Thiết kế ================= */
    [
        'category' => 'thiet-ke', 'instructor' => 1, 'level' => 'beginner', 'price' => 0, 'sale' => null, 'featured' => true,
        'title' => 'Thiết kế UI/UX với Figma cho người mới bắt đầu',
        'short' => 'Học tư duy thiết kế trải nghiệm người dùng và thành thạo Figma qua 3 dự án thực tế.',
        'learn' => ['Nguyên tắc thiết kế giao diện', 'Thành thạo Auto Layout và Component', 'Tạo prototype tương tác', 'Bàn giao thiết kế cho lập trình viên'],
        'requirements' => ['Không cần kinh nghiệm thiết kế', 'Tài khoản Figma miễn phí'],
        'sections' => [
            'Làm quen Figma' => ['Giao diện Figma', 'Frame, shape và text', 'Màu sắc và typography'],
            'Thiết kế chuyên nghiệp' => ['Auto Layout', 'Component và Variant', 'Design system mini', 'Tài liệu: Bộ UI kit miễn phí'],
            'Dự án ứng dụng đặt đồ ăn' => ['Nghiên cứu người dùng', 'Wireframe', 'Thiết kế giao diện chi tiết', 'Prototype và bàn giao'],
        ],
    ],
    [
        'category' => 'thiet-ke', 'instructor' => 1, 'level' => 'all', 'price' => 799000, 'sale' => 349000,
        'title' => 'Photoshop từ cơ bản đến chuyên nghiệp',
        'short' => 'Chỉnh sửa ảnh, ghép ảnh và thiết kế ấn phẩm quảng cáo chuyên nghiệp với Adobe Photoshop.',
        'learn' => ['Làm chủ công cụ và layer', 'Chỉnh màu và retouch chân dung', 'Ghép ảnh nghệ thuật', 'Thiết kế banner quảng cáo'],
        'requirements' => ['Cài đặt Adobe Photoshop'],
        'sections' => [
            'Nền tảng Photoshop' => ['Giao diện và thiết lập', 'Layer và mask', 'Công cụ chọn vùng'],
            'Chỉnh sửa ảnh' => ['Chỉnh sáng và màu', 'Retouch da chân dung', 'Xoá vật thể thừa'],
            'Thiết kế ấn phẩm' => ['Ghép ảnh nghệ thuật', 'Thiết kế banner Facebook', 'Tài liệu: Kích thước ấn phẩm chuẩn'],
        ],
    ],
    [
        'category' => 'thiet-ke', 'instructor' => 1, 'level' => 'intermediate', 'price' => 1099000, 'sale' => 599000,
        'title' => 'Thiết kế nhận diện thương hiệu và logo',
        'short' => 'Quy trình thiết kế logo và bộ nhận diện thương hiệu bài bản như một agency chuyên nghiệp.',
        'learn' => ['Quy trình nghiên cứu thương hiệu', 'Phác thảo và phát triển ý tưởng logo', 'Xây dựng bộ nhận diện hoàn chỉnh', 'Trình bày thiết kế với khách hàng'],
        'requirements' => ['Biết sử dụng Illustrator cơ bản'],
        'sections' => [
            'Tư duy thương hiệu' => ['Thương hiệu là gì?', 'Nghiên cứu đối thủ và khách hàng', 'Moodboard'],
            'Thiết kế logo' => ['Phác thảo ý tưởng', 'Số hoá logo', 'Chọn màu và font chữ', 'Kiểm tra logo ở nhiều kích thước'],
            'Bộ nhận diện' => ['Danh thiếp, tiêu đề thư', 'Brand guideline', 'Tài liệu: Mẫu brand guideline'],
        ],
    ],

    /* ================= Marketing ================= */
    [
        'category' => 'marketing', 'instructor' => 4, 'level' => 'beginner', 'price' => 899000, 'sale' => 399000, 'featured' => true,
        'title' => 'Facebook Ads thực chiến: Chạy quảng cáo ra đơn',
        'short' => 'Tự tay lên chiến dịch quảng cáo Facebook hiệu quả, tối ưu chi phí và đo lường chuyển đổi.',
        'learn' => ['Thiết lập trình quản lý quảng cáo', 'Nghiên cứu và nhắm đúng đối tượng', 'Viết nội dung quảng cáo thu hút', 'Đọc chỉ số và tối ưu chiến dịch'],
        'requirements' => ['Có tài khoản Facebook cá nhân'],
        'sections' => [
            'Nền tảng quảng cáo Facebook' => ['Tổng quan hệ sinh thái Meta', 'Thiết lập Business Manager', 'Cài đặt Pixel'],
            'Lên chiến dịch' => ['Chọn mục tiêu chiến dịch', 'Nhắm mục tiêu đối tượng', 'Viết content và thiết kế ảnh quảng cáo', 'Tài liệu: 30 mẫu tiêu đề quảng cáo'],
            'Tối ưu và mở rộng' => ['Đọc các chỉ số quan trọng', 'A/B testing', 'Remarketing'],
        ],
    ],
    [
        'category' => 'marketing', 'instructor' => 1, 'level' => 'all', 'price' => 699000, 'sale' => 299000,
        'title' => 'Content Marketing: Viết nội dung chạm đến khách hàng',
        'short' => 'Xây dựng chiến lược nội dung và viết bài thu hút cho website, mạng xã hội và email.',
        'learn' => ['Xây dựng chân dung khách hàng', 'Lập kế hoạch nội dung theo tháng', 'Công thức viết tiêu đề và bài bán hàng', 'Đo lường hiệu quả nội dung'],
        'requirements' => ['Không yêu cầu kinh nghiệm'],
        'sections' => [
            'Chiến lược nội dung' => ['Content marketing là gì?', 'Chân dung khách hàng', 'Hành trình khách hàng'],
            'Kỹ năng viết' => ['Viết tiêu đề thu hút', 'Công thức AIDA và PAS', 'Viết cho mạng xã hội', 'Tài liệu: Mẫu lịch nội dung'],
            'Đo lường' => ['Các chỉ số nội dung', 'Tối ưu nội dung cũ'],
        ],
    ],
    [
        'category' => 'marketing', 'instructor' => 4, 'level' => 'intermediate', 'price' => 1199000, 'sale' => 599000,
        'title' => 'SEO tổng thể: Đưa website lên top Google',
        'short' => 'Nắm vững SEO onpage, offpage và technical SEO để tăng traffic tự nhiên bền vững.',
        'learn' => ['Nghiên cứu từ khoá bài bản', 'Tối ưu onpage chuẩn SEO', 'Technical SEO: tốc độ, sitemap, schema', 'Xây dựng liên kết an toàn'],
        'requirements' => ['Có website hoặc blog để thực hành'],
        'sections' => [
            'Nền tảng SEO' => ['Google xếp hạng như thế nào?', 'Nghiên cứu từ khoá', 'Phân tích đối thủ'],
            'SEO Onpage và Technical' => ['Tối ưu tiêu đề, mô tả, heading', 'Tốc độ tải trang', 'Sitemap và robots.txt', 'Dữ liệu có cấu trúc'],
            'SEO Offpage' => ['Chiến lược backlink', 'Tài liệu: Checklist SEO 50 bước'],
        ],
    ],

    /* ================= Ngoại ngữ ================= */
    [
        'category' => 'ngoai-ngu', 'instructor' => 3, 'level' => 'beginner', 'price' => 799000, 'sale' => 299000, 'featured' => true,
        'title' => 'Tiếng Anh giao tiếp cho người mất gốc',
        'short' => 'Lấy lại nền tảng và tự tin giao tiếp tiếng Anh trong 60 ngày với phương pháp phản xạ.',
        'learn' => ['Phát âm chuẩn 44 âm IPA', '1000 từ vựng thông dụng nhất', 'Mẫu câu giao tiếp hằng ngày', 'Tự tin giới thiệu bản thân và hỏi đường'],
        'requirements' => ['Không cần nền tảng tiếng Anh'],
        'sections' => [
            'Phát âm chuẩn' => ['Bảng phiên âm IPA', 'Nguyên âm', 'Phụ âm', 'Trọng âm và ngữ điệu'],
            'Giao tiếp hằng ngày' => ['Chào hỏi và giới thiệu', 'Mua sắm', 'Hỏi đường', 'Tài liệu: 200 mẫu câu thông dụng'],
            'Luyện phản xạ' => ['Phương pháp shadowing', 'Hội thoại tình huống'],
        ],
    ],
    [
        'category' => 'ngoai-ngu', 'instructor' => 3, 'level' => 'intermediate', 'price' => 1499000, 'sale' => 799000,
        'title' => 'Luyện thi IELTS 6.5+ toàn diện 4 kỹ năng',
        'short' => 'Chiến lược làm bài và luyện tập chuyên sâu Listening, Reading, Writing, Speaking để đạt band 6.5+.',
        'learn' => ['Hiểu cấu trúc và cách chấm điểm IELTS', 'Chiến lược làm từng dạng bài Reading, Listening', 'Viết Task 1 và Task 2 đạt band 6.5', 'Trả lời Speaking tự nhiên, mạch lạc'],
        'requirements' => ['Trình độ tiếng Anh tương đương IELTS 5.0'],
        'sections' => [
            'Tổng quan IELTS' => ['Cấu trúc bài thi', 'Cách tính điểm', 'Lộ trình ôn luyện'],
            'Listening và Reading' => ['Các dạng câu hỏi Listening', 'Skimming và scanning', 'True/False/Not Given', 'Matching headings'],
            'Writing' => ['Task 1: Biểu đồ', 'Task 2: Nghị luận', 'Tài liệu: Bài mẫu band 7.0'],
            'Speaking' => ['Part 1', 'Part 2', 'Part 3'],
        ],
    ],
    [
        'category' => 'ngoai-ngu', 'instructor' => 3, 'level' => 'beginner', 'price' => 699000, 'sale' => 349000,
        'title' => 'Tiếng Nhật N5 cho người mới bắt đầu',
        'short' => 'Học bảng chữ cái, ngữ pháp và từ vựng N5 để tự tin giao tiếp cơ bản và thi JLPT.',
        'learn' => ['Thuộc Hiragana và Katakana', '100 chữ Kanji cơ bản', 'Ngữ pháp trình độ N5', 'Giao tiếp tình huống đơn giản'],
        'requirements' => ['Không cần biết tiếng Nhật'],
        'sections' => [
            'Bảng chữ cái' => ['Hiragana', 'Katakana', 'Cách đọc âm ghép'],
            'Ngữ pháp N5' => ['Câu khẳng định, phủ định', 'Trợ từ は, が, を', 'Động từ thể ます', 'Tài liệu: Bảng tổng hợp ngữ pháp N5'],
            'Kanji và luyện thi' => ['Kanji cơ bản', 'Đề thi thử N5'],
        ],
    ],

    /* ================= Kinh doanh ================= */
    [
        'category' => 'kinh-doanh', 'instructor' => 4, 'level' => 'beginner', 'price' => 999000, 'sale' => 499000, 'featured' => true,
        'title' => 'Khởi nghiệp kinh doanh online từ con số 0',
        'short' => 'Chọn sản phẩm, xây dựng kênh bán hàng và vận hành cửa hàng online có lợi nhuận.',
        'learn' => ['Tìm ý tưởng và kiểm chứng sản phẩm', 'Xây dựng kênh bán trên sàn TMĐT và mạng xã hội', 'Tính giá vốn, lợi nhuận', 'Chăm sóc khách hàng và giữ chân khách'],
        'requirements' => ['Có mong muốn khởi nghiệp'],
        'sections' => [
            'Chuẩn bị khởi nghiệp' => ['Tư duy kinh doanh online', 'Chọn sản phẩm', 'Kiểm chứng nhu cầu thị trường'],
            'Xây dựng kênh bán' => ['Mở gian hàng trên sàn TMĐT', 'Bán hàng trên Facebook và TikTok', 'Tài liệu: Mẫu kế hoạch kinh doanh'],
            'Vận hành' => ['Quản lý tồn kho và đơn hàng', 'Tính lợi nhuận', 'Chăm sóc khách hàng'],
        ],
    ],
    [
        'category' => 'kinh-doanh', 'instructor' => 4, 'level' => 'intermediate', 'price' => 1299000, 'sale' => 699000,
        'title' => 'Quản lý tài chính cho chủ doanh nghiệp nhỏ',
        'short' => 'Đọc hiểu báo cáo tài chính, quản lý dòng tiền và ra quyết định dựa trên số liệu.',
        'learn' => ['Đọc báo cáo kết quả kinh doanh', 'Quản lý dòng tiền hiệu quả', 'Lập ngân sách và dự báo', 'Phân tích điểm hoà vốn'],
        'requirements' => ['Đang hoặc sắp kinh doanh'],
        'sections' => [
            'Báo cáo tài chính' => ['Bảng cân đối kế toán', 'Báo cáo kết quả kinh doanh', 'Báo cáo lưu chuyển tiền tệ'],
            'Quản trị dòng tiền' => ['Chu kỳ tiền mặt', 'Lập ngân sách', 'Phân tích hoà vốn', 'Tài liệu: Mẫu file Excel quản lý dòng tiền'],
            'Ra quyết định' => ['Chỉ số tài chính quan trọng', 'Gọi vốn và vay vốn'],
        ],
    ],
    [
        'category' => 'kinh-doanh', 'instructor' => 4, 'level' => 'all', 'price' => 0, 'sale' => null,
        'title' => 'Kỹ năng bán hàng và chốt sale chuyên nghiệp',
        'short' => 'Khoá học miễn phí trang bị kỹ năng tư vấn, xử lý từ chối và chốt đơn cho nhân viên kinh doanh.',
        'learn' => ['Tâm lý khách hàng khi mua hàng', 'Kỹ năng đặt câu hỏi khai thác nhu cầu', 'Xử lý lời từ chối', 'Kỹ thuật chốt sale'],
        'requirements' => ['Không yêu cầu'],
        'sections' => [
            'Hiểu khách hàng' => ['Tâm lý mua hàng', 'Phân loại khách hàng'],
            'Quy trình bán hàng' => ['Tiếp cận', 'Khai thác nhu cầu', 'Trình bày giải pháp', 'Xử lý từ chối'],
            'Chốt sale' => ['8 kỹ thuật chốt sale', 'Tài liệu: Kịch bản tư vấn mẫu'],
        ],
    ],

    /* ================= Phát triển bản thân ================= */
    [
        'category' => 'phat-trien-ban-than', 'instructor' => 3, 'level' => 'all', 'price' => 599000, 'sale' => 249000, 'featured' => true,
        'title' => 'Quản lý thời gian và làm việc hiệu quả',
        'short' => 'Áp dụng các phương pháp Pomodoro, ma trận Eisenhower và GTD để làm ít hơn mà đạt nhiều hơn.',
        'learn' => ['Xác định mục tiêu và ưu tiên', 'Phương pháp Pomodoro và Time blocking', 'Loại bỏ trì hoãn', 'Xây dựng thói quen bền vững'],
        'requirements' => ['Không yêu cầu'],
        'sections' => [
            'Tư duy quản lý thời gian' => ['Vì sao bạn luôn thiếu thời gian?', 'Đặt mục tiêu SMART'],
            'Phương pháp thực hành' => ['Ma trận Eisenhower', 'Pomodoro', 'Time blocking', 'Tài liệu: Mẫu kế hoạch tuần'],
            'Thói quen' => ['Đánh bại sự trì hoãn', 'Xây dựng thói quen nhỏ'],
        ],
    ],
    [
        'category' => 'phat-trien-ban-than', 'instructor' => 3, 'level' => 'beginner', 'price' => 799000, 'sale' => 399000,
        'title' => 'Kỹ năng thuyết trình tự tin trước đám đông',
        'short' => 'Vượt qua nỗi sợ, xây dựng bài nói cuốn hút và làm chủ sân khấu trong mọi buổi thuyết trình.',
        'learn' => ['Kiểm soát hồi hộp khi nói trước đám đông', 'Cấu trúc bài thuyết trình thuyết phục', 'Sử dụng giọng nói và ngôn ngữ cơ thể', 'Thiết kế slide tinh gọn'],
        'requirements' => ['Không yêu cầu'],
        'sections' => [
            'Vượt qua nỗi sợ' => ['Vì sao chúng ta sợ thuyết trình?', 'Kỹ thuật thở và chuẩn bị tâm lý'],
            'Xây dựng bài nói' => ['Mở đầu ấn tượng', 'Kể chuyện thuyết phục', 'Kết thúc đáng nhớ', 'Tài liệu: Mẫu dàn ý thuyết trình'],
            'Trình bày' => ['Giọng nói và ngữ điệu', 'Ngôn ngữ cơ thể', 'Trả lời câu hỏi'],
        ],
    ],
    [
        'category' => 'phat-trien-ban-than', 'instructor' => 1, 'level' => 'all', 'price' => 499000, 'sale' => null,
        'title' => 'Tư duy phản biện và giải quyết vấn đề',
        'short' => 'Rèn luyện tư duy logic, phân tích vấn đề có hệ thống và ra quyết định sáng suốt.',
        'learn' => ['Nhận diện ngụy biện thường gặp', 'Phân tích vấn đề bằng sơ đồ tư duy', 'Kỹ thuật 5 Why và xương cá', 'Ra quyết định dựa trên dữ kiện'],
        'requirements' => ['Không yêu cầu'],
        'sections' => [
            'Nền tảng tư duy phản biện' => ['Tư duy phản biện là gì?', 'Các lỗi ngụy biện', 'Đánh giá thông tin'],
            'Giải quyết vấn đề' => ['Kỹ thuật 5 Why', 'Sơ đồ xương cá', 'Ma trận ra quyết định', 'Tài liệu: Bài tập tình huống'],
        ],
    ],
];
