# Đồ án tốt nghiệp: Nền tảng khoá học online (Laravel Blade)

Dec 4, 2026 · @Hoàng

## 1. Tổng quan đề tài

**Tên đề tài gợi ý:** Xây dựng nền tảng học trực tuyến *EduVerse* sử dụng Laravel và Blade Template.

Đề tài xây dựng một website bán và học khoá học online hoàn chỉnh (kiểu Udemy/Unica thu nhỏ) với 3 vai trò: Học viên, Giảng viên, Quản trị viên. Điểm nhấn khi bảo vệ: luồng mua khoá học – thanh toán – học video – làm quiz – nhận chứng chỉ chạy trọn vẹn, cộng giao diện hiện đại, responsive.

### Mục tiêu

- Học viên tìm, mua, học khoá học và theo dõi tiến độ.
- Giảng viên tự tạo khoá học, chương, bài học (video, tài liệu, quiz) và xem doanh thu.
- Quản trị viên duyệt khoá học, quản lý người dùng, danh mục, mã giảm giá, báo cáo thống kê.

### Phạm vi

- Trong phạm vi: website responsive, thanh toán VNPay (sandbox), video upload hoặc YouTube/Vimeo nhúng, chứng chỉ PDF, thông báo email.
- Ngoài phạm vi: ứng dụng mobile native, livestream, hệ thống AI gợi ý phức tạp (có thể nêu là hướng phát triển).

### Công nghệ

| Thành phần | Công nghệ | Lý do chọn |
| --- | --- | --- |
| Backend | PHP 8.3, Laravel 12+ | MVC rõ ràng, Eloquent ORM, bảo mật sẵn (CSRF, hash, validation) |
| View | Blade + Blade Components | Đúng yêu cầu đề tài, tái sử dụng giao diện |
| CSS | Tailwind CSS 3 + Vite | Giao diện hiện đại, nhanh, dễ tuỳ biến |
| JS tương tác | Alpine.js | Nhẹ, hợp với Blade (dropdown, modal, tab) |
| Biểu đồ | Chart.js | Dashboard thống kê |
| CSDL | MySQL 8 | Phổ biến, dễ triển khai |
| Xác thực | Laravel Breeze (Blade) + Socialite Google | Đăng nhập nhanh, có Google login |
| Phân quyền | Middleware role / spatie/laravel-permission | Tách quyền 3 vai trò |
| Thanh toán | VNPay Sandbox | Phù hợp bối cảnh Việt Nam |
| PDF | barryvdh/laravel-dompdf | Xuất chứng chỉ |
| Video | Plyr.js (player) | Player đẹp, lưu vị trí xem |
| Hàng đợi, email | Laravel Queue + Mail (Mailtrap) | Gửi mail không chặn request |

## 2. Phân tích yêu cầu

Hệ thống có 4 tác nhân; mỗi tác nhân kế thừa quyền của Khách và thêm nhóm chức năng riêng.

### Tác nhân

| Tác nhân | Mô tả |
| --- | --- |
| Khách (Guest) | Xem trang chủ, danh sách và chi tiết khoá học, bài học xem thử, đăng ký tài khoản |
| Học viên (Student) | Mua và học khoá học, làm quiz, đánh giá, hỏi đáp, nhận chứng chỉ |
| Giảng viên (Instructor) | Tạo và quản lý khoá học của mình, trả lời hỏi đáp, xem doanh thu |
| Quản trị viên (Admin) | Quản lý toàn hệ thống, duyệt khoá học, báo cáo |

### Yêu cầu chức năng

**Khách và Học viên**

1. Đăng ký, đăng nhập (email + Google), quên mật khẩu, xác thực email.
2. Tìm kiếm khoá học theo từ khoá; lọc theo danh mục, giá (miễn phí/có phí), trình độ, đánh giá; sắp xếp (mới nhất, bán chạy, giá).
3. Xem chi tiết khoá học: mô tả, "Bạn sẽ học được gì", giáo trình (chương/bài), thông tin giảng viên, đánh giá, bài học xem thử.
4. Danh sách yêu thích (wishlist) và giỏ hàng.
5. Thanh toán: áp mã giảm giá, thanh toán VNPay, đăng ký ngay với khoá miễn phí; xem lịch sử đơn hàng.
6. Trang học (Learning): video player, danh sách bài bên cạnh, đánh dấu hoàn thành, thanh tiến độ, ghi chú cá nhân theo mốc thời gian, tải tài liệu đính kèm.
7. Làm quiz trắc nghiệm, xem điểm và đáp án đúng.
8. Hỏi đáp (Q&A) theo từng bài học.
9. Đánh giá sao + bình luận khoá học (chỉ khi đã mua).
10. Nhận chứng chỉ PDF khi hoàn thành 100% và đạt quiz; có mã xác minh công khai.
11. Trang "Khoá học của tôi", hồ sơ cá nhân, đổi mật khẩu, thông báo.

**Giảng viên**

1. Đăng ký trở thành giảng viên (admin duyệt).
2. CRUD khoá học: tiêu đề, slug, ảnh bìa, video giới thiệu, mô tả, mục tiêu, yêu cầu, giá, giá khuyến mãi, trình độ, danh mục.
3. Quản lý chương và bài học bằng kéo thả sắp xếp; bài học loại video / tài liệu / quiz.
4. Gửi khoá học để duyệt (trạng thái: nháp → chờ duyệt → đã xuất bản / bị từ chối).
5. Dashboard: doanh thu theo tháng, số học viên, đánh giá trung bình; danh sách học viên từng khoá.
6. Trả lời câu hỏi Q&A.

**Quản trị viên**

