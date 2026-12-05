<?php

/*
|--------------------------------------------------------------------------
| Ngân hàng câu hỏi quiz cuối khoá theo danh mục
|--------------------------------------------------------------------------
| [câu hỏi, [đáp án...], chỉ số đáp án đúng, giải thích]
*/

return [
    'lap-trinh-web' => [
        ['HTTP status code nào cho biết tài nguyên không tồn tại?', ['200', '301', '404', '500'], 2, '404 Not Found: máy chủ không tìm thấy tài nguyên được yêu cầu.'],
        ['Trong mô hình MVC, thành phần nào xử lý dữ liệu và nghiệp vụ?', ['Model', 'View', 'Controller', 'Router'], 0, 'Model đại diện cho dữ liệu và quy tắc nghiệp vụ.'],
        ['Thuộc tính CSS nào dùng để tạo bố cục linh hoạt theo một chiều?', ['display: block', 'display: flex', 'position: absolute', 'float: left'], 1, 'Flexbox (display: flex) sắp xếp phần tử theo hàng hoặc cột.'],
        ['Token CSRF dùng để chống loại tấn công nào?', ['SQL Injection', 'Giả mạo request từ trang khác', 'Tấn công từ chối dịch vụ', 'Dò mật khẩu'], 1, 'CSRF token xác nhận request được gửi từ chính website của bạn.'],
        ['Phương thức HTTP nào thường dùng để cập nhật một phần dữ liệu?', ['GET', 'POST', 'PATCH', 'DELETE'], 2, 'PATCH dùng để cập nhật một phần tài nguyên.'],
    ],
    'mobile' => [
        ['Flutter sử dụng ngôn ngữ lập trình nào?', ['Kotlin', 'Swift', 'Dart', 'JavaScript'], 2, 'Flutter được viết và lập trình bằng Dart.'],
        ['Widget nào trong Flutter có thể thay đổi trạng thái?', ['StatelessWidget', 'StatefulWidget', 'Container', 'Text'], 1, 'StatefulWidget có State có thể thay đổi theo thời gian.'],
        ['React Native cho phép viết ứng dụng mobile bằng ngôn ngữ nào?', ['Java', 'JavaScript', 'C#', 'Python'], 1, 'React Native dùng JavaScript/TypeScript.'],
        ['File cài đặt ứng dụng Android có đuôi gì?', ['.ipa', '.exe', '.apk', '.dmg'], 2, 'Android dùng gói .apk hoặc .aab.'],
    ],
    'data-science' => [
        ['Thư viện Python nào chuyên xử lý dữ liệu dạng bảng?', ['NumPy', 'Pandas', 'Matplotlib', 'Requests'], 1, 'Pandas cung cấp cấu trúc DataFrame cho dữ liệu dạng bảng.'],
        ['Câu lệnh SQL nào dùng để nhóm dữ liệu?', ['ORDER BY', 'GROUP BY', 'WHERE', 'JOIN'], 1, 'GROUP BY gom các dòng có cùng giá trị để tổng hợp.'],
        ['Bài toán dự đoán giá nhà thuộc loại nào?', ['Phân loại', 'Hồi quy', 'Phân cụm', 'Giảm chiều'], 1, 'Dự đoán giá trị liên tục là bài toán hồi quy.'],
        ['Mục đích của việc chia dữ liệu train/test là gì?', ['Tăng tốc huấn luyện', 'Đánh giá mô hình trên dữ liệu chưa thấy', 'Giảm dung lượng dữ liệu', 'Làm sạch dữ liệu'], 1, 'Tập test giúp đánh giá khả năng tổng quát của mô hình.'],
    ],
    'thiet-ke' => [
        ['Tính năng nào của Figma giúp phần tử tự co giãn theo nội dung?', ['Auto Layout', 'Mask', 'Boolean', 'Plugin'], 0, 'Auto Layout tự động sắp xếp và co giãn theo nội dung.'],
        ['Hệ màu nào dùng cho thiết kế hiển thị trên màn hình?', ['CMYK', 'RGB', 'Pantone', 'Grayscale'], 1, 'Màn hình hiển thị màu theo hệ RGB.'],
        ['Wireframe là gì?', ['Bản thiết kế hoàn chỉnh có màu sắc', 'Bản phác thảo bố cục đơn giản', 'Mã nguồn giao diện', 'Logo thương hiệu'], 1, 'Wireframe là khung bố cục sơ bộ, chưa có chi tiết hình ảnh.'],
        ['Brand guideline dùng để làm gì?', ['Quy định cách sử dụng nhận diện thương hiệu', 'Lập kế hoạch tài chính', 'Viết nội dung quảng cáo', 'Quản lý nhân sự'], 0, 'Guideline đảm bảo thương hiệu được dùng nhất quán.'],
    ],
    'marketing' => [
        ['CTR là viết tắt của chỉ số nào?', ['Cost To Revenue', 'Click Through Rate', 'Customer Total Rating', 'Conversion Tracking Rate'], 1, 'CTR = số lượt nhấp / số lượt hiển thị.'],
        ['Công thức viết nội dung AIDA gồm những bước nào?', ['Attention - Interest - Desire - Action', 'Ask - Inform - Deliver - Act', 'Analyze - Improve - Design - Apply', 'Aim - Impact - Data - Action'], 0, 'AIDA: thu hút chú ý, tạo hứng thú, khơi gợi mong muốn, kêu gọi hành động.'],
        ['SEO Onpage tập trung vào yếu tố nào?', ['Backlink từ website khác', 'Tối ưu nội dung và cấu trúc trang', 'Chạy quảng cáo Google', 'Chia sẻ lên mạng xã hội'], 1, 'Onpage là tối ưu các yếu tố nằm trên chính trang web.'],
        ['Remarketing là gì?', ['Tiếp cận lại người đã tương tác với thương hiệu', 'Thay đổi logo', 'Giảm giá sản phẩm', 'Tuyển nhân viên marketing'], 0, 'Remarketing nhắm lại người đã ghé website hoặc tương tác trước đó.'],
    ],
    'ngoai-ngu' => [
        ['Chọn câu đúng ngữ pháp:', ['She go to school every day.', 'She goes to school every day.', 'She going to school every day.', 'She gone to school every day.'], 1, 'Chủ ngữ ngôi thứ 3 số ít ở thì hiện tại đơn: động từ thêm -s/-es.'],
        ['"How are you?" thường được đáp lại thế nào?', ["I'm fine, thank you.", "I'm 20 years old.", "I'm from Vietnam.", "I'm a student."], 0, '"How are you?" hỏi thăm sức khoẻ.'],
        ['IELTS Writing gồm mấy task?', ['1', '2', '3', '4'], 1, 'IELTS Writing có Task 1 và Task 2.'],
        ['Chữ "あ" thuộc bảng chữ cái nào?', ['Katakana', 'Kanji', 'Hiragana', 'Romaji'], 2, 'あ (a) là chữ Hiragana.'],
    ],
    'kinh-doanh' => [
        ['Điểm hoà vốn là gì?', ['Doanh thu bằng tổng chi phí', 'Lợi nhuận cao nhất', 'Doanh thu bằng 0', 'Chi phí bằng 0'], 0, 'Tại điểm hoà vốn, doanh nghiệp không lãi cũng không lỗ.'],
        ['Báo cáo nào thể hiện dòng tiền vào ra của doanh nghiệp?', ['Bảng cân đối kế toán', 'Báo cáo lưu chuyển tiền tệ', 'Báo cáo thuế', 'Bảng lương'], 1, 'Báo cáo lưu chuyển tiền tệ theo dõi dòng tiền.'],
        ['Bước đầu tiên trong quy trình bán hàng là gì?', ['Chốt đơn', 'Tiếp cận khách hàng', 'Giao hàng', 'Xử lý từ chối'], 1, 'Bán hàng bắt đầu từ việc tiếp cận khách hàng tiềm năng.'],
        ['Lợi nhuận gộp được tính như thế nào?', ['Doanh thu - Giá vốn', 'Doanh thu - Thuế', 'Doanh thu + Chi phí', 'Giá vốn - Chi phí'], 0, 'Lợi nhuận gộp = Doanh thu thuần - Giá vốn hàng bán.'],
    ],
    'phat-trien-ban-than' => [
        ['Một phiên Pomodoro tiêu chuẩn kéo dài bao lâu?', ['15 phút', '25 phút', '45 phút', '60 phút'], 1, 'Pomodoro chuẩn: 25 phút tập trung, nghỉ 5 phút.'],
        ['Ma trận Eisenhower phân loại công việc theo hai tiêu chí nào?', ['Khó và dễ', 'Quan trọng và khẩn cấp', 'Nhanh và chậm', 'Thích và không thích'], 1, 'Ma trận chia công việc theo mức độ quan trọng và khẩn cấp.'],
        ['Mục tiêu SMART cần có đặc điểm nào?', ['Cụ thể và đo lường được', 'Càng lớn càng tốt', 'Không cần thời hạn', 'Chỉ cần ghi nhớ trong đầu'], 0, 'SMART: Specific, Measurable, Achievable, Relevant, Time-bound.'],
        ['Kỹ thuật 5 Why dùng để làm gì?', ['Tìm nguyên nhân gốc rễ', 'Ra quyết định nhanh', 'Thuyết trình', 'Quản lý thời gian'], 0, 'Hỏi "tại sao" liên tiếp để tìm nguyên nhân gốc của vấn đề.'],
    ],
];
