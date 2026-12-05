# EduVerse – Nền tảng khoá học trực tuyến

Đồ án tốt nghiệp: website bán và học khoá học trực tuyến xây dựng bằng **Laravel 13 + Blade + Tailwind CSS + Alpine.js**.
Có ba vai trò: **học viên** mua khoá và học, **giảng viên** tạo và bán khoá, **quản trị viên** kiểm duyệt và quản lý toàn hệ thống.

| | |
|---|---|
| Website | http://localhost:7000 |
| phpMyAdmin | http://localhost:7002 (root / root) |
| Mailpit (hộp thư test) | http://localhost:7003 |
| MySQL (từ máy ngoài) | `localhost:7001`, CSDL `eduverse`, user `eduverse` / `secret` |

---

## Mục lục

1. [Tính năng](#1-tính-năng)
2. [Công nghệ](#2-công-nghệ)
3. [Cài đặt bằng Docker (khuyên dùng)](#3-cài-đặt-bằng-docker-khuyên-dùng)
4. [Tài khoản demo](#4-tài-khoản-demo)
5. [Cấu hình tuỳ chọn: AI, VNPay, Google, email](#5-cấu-hình-tuỳ-chọn)
6. [Lệnh thường dùng khi phát triển](#6-lệnh-thường-dùng-khi-phát-triển)
7. [Hiệu năng trong Docker trên Windows](#7-hiệu-năng-trong-docker-trên-windows)
8. [Kiểm thử](#8-kiểm-thử)
9. [Cấu trúc mã nguồn](#9-cấu-trúc-mã-nguồn)
10. [Xử lý sự cố](#10-xử-lý-sự-cố)

---

## 1. Tính năng

**Khách và học viên**
- Trang chủ với banner, danh mục, khoá nổi bật, khoá mới và giảng viên tiêu biểu.
- Danh sách khoá học: tìm kiếm, lọc theo danh mục / trình độ / giá / đánh giá, sắp xếp, phân trang.
- Trang chi tiết khoá học: giáo trình, video học thử, đánh giá, thông tin giảng viên, dữ liệu có cấu trúc (SEO).
- Đăng ký, đăng nhập (kể cả bằng Google), xác thực email, quên mật khẩu, hồ sơ cá nhân.
- Giỏ hàng, danh sách yêu thích, mã giảm giá, thanh toán qua **VNPay** (sandbox hoặc cổng giả lập nội bộ).
- Trang học: trình phát video (Plyr), bài đọc, quiz chấm điểm, ghi chú theo mốc thời gian, hỏi đáp, theo dõi tiến độ.
- Chứng chỉ PDF có mã QR khi hoàn thành khoá học, kèm trang xác minh chứng chỉ công khai.
- Đánh giá khoá học, thông báo trong ứng dụng và qua email, lịch sử đơn hàng.

**Giảng viên**
- Gửi đơn đăng ký trở thành giảng viên.
- Tạo khoá học theo 4 bước: thông tin cơ bản → chi tiết → giáo trình (kéo thả sắp xếp chương và bài) → giá. Sau đó gửi cho admin duyệt.
- Soạn quiz, trả lời hỏi đáp, xem đánh giá, danh sách học viên.
- Dashboard và báo cáo doanh thu có biểu đồ, xuất CSV.

**Quản trị viên**
- Dashboard tổng quan: doanh thu, đơn hàng, người dùng, lượt ghi danh, việc đang chờ xử lý.
- Duyệt hoặc từ chối khoá học và đơn đăng ký giảng viên (có email thông báo).
- Quản lý người dùng (đổi vai trò, khoá tài khoản), danh mục 2 cấp, đơn hàng (hoàn tiền, xuất Excel), mã giảm giá, đánh giá, banner.
- Cài đặt website: tên, liên hệ, mạng xã hội, tỉ lệ chia doanh thu cho giảng viên.
- Báo cáo doanh thu theo kỳ, xuất Excel nhiều sheet.

**Tính năng AI** (Laravel AI SDK, mặc định Gemini, nhãn ✨ AI tím–hồng)
- **Trợ lý học tập** trong trang học: hỏi đáp theo nội dung + transcript bài đang xem, trả lời dạng stream, nhớ hội thoại, chỉ trả lời trong phạm vi bài học. Chỉ học viên đã mua khoá dùng được, tối đa 30 câu/giờ.
- **Tóm tắt bài học + flashcard** lật được (tạo qua hàng đợi một lần, lưu lại dùng tiếp).
- **Tìm kiếm thông minh** theo nghĩa (embedding + cosine similarity) kết hợp tìm theo từ khoá; **"Gợi ý dành cho bạn"** ở trang chủ.
- Giảng viên: **sinh câu hỏi trắc nghiệm** từ nội dung chương (xem trước, sửa rồi mới lưu) và **viết mô tả khoá học** từ vài ý chính.
- Admin: **kiểm duyệt đánh giá / hỏi đáp** (phân tích cảm xúc, đánh dấu vi phạm), biểu đồ cảm xúc, thống kê lượt dùng AI.
- **Chatbot tư vấn khoá học** ở trang chủ, dùng công cụ tra cứu CSDL để chỉ gợi ý khoá thật đang bán.

**Giao diện**
- Responsive từ 360px, có **dark mode** (nút mặt trăng / mặt trời, lưu lựa chọn trong trình duyệt).
- Trang lỗi 401 / 403 / 404 / 419 / 429 / 500 / 503 tuỳ biến bằng tiếng Việt.

## 2. Công nghệ

| Thành phần | Công nghệ |
|---|---|
| Backend | PHP 8.3, Laravel 13, MySQL 8 |
| Giao diện | Blade, Tailwind CSS 3 (forms, typography), Alpine.js, Vite |
| Thư viện JS | Plyr (video), Chart.js (biểu đồ), SortableJS (kéo thả) |
| Package PHP | Breeze (xác thực), Socialite (Google), DomPDF (chứng chỉ), Simple QrCode, Laravel Excel |
| AI | Laravel AI SDK (`laravel/ai`), Google Gemini (đổi sang OpenAI / Anthropic chỉ cần sửa `.env`), marked + DOMPurify (hiển thị Markdown an toàn) |
| Hạ tầng dev | Docker Compose: PHP, Vite, queue worker, MySQL, phpMyAdmin, Mailpit |

## 3. Cài đặt bằng Docker (khuyên dùng)

Chỉ cần cài **Docker Desktop** (Windows: bật WSL 2 khi được hỏi). Không cần cài PHP, Composer, Node hay MySQL trên máy.

Chạy các lệnh sau trong thư mục dự án (PowerShell, CMD hoặc Git Bash đều được):

```bash
# 1. Tạo file cấu hình
cp .env.example .env            # PowerShell: Copy-Item .env.example .env

# 2. Build image và bật toàn bộ dịch vụ
docker compose up -d --build

# 3. Cài thư viện PHP rồi khởi động lại web
docker compose exec app composer install
docker compose restart app

# 4. Tạo khoá ứng dụng, bảng CSDL và dữ liệu mẫu
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan storage:link

# 5. Build giao diện (container vite đã tự chạy npm install)
docker compose exec vite npm run build
```

Sau đó mở http://localhost:7000.

> Lần đầu, container `vite` cần vài phút để chạy `npm install`. Xem tiến trình bằng `docker compose logs -f vite`.

**Muốn làm lại dữ liệu mẫu từ đầu** (xoá hết dữ liệu hiện có):

```bash
docker compose exec app php artisan migrate:fresh --seed
```

## 4. Tài khoản demo

Mật khẩu chung: **`password`**

| Vai trò | Email | Ghi chú |
|---|---|---|
| Quản trị viên | `admin@eduverse.test` | Vào `/admin` |
| Giảng viên | `instructor@eduverse.test` | Vào `/instructor` |
| Học viên | `student@eduverse.test` | Đã mua sẵn vài khoá, có tiến độ học và chứng chỉ |
| Tài khoản bị khoá | `locked@eduverse.test` | Dùng để thử chức năng khoá tài khoản |

Email gửi ra (xác thực, đặt lại mật khẩu, thông báo duyệt khoá...) không đi ra Internet mà nằm trong **Mailpit**: http://localhost:7003.

## 5. Cấu hình tuỳ chọn

Tất cả khai báo trong file `.env`. Sửa `.env` xong cần chạy `docker compose restart app queue`.

### AI (Gemini miễn phí)

Chưa có key thì mọi thành phần AI tự ẩn, website vẫn chạy bình thường.

1. Lấy API key miễn phí tại https://aistudio.google.com/apikey.
2. Điền vào `.env` rồi chạy `docker compose restart app queue`:
   ```env
   GEMINI_API_KEY=khoá_của_bạn
   ```
3. Tạo embedding cho các khoá học có sẵn (cho tìm kiếm thông minh và gợi ý) và cho AI phân tích các đánh giá mẫu:
   ```bash
   docker compose exec app php artisan ai:embed-courses --sync
   docker compose exec app php artisan ai:moderate-pending
   ```
   Khoá học, đánh giá và câu hỏi tạo mới sau này được xử lý tự động qua hàng đợi (container `queue` phải đang chạy).

Đổi nhà cung cấp: đặt `AI_PROVIDER=openai` (hoặc `anthropic`), điền `OPENAI_API_KEY` / `ANTHROPIC_API_KEY` và `AI_ENABLED=true`. Có thể chọn model bằng `GEMINI_TEXT_MODEL`, `GEMINI_EMBEDDING_MODEL`.

> Bản Gemini miễn phí cho phép Google dùng dữ liệu gửi lên để cải thiện sản phẩm, nên chỉ dùng với dữ liệu mẫu. API key chỉ nằm trên server, không bao giờ gửi xuống trình duyệt.

### Thanh toán VNPay

- **Để trống `VNPAY_TMN_CODE`**: hệ thống dùng **cổng thanh toán giả lập** (`/payment/vnpay/mock`). Cổng này đi đủ luồng chuyển hướng → chọn ngân hàng → trả kết quả → ghi danh, không cần tài khoản VNPay.
- **Dùng sandbox thật**:
  1. Đăng ký tại https://sandbox.vnpayment.vn/devreg.
  2. Điền vào `.env`:
     ```env
     VNPAY_TMN_CODE=mã_của_bạn
     VNPAY_HASH_SECRET=chuỗi_bí_mật
     ```
  3. Do localhost không nhận được IPN từ VNPay, hãy giữ `VNPAY_CONFIRM_ON_RETURN=true`. Hệ thống sẽ xác nhận đơn ở bước VNPay chuyển người dùng quay về website.

Hoàn tiền trong trang admin chỉ cập nhật trạng thái đơn và thu hồi quyền học. Việc chuyển tiền trả lại thực hiện trên cổng VNPay.

### Đăng nhập bằng Google

1. Tạo OAuth Client tại https://console.cloud.google.com.
2. Thêm Authorized redirect URI: `http://localhost:7000/auth/google/callback`.
3. Điền vào `.env`:
   ```env
   GOOGLE_CLIENT_ID=...
   GOOGLE_CLIENT_SECRET=...
   ```

Nếu để trống, nút “Đăng nhập với Google” vẫn hiện nhưng sẽ báo chưa cấu hình.

### Email thật (thay cho Mailpit)

Sửa các biến `MAIL_*` trong `.env` theo nhà cung cấp SMTP của bạn, ví dụ Gmail App Password. Email được gửi qua hàng đợi, nên container `queue` phải đang chạy.

## 6. Lệnh thường dùng khi phát triển

```bash
docker compose ps                                   # xem trạng thái các container
docker compose logs -f app                          # log máy chủ web
docker compose exec app php artisan <lệnh>          # chạy artisan
docker compose exec app php artisan tinker          # REPL
docker compose exec vite npm run build              # build CSS/JS cho bản chạy thật
docker compose restart app queue                    # áp dụng thay đổi file .php / .env
docker compose down                                 # tắt (dữ liệu MySQL vẫn giữ)
```

**Giao diện khi đang phát triển:** container `vite` chạy `npm run dev`, nên sửa CSS/JS/Blade thì trình duyệt tự cập nhật. Khi demo hoặc chấm bài, nên dùng bản build để trang nhẹ hơn:

```bash
docker compose stop vite
rm public/hot        # PowerShell: Remove-Item public/hot
docker compose exec app php artisan view:clear
```

Khi muốn sửa giao diện tiếp, chạy lại `docker compose start vite`.

**Thông báo và email** chạy qua hàng đợi (container `queue`). Sau khi sửa code Notification/Job, hãy chạy `docker compose restart queue`.

## 7. Hiệu năng trong Docker trên Windows

Trên Windows, mã nguồn được Docker đọc qua ổ mount từ ổ đĩa Windows. Mỗi lần PHP kiểm tra “file có thay đổi không” mất khoảng 2ms, và một trang Laravel kiểm tra hàng nghìn file. Kết quả đo trước khi tối ưu là **3–12 giây/trang**.

Dự án đã cấu hình sẵn (xem `docker-compose.yml` và `docker/php/opcache.ini`):

| Tối ưu | Tác dụng |
|---|---|
| OPcache không kiểm tra lại file (`PHP_OPCACHE_VALIDATE=0`) | Bỏ hàng nghìn lần kiểm tra file mỗi request |
| View đã biên dịch để trong container (`VIEW_COMPILED_PATH=/tmp/eduverse-views`) | Mỗi lần render component không phải chạm ổ mount |
| `app/View/OpcacheAwareBladeCompiler.php` | Sửa file `.blade.php` vẫn thấy ngay dù OPcache không kiểm tra lại file |
| `PHP_CLI_SERVER_WORKERS=4` | Xử lý song song trang, ảnh và AJAX |
| Cache danh mục, trang chủ, cài đặt website; eager loading | Mỗi trang 15–25 truy vấn, tổng khoảng 10ms |

Sau tối ưu: **khoảng 0,3–0,6 giây/trang**.

> ⚠️ **Lưu ý khi sửa code:** vì OPcache không kiểm tra lại file, sửa file **`.php`** (controller, model, route, config...) cần chạy
> `docker compose restart app queue` để thấy thay đổi. Sửa view **`.blade.php`** thì thấy ngay.
>
> Nếu muốn PHP tự nhận thay đổi như bình thường (đổi lại sẽ chậm hơn), thêm `PHP_OPCACHE_VALIDATE=1` vào `.env` rồi chạy `docker compose up -d`.

Ứng dụng tự cảnh báo truy vấn N+1 (quên eager loading). Khi chạy test thì báo lỗi luôn; khi chạy local thì ghi cảnh báo vào `storage/logs/laravel.log`.

## 8. Kiểm thử

Test dùng SQLite trong bộ nhớ, không ảnh hưởng dữ liệu MySQL.

```bash
docker compose exec app php artisan test
docker compose exec app php artisan test --filter=CheckoutTest    # chạy một nhóm
```

| File | Nội dung |
|---|---|
| `Auth/*`, `ProfileTest` | Đăng ký, đăng nhập, xác thực email, mật khẩu, hồ sơ |
| `AuthorizationTest` | Phân quyền theo vai trò, khoá tài khoản |
| `CatalogTest` | Trang chủ, danh sách, lọc, chi tiết khoá học |
| `CheckoutTest` | Giỏ hàng, mã giảm giá, VNPay (chữ ký, IPN, return), ghi danh |
| `LearningTest` | Trang học, tiến độ, quiz, ghi chú, hỏi đáp, chứng chỉ |
| `InstructorAreaTest` | Tạo khoá 4 bước, giáo trình, quiz, gửi duyệt, doanh thu |
| `AdminAreaTest` | Duyệt khoá và giảng viên, người dùng, danh mục, đơn hàng, coupon, banner, báo cáo |
| `ErrorPagesTest` | Các trang lỗi, 500 không lộ thông tin lỗi |

> **Không** chạy `php artisan config:cache` khi phát triển. Khi cấu hình bị cache, test sẽ bỏ qua cấu hình SQLite trong `phpunit.xml` và có thể chạy trên CSDL MySQL thật.

## 9. Cấu trúc mã nguồn

```
app/
├── Ai/
│   ├── Agents/              LessonTutor, QuizGenerator, CourseWriter, LessonSummarizer, ReviewModerator, CourseAdvisor
│   └── Tools/               SearchCourses (công cụ tra cứu khoá học cho chatbot)
├── Console/Commands/        ai:embed-courses, ai:moderate-pending
├── Exports/                 Xuất Excel (đơn hàng, báo cáo doanh thu nhiều sheet)
├── Http/
│   ├── Controllers/
│   │   ├── Auth/            Đăng nhập, đăng ký, Google, xác thực email (Breeze)
│   │   ├── Frontend/        Trang công khai: trang chủ, danh mục, khoá học, giảng viên
│   │   ├── Student/         Giỏ hàng, yêu thích, thanh toán, trang học, quiz, ghi chú,
│   │   │                    hỏi đáp, đánh giá, đơn hàng, chứng chỉ, thông báo
│   │   ├── Instructor/      Khu vực giảng viên
│   │   ├── Admin/           Khu vực quản trị
│   │   └── Payment/         VNPay (return, IPN, cổng giả lập)
│   ├── Middleware/          RoleMiddleware (role:admin), EnsureUserIsActive (khoá tài khoản)
│   └── Requests/            Kiểm tra dữ liệu form (thông báo lỗi tiếng Việt)
├── Jobs/                    Việc AI chạy nền: EmbedCourse, SummarizeLesson, ModerateContent
├── Models/                  User, Course, Section, Lesson, Order, Enrollment, Quiz...
├── Notifications/           Email + thông báo trong ứng dụng (chạy qua hàng đợi)
├── Policies/                Quyền trên khoá học, bài học...
├── Services/                Nghiệp vụ: Checkout, VNPay, Enrollment, Progress, Quiz, Certificate, Moderation, thống kê; AiService (lớp trung gian cho mọi lệnh gọi AI)
└── View/                    Component layout, view composer, Blade compiler
resources/
├── views/
│   ├── layouts/             app (trang công khai), dashboard (giảng viên/admin), learning, auth
│   ├── components/          button, card khoá học, modal, confirm-dialog, toast, icon...
│   ├── frontend/ student/ learning/ instructor/ admin/
│   └── errors/              Trang lỗi tuỳ biến
├── css/app.css              Tailwind + class dùng chung (.card, .form-control...)
└── js/                      app.js (Alpine store, toast, theme), instructor.js, ai.js (chat stream, flashcard, modal AI)
database/
├── migrations/
├── factories/
└── seeders/                 Dữ liệu demo: 8 danh mục, khoá học, đơn hàng, đánh giá
docker/php/opcache.ini       Cấu hình tốc độ PHP trong Docker
tests/Feature/               Test tính năng (xem mục 8)
```

## 10. Xử lý sự cố

| Hiện tượng | Cách xử lý |
|---|---|
| Sửa file `.php` nhưng web không đổi | `docker compose restart app queue` (xem mục 7) |
| Trang không có CSS, báo lỗi `Vite manifest not found` | `docker compose exec vite npm run build` |
| Trang trắng hoặc CSS không tải được sau khi tắt container vite | Xoá file `public/hot` |
| Không nhận được email | Kiểm tra container `queue` đang chạy (`docker compose ps`) và mở Mailpit http://localhost:7003 |
| Ảnh upload không hiển thị | `docker compose exec app php artisan storage:link` |
| Báo `SQLSTATE[HY000] [2002]` | MySQL chưa sẵn sàng, đợi khoảng 30 giây rồi tải lại. `DB_HOST` phải là `mysql`, không phải `127.0.0.1` |
| Cổng 7000–7003 bị chiếm | Đổi phần bên trái trong mục `ports` của `docker-compose.yml`, ví dụ `"8000:8000"`, và sửa `APP_URL` |
| Lỗi 419 “Phiên làm việc đã hết hạn” | Tải lại trang rồi thao tác lại (form mở quá lâu) |