1. Dashboard tổng quan: doanh thu, đơn hàng, người dùng mới, khoá học bán chạy (biểu đồ).
2. Quản lý người dùng: khoá/mở khoá, đổi vai trò, duyệt giảng viên.
3. Quản lý danh mục (đa cấp), duyệt/từ chối khoá học kèm lý do.
4. Quản lý đơn hàng, mã giảm giá (theo %/số tiền, hạn dùng, số lượt).
5. Quản lý đánh giá (ẩn đánh giá vi phạm), banner trang chủ, cài đặt website.
6. Xuất báo cáo doanh thu ra Excel.

### Yêu cầu phi chức năng

| Nhóm | Yêu cầu cụ thể |
| --- | --- |
| Bảo mật | Mật khẩu bcrypt; chống CSRF, XSS (escape Blade), SQL injection (Eloquent); phân quyền bằng middleware + Policy; video chỉ xem khi đã mua |
| Hiệu năng | Trang danh sách tải dưới 2 giây; eager loading tránh N+1; cache danh mục và khoá học nổi bật; phân trang |
| Giao diện | Responsive từ 360px đến 1920px; hỗ trợ dark mode; tiếng Việt |
| Khả dụng | Thông báo lỗi rõ ràng, toast sau mỗi thao tác, trạng thái rỗng có hướng dẫn |
| Bảo trì | Chuẩn PSR-12, tách Service/Repository, Form Request cho validation, có seeder dữ liệu mẫu và test Feature |
| SEO | Slug thân thiện, thẻ meta, Open Graph cho trang khoá học |

### Use case chính

| Mã | Use case | Tác nhân | Luồng chính |
| --- | --- | --- | --- |
| UC01 | Đăng ký / đăng nhập | Khách | Nhập thông tin → xác thực email → vào trang chủ |
| UC02 | Tìm kiếm khoá học | Khách, Học viên | Nhập từ khoá + bộ lọc → hiển thị kết quả phân trang |
| UC03 | Mua khoá học | Học viên | Giỏ hàng → áp mã → VNPay → callback → tạo enrollment |
| UC04 | Học bài | Học viên | Vào Learning → xem video → hoàn thành → mở bài kế tiếp |
| UC05 | Làm quiz | Học viên | Trả lời → nộp → chấm điểm → lưu kết quả |
| UC06 | Nhận chứng chỉ | Học viên | Tiến độ 100% → sinh PDF có mã xác minh |
| UC07 | Tạo khoá học | Giảng viên | Nhập thông tin → thêm chương/bài → gửi duyệt |
| UC08 | Duyệt khoá học | Admin | Xem trước → duyệt hoặc từ chối kèm lý do → gửi email |
| UC09 | Quản lý mã giảm giá | Admin | CRUD mã, đặt hạn dùng và số lượt |
| UC10 | Xem thống kê | Admin, Giảng viên | Dashboard biểu đồ theo khoảng thời gian |

## 3. Thiết kế hệ thống

Hệ thống theo mô hình MVC của Laravel, thêm tầng Service để controller mỏng và dễ trình bày khi bảo vệ.

### Kiến trúc phân tầng

1. **Route** (`web.php` chia nhóm: public, student, instructor, admin) → **Middleware** (`auth`, `verified`, `role:admin|instructor`).
2. **Controller** nhận request, gọi **Form Request** để validate.
3. **Service** xử lý nghiệp vụ (CheckoutService, EnrollmentService, ProgressService, CertificateService, VNPayService).
4. **Model Eloquent** + **Policy** (CoursePolicy, LessonPolicy) kiểm tra quyền trên từng bản ghi.
5. **Blade View** dùng layout + component; **Event/Listener + Queue** gửi email (đơn hàng thành công, khoá học được duyệt).

### Cơ sở dữ liệu (21 bảng)

| Bảng | Cột chính | Quan hệ |
| --- | --- | --- |
| users | id, name, email, password, avatar, role (student/instructor/admin), bio, headline, google\_id, status, email\_verified\_at | 1-n courses, enrollments, orders, reviews |
| instructor\_requests | id, user\_id, expertise, cv\_url, status, note | n-1 users |
| categories | id, parent\_id, name, slug, icon, sort\_order | tự tham chiếu; 1-n courses |
| courses | id, instructor\_id, category\_id, title, slug, thumbnail, intro\_video, short\_description, description, what\_you\_learn (json), requirements (json), level, language, price, sale\_price, status (draft/pending/published/rejected), reject\_reason, is\_featured, total\_duration, published\_at | 1-n sections, enrollments, reviews |
| sections | id, course\_id, title, sort\_order | 1-n lessons |
| lessons | id, section\_id, title, type (video/document/quiz), video\_source (upload/youtube), video\_url, duration, content, attachment, is\_preview, sort\_order | 1-1 quizzes; 1-n lesson\_progress |
| quizzes | id, lesson\_id, pass\_score, time\_limit | 1-n questions |
| questions | id, quiz\_id, content, sort\_order | 1-n answers |
| answers | id, question\_id, content, is\_correct |  |
| quiz\_attempts | id, user\_id, quiz\_id, score, passed, answers (json) |  |
| enrollments | id, user\_id, course\_id, order\_id, progress\_percent, completed\_at | unique(user\_id, course\_id) |
| lesson\_progress | id, user\_id, lesson\_id, is\_completed, last\_position, completed\_at | unique(user\_id, lesson\_id) |
| carts / wishlists | id, user\_id, course\_id | unique(user\_id, course\_id) |
| orders | id, code, user\_id, subtotal, discount, total, coupon\_id, payment\_method, status (pending/paid/failed/refunded), transaction\_no, paid\_at | 1-n order\_items |
| order\_items | id, order\_id, course\_id, price, instructor\_id |  |
| coupons | id, code, type (percent/fixed), value, max\_uses, used\_count, starts\_at, expires\_at, is\_active |  |
| reviews | id, user\_id, course\_id, rating (1–5), comment, is\_hidden | unique(user\_id, course\_id) |
| comments (Q&A) | id, user\_id, lesson\_id, parent\_id, content | tự tham chiếu để trả lời |
| notes | id, user\_id, lesson\_id, timestamp, content |  |
| certificates | id, user\_id, course\_id, code (UUID), issued\_at |  |

Ghi chú: thêm bảng `banners`, `settings`, `notifications` (bảng mặc định của Laravel) nếu còn thời gian. Khi bảo vệ, vẽ ERD bằng dbdiagram.io hoặc draw.io từ bảng trên.

### Quy tắc nghiệp vụ quan trọng

- Chỉ học viên có `enrollment` (hoặc bài `is_preview`) mới xem được nội dung bài học.
- `progress_percent` = số bài hoàn thành / tổng số bài × 100, cập nhật mỗi khi đánh dấu hoàn thành.
- Chứng chỉ cấp khi tiến độ 100% và mọi quiz đạt `pass_score`.
- Đơn hàng chỉ chuyển `paid` khi VNPay IPN trả về hợp lệ (kiểm tra chữ ký `vnp_SecureHash`); tạo enrollment trong DB transaction.
- Mã giảm giá kiểm tra: còn hạn, còn lượt, đang kích hoạt.
- Giảng viên chỉ sửa khoá học của mình; sửa khoá đã xuất bản không làm mất enrollment.

### Routes chính

| Nhóm | URL | Mô tả |
| --- | --- | --- |
| Public | `/`, `/courses`, `/courses/{slug}`, `/categories/{slug}`, `/instructors/{id}`, `/certificates/verify/{code}` | Trang công khai |
| Student | `/cart`, `/checkout`, `/payment/vnpay/return`, `/my-courses`, `/learn/{course:slug}/{lesson}`, `/wishlist`, `/orders`, `/profile` | Cần đăng nhập |
| Instructor | `/instructor/dashboard`, `/instructor/courses` (resource), `/instructor/courses/{id}/curriculum`, `/instructor/revenue` | role:instructor |
| Admin | `/admin/dashboard`, `/admin/users`, `/admin/categories`, `/admin/courses`, `/admin/orders`, `/admin/coupons`, `/admin/reviews`, `/admin/settings` | role:admin |

### Cấu trúc thư mục

```text
app/
  Http/Controllers/{Admin, Instructor, Student, Frontend}/
  Http/Requests/   Http/Middleware/RoleMiddleware.php
  Models/   Policies/   Services/   Events/   Listeners/   Mail/
resources/views/
  layouts/ (app, learning, instructor, admin, auth)
  components/ (course-card, rating-stars, price, button, modal, badge, empty-state, stat-card...)
  frontend/   student/   instructor/   admin/   emails/   pdf/
database/ migrations/  seeders/  factories/
```

## 4. Thiết kế giao diện

Phong cách: hiện đại, sáng, nhiều khoảng trắng, bo góc mềm, điểm nhấn màu tím-chàm (indigo/violet) gợi cảm giác học tập và công nghệ; có dark mode.

### Design system

| Thành phần | Giá trị |
| --- | --- |
| Màu chính (primary) | Indigo #4F46E5 (hover #4338CA), gradient #4F46E5 → #7C3AED cho hero và nút CTA |
| Màu phụ | Amber #F59E0B (sao đánh giá, nhãn "Bán chạy"), Emerald #10B981 (thành công, hoàn thành), Rose #F43F5E (lỗi, giảm giá) |
| Nền / chữ | Nền #F8FAFC, thẻ #FFFFFF, chữ chính #0F172A, chữ phụ #64748B, viền #E2E8F0; dark: nền #0B1120, thẻ #111827 |
| Font | "Be Vietnam Pro" (Google Fonts) — hiển thị tiếng Việt đẹp; tiêu đề 600–700, nội dung 400 |
| Cỡ chữ | H1 48/56px (mobile 32px), H2 32px, H3 20px, nội dung 16px, chú thích 14px |
| Bo góc, bóng | Thẻ rounded-2xl, nút rounded-xl; shadow-sm mặc định, hover shadow-xl + nâng 4px |
| Lưới | Container 1280px, khoảng cách bội số 8px; lưới khoá học 4 cột desktop / 2 tablet / 1 mobile |
| Icon | Heroicons hoặc Lucide (SVG) |
| Hiệu ứng | Transition 200ms, skeleton loading, toast góc phải trên, hiệu ứng fade-up khi cuộn (AOS) |

### Danh sách màn hình

**Phía người học (layout `app`)**

1. **Trang chủ:** header dính (logo, mega-menu danh mục, ô tìm kiếm, giỏ hàng có badge, avatar dropdown) → hero gradient với tiêu đề lớn, ô tìm kiếm, ảnh minh hoạ và 3 chỉ số (học viên, khoá học, giảng viên) → dải danh mục dạng thẻ icon → "Khoá học nổi bật" (tab theo danh mục) → "Vì sao chọn chúng tôi" (4 thẻ lợi ích) → giảng viên tiêu biểu → cảm nhận học viên (slider) → CTA "Trở thành giảng viên" → footer 4 cột.
2. **Danh sách khoá học:** sidebar bộ lọc trái (danh mục, giá, trình độ, đánh giá; mobile thành drawer), thanh sắp xếp + số kết quả, lưới thẻ khoá học, phân trang.
3. **Thẻ khoá học (component):** ảnh 16:9 có nhãn "Bán chạy"/"Mới", tên 2 dòng, giảng viên, sao + số đánh giá, số giờ và số bài, giá khuyến mãi + giá gạch, nút tim wishlist; hover hiện popup tóm tắt.
4. **Chi tiết khoá học:** banner tối với breadcrumb, tên, mô tả ngắn, sao, số học viên, giảng viên, cập nhật lần cuối; cột phải là thẻ dính chứa video giới thiệu, giá, đếm ngược khuyến mãi, nút "Mua ngay" / "Thêm vào giỏ", danh sách quyền lợi. Nội dung: "Bạn sẽ học được gì" (2 cột tích xanh), giáo trình accordion (số bài, thời lượng, nút xem thử), yêu cầu, mô tả, giảng viên, biểu đồ phân bố sao + danh sách đánh giá, khoá học liên quan.
5. **Giỏ hàng & Thanh toán:** 2 cột — danh sách khoá học / tóm tắt đơn với ô mã giảm giá, chọn phương thức VNPay, nút thanh toán; trang kết quả thành công có hiệu ứng confetti.
6. **Trang học (layout `learning`, toàn màn hình):** thanh trên tối (tên khoá, vòng tiến độ %, nút thoát); trái là video player Plyr + tab dưới video (Tổng quan, Hỏi đáp, Ghi chú, Tài liệu); phải là sidebar giáo trình có checkbox hoàn thành, bài đang học được tô sáng; nút "Bài trước / Bài tiếp".
7. **Quiz:** từng câu một hoặc cả trang, thanh tiến độ câu hỏi, đồng hồ đếm ngược, màn hình kết quả với điểm dạng vòng tròn.
8. **Khoá học của tôi:** tab (Đang học / Đã hoàn thành / Yêu thích), thẻ có thanh tiến độ và nút "Tiếp tục học".
9. **Chứng chỉ:** mẫu A4 ngang, viền trang trí, logo, tên học viên chữ lớn, tên khoá học, ngày cấp, chữ ký, mã QR xác minh.
10. **Xác thực:** màn hình chia đôi — trái là ảnh minh hoạ trên nền gradient, phải là form; nút Google.

**Phía giảng viên và quản trị (layout `dashboard`)**

1. Sidebar trái thu gọn được (icon + chữ), topbar có tìm kiếm, thông báo, avatar.
2. **Dashboard:** 4 thẻ thống kê (doanh thu, học viên, khoá học, đánh giá) có % tăng giảm; biểu đồ đường doanh thu 12 tháng; biểu đồ tròn theo danh mục; bảng đơn hàng mới nhất; top khoá học bán chạy.
3. **Bảng dữ liệu:** ô tìm kiếm, bộ lọc trạng thái, badge màu theo trạng thái, hành động (xem/sửa/xoá) có modal xác nhận, phân trang.
4. **Form tạo khoá học dạng wizard 4 bước:** Thông tin cơ bản → Nội dung chi tiết → Giáo trình (kéo thả chương/bài bằng SortableJS, modal thêm bài) → Giá và xuất bản; có xem trước ảnh bìa.
5. **Duyệt khoá học (admin):** xem trước như học viên + nút Duyệt / Từ chối kèm lý do.

### Trạng thái giao diện bắt buộc

- Trạng thái rỗng có minh hoạ và nút hành động (ví dụ: "Bạn chưa có khoá học nào — Khám phá ngay").
- Trang lỗi 403, 404, 500 tuỳ biến cùng phong cách.
- Loading skeleton cho danh sách; nút có trạng thái đang xử lý; validation hiển thị dưới từng ô nhập.

## 5. Prompt hoàn chỉnh để AI xây dựng dự án

Dán prompt dưới đây vào Claude Code, Cursor hoặc công cụ AI lập trình bạn dùng. Prompt yêu cầu AI làm theo từng giai đoạn và dừng lại sau mỗi giai đoạn để bạn kiểm tra — cách này cho code ổn định hơn nhiều so với bắt AI viết cả dự án trong một lần.

```text
BẠN LÀ MỘT SENIOR LARAVEL DEVELOPER VÀ UI/UX DESIGNER.
Hãy xây dựng cho tôi dự án đồ án tốt nghiệp đại học: nền tảng bán và học khoá học online tên "EduVerse".
Code phải sạch, chạy được, có cấu trúc chuyên nghiệp để bảo vệ trước hội đồng. Giao diện phải ĐẸP, hiện đại, đồng bộ, responsive.

=== 1. CÔNG NGHỆ ===
- PHP 8.3, Laravel 12 trở lên, MySQL 8
- Blade template + Blade Components (KHÔNG dùng React/Vue/Livewire)
- Tailwind CSS 3 + Vite, Alpine.js cho tương tác (dropdown, modal, tab, accordion, toast)
- Laravel Breeze (Blade) cho xác thực + Laravel Socialite (đăng nhập Google)
- Chart.js (biểu đồ), Plyr.js (video player), SortableJS (kéo thả giáo trình), AOS (hiệu ứng cuộn)
- barryvdh/laravel-dompdf (chứng chỉ PDF), simplesoftwareio/simple-qrcode (QR xác minh), maatwebsite/excel (xuất báo cáo)
- Thanh toán VNPay sandbox (tự viết VNPayService), Mail qua Mailtrap, Queue driver database
- Ngôn ngữ giao diện: tiếng Việt; tiền tệ VND định dạng 1.299.000đ; timezone Asia/Ho_Chi_Minh

=== 2. VAI TRÒ ===
Guest, Student, Instructor, Admin. Cột users.role (enum). Middleware RoleMiddleware ('role:admin', 'role:instructor').
Policy: CoursePolicy (instructor chỉ sửa khoá của mình), LessonPolicy (chỉ xem khi đã enroll hoặc is_preview).

=== 3. CHI TIẾT CHỨC NĂNG ===
[Student/Guest]
- Đăng ký, đăng nhập, Google login, quên mật khẩu, xác thực email
- Trang chủ; danh sách khoá học có tìm kiếm, lọc (danh mục, giá free/paid, trình độ, rating), sắp xếp (mới nhất, bán chạy, giá tăng/giảm, đánh giá cao), phân trang giữ query string
- Chi tiết khoá học, xem thử bài is_preview trong modal
- Wishlist, giỏ hàng, mã giảm giá, thanh toán VNPay (return URL + IPN, kiểm tra vnp_SecureHash), khoá miễn phí thì đăng ký ngay
- Lịch sử đơn hàng, hóa đơn
- Trang học: video (upload hoặc YouTube), đánh dấu hoàn thành (AJAX), tự lưu vị trí xem (last_position, gửi mỗi 10 giây), tự chuyển bài kế tiếp, ghi chú theo mốc thời gian, tải tài liệu, hỏi đáp theo bài (trả lời lồng 1 cấp)
- Quiz trắc nghiệm: giới hạn thời gian, chấm điểm, điểm đạt, làm lại
- Đánh giá 1–5 sao (chỉ khi đã mua, mỗi người 1 lần, sửa được)
- Chứng chỉ PDF khi tiến độ 100% và đạt mọi quiz; trang công khai /certificates/verify/{code}
- Khoá học của tôi, hồ sơ, đổi mật khẩu, avatar, thông báo (database notifications)
- Đăng ký làm giảng viên
[Instructor]
- Dashboard (doanh thu theo tháng, số học viên, rating TB, khoá bán chạy)
- CRUD khoá học dạng wizard 4 bước; quản lý chương/bài kéo thả (lưu sort_order bằng AJAX); bài loại video/document/quiz; tạo câu hỏi quiz
- Trạng thái khoá: draft -> pending -> published / rejected (hiện lý do)
- Danh sách học viên từng khoá và tiến độ; trả lời hỏi đáp; trang doanh thu
[Admin]
- Dashboard: 4 stat card, biểu đồ doanh thu 12 tháng (line), tỉ lệ theo danh mục (doughnut), đơn mới, top khoá học
- Quản lý người dùng (khoá/mở, đổi vai trò), duyệt đơn xin làm giảng viên
- Danh mục đa cấp, duyệt/từ chối khoá học (gửi email), đặt khoá nổi bật
- Đơn hàng, mã giảm giá (percent/fixed, hạn, số lượt), đánh giá (ẩn/hiện), banner, cài đặt website, xuất Excel doanh thu

=== 4. CƠ SỞ DỮ LIỆU ===
Tạo migration + model + quan hệ Eloquent + factory cho các bảng:
users, instructor_requests, categories (parent_id), courses, sections, lessons, quizzes, questions, answers, quiz_attempts,
enrollments (unique user_id+course_id), lesson_progress (unique user_id+lesson_id), carts, wishlists, orders, order_items,
coupons, reviews (unique user_id+course_id), comments (parent_id), notes, certificates (code UUID), banners, settings.
Dùng foreign key + cascade hợp lý, index cho slug/status, softDeletes cho courses và users.
Giá lưu kiểu unsignedInteger (VND). Lưu what_you_learn và requirements dạng json (cast array).

=== 5. KIẾN TRÚC CODE ===
- Controllers tách thư mục Frontend / Student / Instructor / Admin, mỏng
- Form Request cho mọi form, thông báo lỗi tiếng Việt (lang/vi)
- Services: CheckoutService, VNPayService, EnrollmentService, ProgressService, CertificateService, CouponService
- DB::transaction khi tạo đơn và enrollment; Event OrderPaid -> Listener gửi mail (queue)
- Eager loading tránh N+1, cache danh mục, route model binding bằng slug
- Chuẩn PSR-12, comment tiếng Việt ở các chỗ nghiệp vụ quan trọng

=== 6. THIẾT KẾ GIAO DIỆN (RẤT QUAN TRỌNG) ===
Phong cách: hiện đại, sáng, thoáng, giống Udemy/Coursera nhưng trẻ trung hơn. Có dark mode (Tailwind darkMode: 'class', nút chuyển trên header, lưu localStorage).
Design tokens (cấu hình trong tailwind.config.js):
- primary: indigo-600 #4F46E5 (hover #4338CA); gradient hero/CTA: from #4F46E5 to #7C3AED
- accent: amber #F59E0B (sao, nhãn Bán chạy); success #10B981; danger #F43F5E
- nền #F8FAFC, thẻ trắng, chữ #0F172A, chữ phụ #64748B, viền #E2E8F0; dark: nền #0B1120, thẻ #111827
- font "Be Vietnam Pro" (400/500/600/700); H1 48px desktop / 32px mobile
- thẻ rounded-2xl, nút rounded-xl, shadow-sm -> hover:shadow-xl hover:-translate-y-1 transition 200ms
- container max-w-7xl, khoảng cách bội số 8px, icon Heroicons dạng SVG inline
Tạo Blade components dùng chung: x-button (primary/secondary/outline/danger, size, loading), x-input, x-select, x-textarea,
x-course-card, x-rating-stars, x-price, x-badge, x-modal, x-dropdown, x-toast, x-empty-state, x-stat-card, x-breadcrumb, x-progress-bar, x-avatar.
Layouts: layouts/app (header dính + mega-menu danh mục + ô tìm kiếm + giỏ có badge + avatar dropdown, footer 4 cột),
layouts/learning (toàn màn hình, không footer), layouts/dashboard (sidebar thu gọn được + topbar, dùng cho instructor và admin, màu nhấn khác nhau), layouts/auth (chia đôi: minh hoạ gradient | form).
Màn hình:
1. Trang chủ: hero gradient (tiêu đề lớn, ô tìm kiếm, ảnh minh hoạ, 3 chỉ số đếm số chạy) -> danh mục dạng thẻ icon -> khoá nổi bật có tab theo danh mục -> 4 lợi ích -> giảng viên tiêu biểu -> cảm nhận học viên (slider) -> CTA trở thành giảng viên.
2. Danh sách khoá học: sidebar lọc (mobile là drawer), lưới 4/2/1 cột, skeleton khi tải.
3. Course card: ảnh 16:9 + nhãn, tên 2 dòng (line-clamp), giảng viên, sao, số giờ/bài, giá sale + giá gạch, nút tim.
4. Chi tiết khoá: banner tối (breadcrumb, tên, mô tả, sao, số học viên); thẻ mua hàng sticky bên phải (video giới thiệu, giá, đếm ngược khuyến mãi, Mua ngay / Thêm vào giỏ); "Bạn sẽ học được gì" 2 cột; giáo trình accordion; giảng viên; biểu đồ phân bố sao + đánh giá; khoá liên quan.
5. Giỏ hàng / checkout 2 cột; trang thanh toán thành công có confetti.
6. Trang học: topbar tối (tên khoá, vòng tiến độ), video Plyr bên trái + tab Tổng quan / Hỏi đáp / Ghi chú / Tài liệu; sidebar giáo trình bên phải có checkbox, bài hiện tại tô sáng; mobile: sidebar thành drawer.
7. Quiz: thanh tiến độ câu hỏi, đồng hồ, kết quả dạng vòng tròn %.
8. Khoá học của tôi: tab Đang học / Hoàn thành / Yêu thích, thanh tiến độ, nút Tiếp tục học.
9. Chứng chỉ PDF A4 ngang: viền trang trí, logo, tên học viên chữ lớn (font có dấu tiếng Việt, nhúng DejaVu Sans), khoá học, ngày, chữ ký, QR.
10. Dashboard instructor/admin: stat card có % tăng giảm, biểu đồ Chart.js, bảng dữ liệu có tìm kiếm/lọc/badge trạng thái/modal xác nhận xoá.
11. Wizard tạo khoá học 4 bước có stepper; builder giáo trình kéo thả.
12. Trang lỗi 403/404/500 tuỳ biến; empty state có minh hoạ SVG + nút hành động; toast sau mọi thao tác (session flash).
Yêu cầu: responsive 360px -> 1920px, không vỡ layout, focus ring rõ ràng, alt cho ảnh, tương phản chữ đạt WCAG AA.

=== 7. DỮ LIỆU MẪU (SEEDER) ===
1 admin (admin@eduverse.test / password), 5 instructor, 30 student, 8 danh mục (Lập trình Web, Mobile, Data Science, Thiết kế, Marketing, Ngoại ngữ, Kinh doanh, Phát triển bản thân),
24 khoá học tiếng Việt có nội dung thực tế (mỗi khoá 3–5 chương, 3–6 bài/chương, video YouTube công khai), đánh giá, đơn hàng rải trong 12 tháng để biểu đồ có dữ liệu, 3 mã giảm giá. Ảnh bìa dùng placeholder (picsum.photos).

=== 8. KIỂM THỬ ===
Viết Feature test cho: đăng ký/đăng nhập, phân quyền route admin/instructor, mua khoá miễn phí, áp mã giảm giá, chặn xem bài khi chưa mua, tính tiến độ, cấp chứng chỉ.

=== 9. CÁCH LÀM VIỆC ===
Làm theo TỪNG GIAI ĐOẠN, hết mỗi giai đoạn thì DỪNG LẠI, tóm tắt đã làm gì, lệnh cần chạy và cách kiểm tra, chờ tôi xác nhận:
Giai đoạn 1: Khởi tạo dự án, cài package, cấu hình Tailwind + design tokens + font, layouts và toàn bộ Blade components.
Giai đoạn 2: Migration, model, quan hệ, factory, seeder.
Giai đoạn 3: Xác thực, phân quyền, trang chủ, danh sách và chi tiết khoá học.
Giai đoạn 4: Wishlist, giỏ hàng, mã giảm giá, VNPay, đơn hàng, email.
Giai đoạn 5: Trang học, tiến độ, ghi chú, hỏi đáp, quiz, đánh giá, chứng chỉ.
Giai đoạn 6: Khu vực giảng viên (dashboard, wizard, builder giáo trình, doanh thu).
Giai đoạn 7: Khu vực admin (dashboard, CRUD, duyệt, báo cáo Excel).
Giai đoạn 8: Dark mode, trang lỗi, tối ưu hiệu năng, test, README hướng dẫn cài đặt.
Không được bỏ qua file nào, không viết "// TODO" hay "...". Nếu file dài, chia nhiều lượt nhưng phải đầy đủ.
Bắt đầu ngay với Giai đoạn 1.
```

Mẹo dùng prompt:

- Nếu AI viết giao diện chưa đẹp, gửi kèm ảnh chụp trang Udemy/Coursera làm tham chiếu và yêu cầu "làm lại trang X theo bố cục này, giữ design tokens".
- Sau mỗi giai đoạn, chạy `php artisan migrate:fresh --seed` và `npm run dev` để kiểm tra trước khi cho AI đi tiếp.
- Dùng Git, commit sau mỗi giai đoạn để quay lại được khi AI làm hỏng.

## 6. Kế hoạch triển khai và gợi ý bảo vệ

Với khoảng 10 tuần, nên dành 2 tuần cuối cho kiểm thử và viết báo cáo thay vì code thêm tính năng.

### Kế hoạch gợi ý

1. Tuần 1: Phân tích, vẽ use case, ERD, wireframe (Figma); khởi tạo dự án và Blade components (giai đoạn 1–2).
2. Tuần 2–3: Xác thực, trang chủ, danh sách, chi tiết khoá học (giai đoạn 3).
3. Tuần 4: Giỏ hàng, VNPay, đơn hàng (giai đoạn 4).
4. Tuần 5–6: Trang học, quiz, chứng chỉ (giai đoạn 5).
5. Tuần 7: Khu vực giảng viên (giai đoạn 6).
6. Tuần 8: Khu vực admin, dark mode, hoàn thiện giao diện (giai đoạn 7–8).
7. Tuần 9–10: Kiểm thử, sửa lỗi, deploy, viết báo cáo, làm slide.

### Cấu trúc báo cáo đồ án

1. Chương 1 — Tổng quan: lý do chọn đề tài, khảo sát hệ thống tương tự (Udemy, Unica, F8), mục tiêu, phạm vi.
2. Chương 2 — Cơ sở lý thuyết: Laravel, MVC, Blade, Eloquent, Tailwind, Alpine.js, VNPay.
3. Chương 3 — Phân tích thiết kế: use case tổng quát và chi tiết, đặc tả use case, biểu đồ tuần tự (mua khoá học, học bài, duyệt khoá), biểu đồ lớp, ERD, thiết kế giao diện.
4. Chương 4 — Cài đặt và kiểm thử: môi trường, ảnh chụp màn hình, bảng test case, kết quả.
5. Kết luận và hướng phát triển: gợi ý khoá học bằng AI, livestream, app mobile, chatbot hỗ trợ học tập.

### Gợi ý khi bảo vệ

- Chuẩn bị kịch bản demo 5–7 phút theo một mạch: giảng viên tạo khoá → admin duyệt → học viên mua bằng VNPay sandbox → học, làm quiz → nhận chứng chỉ → quét QR xác minh → dashboard doanh thu tăng.
- Chuẩn bị sẵn 3 tài khoản (admin, giảng viên, học viên) trên 3 trình duyệt/cửa sổ ẩn danh để chuyển nhanh.
- Quay video demo dự phòng phòng khi mạng hoặc VNPay sandbox lỗi.
- Ôn các câu hỏi hay gặp: vì sao chọn Laravel; Middleware và Policy khác nhau thế nào; chống SQL injection, XSS, CSRF ra sao; làm sao người chưa mua không xem được video; xử lý khi thanh toán lỗi giữa chừng (IPN + transaction); vấn đề N+1 query.
- Deploy lên hosting/VPS có tên miền (hoặc Railway/Render) để hội đồng truy cập trực tiếp — thường được cộng điểm.
- Hiểu từng dòng code mà AI viết: hội đồng thường yêu cầu mở code và giải thích, hoặc sửa nhanh một chức năng tại chỗ.

## 7. Tích hợp AI

Nên đưa vào 5 tính năng AI chính, xây bằng Laravel AI SDK (`laravel/ai`, gói chính thức của Laravel) và dùng Gemini API bản miễn phí để không tốn chi phí khi làm đồ án. Gói này yêu cầu PHP 8.3 và Laravel 12 trở lên; bộ Docker đã gửi dùng PHP 8.3, còn `composer create-project` cài sẵn bản Laravel mới nhất nên đáp ứng được.

### Tính năng AI

| Tính năng | Người dùng | Cách làm | Mức ưu tiên |
| --- | --- | --- | --- |
| Trợ lý học tập trong trang học: hỏi đáp theo nội dung bài đang xem | Học viên | Agent `LessonTutor`; nhét tiêu đề khoá, tên bài, nội dung/transcript bài vào `instructions` (RAG đơn giản); nhớ hội thoại bằng `RemembersConversations`; trả lời dạng stream | Bắt buộc |
| Tự sinh câu hỏi quiz từ nội dung bài | Giảng viên | Agent `QuizGenerator` với structured output (câu hỏi, 4 đáp án, đáp án đúng, giải thích); giảng viên xem trước, sửa rồi mới lưu | Bắt buộc |
| Viết mô tả khoá học, "Bạn sẽ học được gì", yêu cầu đầu vào, thẻ SEO | Giảng viên | Agent `CourseWriter`, structured output điền thẳng vào form wizard | Nên có |
| Tóm tắt bài học + flashcard ôn tập | Học viên | Agent `LessonSummarizer`; chạy bằng queue một lần, lưu cache vào cột `lessons.ai_summary` | Nên có |
| Tìm kiếm thông minh + gợi ý khoá học | Học viên | Embedding mô tả khoá học (Gemini Embedding), lưu dạng JSON trong MySQL, tính cosine bằng PHP (vài trăm khoá vẫn nhanh); gợi ý = vector trung bình các khoá đã mua | Nên có (dễ ghi điểm) |
| Kiểm duyệt đánh giá/hỏi đáp + phân tích cảm xúc | Admin | Agent `ReviewModerator` chạy qua queue khi có đánh giá mới: gắn nhãn tích cực/trung lập/tiêu cực, đánh dấu nội dung vi phạm; dashboard có biểu đồ cảm xúc | Tuỳ chọn |
| Chatbot tư vấn khoá học ở trang chủ | Khách | Agent `CourseAdvisor` có tool `SearchCourses` truy vấn DB để chỉ gợi ý khoá thật đang bán | Tuỳ chọn |

### Thiết kế kỹ thuật

- Thư mục: `app/Ai/Agents`, `app/Ai/Tools`; tầng `AiService` gom các lệnh gọi để controller không phụ thuộc trực tiếp vào nhà cung cấp.
- CSDL bổ sung: bảng `agent_conversations` và `agent_conversation_messages` (gói tự tạo); cột `lessons.transcript` (text), `lessons.ai_summary` (json), `courses.embedding` (json); `reviews.sentiment`, `reviews.is_flagged`; bảng `ai_usage_logs` (user\_id, feature, tokens, created\_at) để thống kê.
- Giới hạn: RateLimiter 30 câu hỏi/giờ cho mỗi học viên; chỉ học viên đã mua khoá mới hỏi được trợ lý của khoá đó; kiểm tra quyền sở hữu hội thoại trước khi `continue`.
- Ổn định: timeout 60 giây, try/catch hiển thị "Trợ lý đang bận, thử lại sau"; việc nặng (tóm tắt, embedding, kiểm duyệt) chạy qua queue; cache kết quả.
- Chống bịa: instructions yêu cầu chỉ trả lời trong phạm vi bài học, không biết thì nói không biết, trả lời tiếng Việt.
- Biến môi trường: `GEMINI_API_KEY` lấy miễn phí ở Google AI Studio. Bản miễn phí cho Google dùng dữ liệu để cải thiện sản phẩm, nên chỉ dùng dữ liệu mẫu, không đưa dữ liệu cá nhân thật vào.

### Giao diện AI

- Nhận diện thống nhất: biểu tượng lấp lánh + nhãn "AI" trên nền gradient tím (#7C3AED → #EC4899) để người xem nhận ra ngay đâu là tính năng AI.
- Trang học: tab "Trợ lý AI" cạnh tab Hỏi đáp (mobile: nút nổi góc phải mở panel trượt). Bong bóng chat, hiệu ứng đang gõ, chữ hiện dần theo stream, hiển thị markdown và code, 3 câu hỏi gợi ý nhanh ("Tóm tắt bài này", "Giải thích lại dễ hiểu hơn", "Cho tôi ví dụ").
- Builder giảng viên: nút "Tạo bằng AI" cạnh ô mô tả và trong màn hình quiz → modal hiện kết quả với skeleton loading, cho chỉnh sửa, nút "Dùng nội dung này" / "Tạo lại".
- Trang danh sách: công tắc "Tìm kiếm thông minh" trên ô tìm kiếm; trang chủ có mục "Gợi ý dành cho bạn" khi đã đăng nhập.
- Admin: thẻ thống kê lượt dùng AI theo tính năng + biểu đồ cảm xúc đánh giá; danh sách đánh giá bị AI đánh dấu để duyệt.

### Prompt bổ sung cho phần AI

Dán sau khi các giai đoạn trước đã chạy ổn:

```text
Dự án EduVerse (Laravel 12+, Blade, Tailwind, Alpine.js, MySQL) đã có sẵn các chức năng khoá học, bài học, quiz, đánh giá.
Dự án chạy bằng Docker, mã nguồn ở thư mục src, mọi lệnh chạy qua `docker compose exec app ...`.
Hãy tích hợp AI bằng Laravel AI SDK chính thức (composer require laravel/ai; đọc tài liệu tại https://laravel.com/docs/ai-sdk), nhà cung cấp mặc định Gemini (GEMINI_API_KEY), viết sao cho đổi sang OpenAI/Anthropic chỉ cần sửa config.

Các tính năng (làm theo thứ tự, xong mỗi mục thì dừng lại để tôi kiểm tra):
1. LessonTutor: trợ lý hỏi đáp trong trang học. Ngữ cảnh = tên khoá, tên bài, nội dung + transcript bài. Dùng RemembersConversations, trả lời stream. Chỉ trả lời trong phạm vi bài học, tiếng Việt, không biết thì nói không biết. Chỉ học viên đã mua mới dùng được; kiểm tra quyền sở hữu hội thoại; RateLimiter 30 câu/giờ/người.
2. QuizGenerator: giảng viên bấm "Tạo bằng AI" trong màn hình quiz, chọn số câu (5-20) và độ khó. Structured output: question, answers[4], correct_index, explanation. Hiện modal xem trước, cho sửa, lưu vào bảng questions/answers.
3. CourseWriter: từ tiêu đề + vài ý chính, sinh short_description, description (HTML), what_you_learn[], requirements[], meta_description; điền vào form wizard.
4. LessonSummarizer: chạy qua queue, lưu lessons.ai_summary (json: summary, key_points[], flashcards[{front, back}]); hiển thị ở tab "Tóm tắt AI" với flashcard lật được.
5. Tìm kiếm ngữ nghĩa + gợi ý: tạo embedding cho mỗi khoá (title + mô tả) lưu courses.embedding (json) qua queue khi tạo/sửa khoá; command `php artisan ai:embed-courses`. Tìm kiếm = cosine similarity tính bằng PHP, kết hợp với tìm theo từ khoá. "Gợi ý dành cho bạn" = vector trung bình các khoá đã mua, loại khoá đã mua.
6. ReviewModerator: khi có đánh giá/hỏi đáp mới, queue gắn sentiment (positive/neutral/negative) và is_flagged + lý do; admin có trang duyệt và biểu đồ cảm xúc.
7. CourseAdvisor (nếu còn thời gian): chatbot trang chủ có tool SearchCourses truy vấn DB, chỉ gợi ý khoá thật đang published.

Yêu cầu kỹ thuật: agent trong app/Ai/Agents, tool trong app/Ai/Tools, AiService làm lớp trung gian; migration bổ sung các cột/bảng cần thiết + bảng ai_usage_logs; timeout và try/catch hiển thị thông báo thân thiện; cache kết quả; viết test dùng fake của SDK, không gọi API thật trong test.

Giao diện: giữ design tokens hiện có; mọi thành phần AI có biểu tượng lấp lánh + nhãn "AI" gradient #7C3AED → #EC4899. Chat: bong bóng, typing indicator, stream chữ, render markdown (marked + DOMPurify), 3 câu hỏi gợi ý nhanh, responsive (mobile là panel trượt). Modal sinh nội dung có skeleton loading, nút "Dùng nội dung này" và "Tạo lại". Không để lộ API key ra phía trình duyệt.
```

### Khi bảo vệ

- Giải thích được 3 khái niệm hội đồng hay hỏi: RAG (đưa nội dung bài vào ngữ cảnh để AI trả lời đúng bài), embedding và cosine similarity (tìm theo nghĩa thay vì theo từ), structured output (bắt AI trả JSON đúng khuôn để lưu vào DB).
- Nêu hạn chế: AI có thể trả lời sai nên giảng viên luôn duyệt trước khi lưu; có giới hạn lượt gọi API; dữ liệu gửi sang bên thứ ba.
- Demo: hỏi trợ lý một câu đúng bài và một câu ngoài bài (AI từ chối lịch sự) để chứng minh có kiểm soát.

Nguồn: [Laravel AI SDK](https://laravel.com/docs/ai-sdk), [laravel/ai trên Packagist](https://packagist.org/packages/laravel/ai).
