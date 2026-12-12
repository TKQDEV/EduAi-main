<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BecomeInstructorController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Frontend\AdvisorController;
use App\Http\Controllers\Frontend\CategoryController;
use App\Http\Controllers\Frontend\CourseController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\InstructorController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Instructor;
use App\Http\Controllers\Payment\VNPayController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\AiLearningController;
use App\Http\Controllers\Student\CartController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Student\CheckoutController;
use App\Http\Controllers\Student\CommentController;
use App\Http\Controllers\Student\EnrollController;
use App\Http\Controllers\Student\LearnController;
use App\Http\Controllers\Student\MyCourseController;
use App\Http\Controllers\Student\NoteController;
use App\Http\Controllers\Student\NotificationController;
use App\Http\Controllers\Student\OrderController;
use App\Http\Controllers\Student\QuizController;
use App\Http\Controllers\Student\ReviewController;
use App\Http\Controllers\Student\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Trang công khai (khách xem được)
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');

Route::get('/test-locale', function () {
    return response()->json([
        'locale' => app()->getLocale(),
        'translation' => __('test.welcome'),
        'session_locale' => session('locale'),
    ]);
});
// Chuyển đổi ngôn ngữ giao diện
Route::post('/locale', [LocaleController::class, 'update'])
    ->middleware('throttle:20,1')
    ->name('locale.switch');

Route::get('/test-locale-form', function () {
    return view('test-locale');
});

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');
Route::get('/instructors/{instructor}', [InstructorController::class, 'show'])->name('instructors.show');

// Chatbot AI tư vấn khoá học (khách cũng dùng được; giới hạn lượt trong controller)
Route::post('/ai/advisor', [AdvisorController::class, 'chat'])->middleware('throttle:10,1')->name('ai.advisor');
Route::delete('/ai/advisor', [AdvisorController::class, 'reset'])->name('ai.advisor.reset');

/*
|--------------------------------------------------------------------------
| Thanh toán VNPay
|--------------------------------------------------------------------------
| return: trình duyệt người dùng quay về; ipn: VNPay gọi server-to-server.
| mock: cổng giả lập khi chưa cấu hình VNPAY_TMN_CODE.
*/
Route::prefix('payment/vnpay')->name('payment.vnpay.')->controller(VNPayController::class)->group(function () {
    Route::get('/return', 'return')->name('return');
    Route::get('/ipn', 'ipn')->name('ipn');
    Route::get('/mock', 'mock')->name('mock');
    Route::post('/mock', 'mockSubmit')->name('mock.submit');
});

/*
|--------------------------------------------------------------------------
| Người dùng đã đăng nhập
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Sau đăng nhập: chuyển về khu vực theo vai trò
    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Yêu thích
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{course}', [WishlistController::class, 'toggle'])->whereNumber('course')->name('wishlist.toggle');

    // Giỏ hàng + mã giảm giá
    Route::controller(CartController::class)->prefix('cart')->name('cart.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::post('/coupon', 'applyCoupon')->name('coupon.apply');
        Route::delete('/coupon', 'removeCoupon')->name('coupon.remove');
        Route::delete('/{course}', 'destroy')->whereNumber('course')->name('destroy');
        Route::post('/{course}/wishlist', 'moveToWishlist')->whereNumber('course')->name('move-to-wishlist');
    });

    // Thanh toán / đăng ký học: yêu cầu đã xác thực email
    Route::middleware('verified')->group(function () {
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
        Route::post('/courses/{course:slug}/enroll', EnrollController::class)->name('courses.enroll');
        Route::post('/orders/{order:code}/pay', [OrderController::class, 'pay'])->middleware('throttle:10,1')->name('orders.pay');
    });

    Route::get('/checkout/result/{order:code}', [CheckoutController::class, 'result'])->name('checkout.result');

    // Lịch sử đơn hàng + hoá đơn
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order:code}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order:code}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');

    // Khoá học của tôi
    Route::get('/my-courses', MyCourseController::class)->name('student.my-courses');

    // Trang học
    Route::prefix('learn/{course:slug}')->group(function () {
        Route::get('/{lesson?}', [LearnController::class, 'show'])->whereNumber('lesson')->name('learn.show');
        Route::post('/lessons/{lesson}/complete', [LearnController::class, 'complete'])->name('learn.complete');
        Route::post('/lessons/{lesson}/position', [LearnController::class, 'position'])->name('learn.position');
        Route::get('/lessons/{lesson}/attachment', [LearnController::class, 'attachment'])->name('learn.attachment');

        // AI: trợ lý học tập (stream) + tóm tắt bài học
        Route::post('/lessons/{lesson}/ai/chat', [AiLearningController::class, 'chat'])->middleware('throttle:10,1')->name('learn.ai.chat');
        Route::get('/lessons/{lesson}/ai/history', [AiLearningController::class, 'history'])->name('learn.ai.history');
        Route::get('/lessons/{lesson}/ai/summary', [AiLearningController::class, 'summary'])->name('learn.ai.summary');
        Route::post('/lessons/{lesson}/ai/summary', [AiLearningController::class, 'generateSummary'])->middleware('throttle:5,1')->name('learn.ai.summary.generate');

        // Trắc nghiệm
        Route::post('/quizzes/{quiz}/start', [QuizController::class, 'start'])->name('quiz.start');
        Route::get('/attempts/{attempt}', [QuizController::class, 'take'])->name('quiz.take');
        Route::post('/attempts/{attempt}', [QuizController::class, 'submit'])->name('quiz.submit');
        Route::get('/attempts/{attempt}/result', [QuizController::class, 'result'])->name('quiz.result');
    });

    // Ghi chú (AJAX) + Hỏi đáp
    Route::post('/lessons/{lesson}/notes', [NoteController::class, 'store'])->name('notes.store');
    Route::patch('/notes/{note}', [NoteController::class, 'update'])->name('notes.update');
    Route::delete('/notes/{note}', [NoteController::class, 'destroy'])->name('notes.destroy');
    Route::post('/lessons/{lesson}/comments', [CommentController::class, 'store'])->middleware('throttle:20,1')->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Đánh giá khoá học
    Route::post('/courses/{course:slug}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/courses/{course:slug}/reviews', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Chứng chỉ
    Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
    Route::get('/certificates/{certificate:code}', [CertificateController::class, 'show'])->whereUuid('certificate')->name('certificates.show');
    Route::get('/certificates/{certificate:code}/download', [CertificateController::class, 'download'])->whereUuid('certificate')->name('certificates.download');

    // Thông báo
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::get('/notifications/{id}', [NotificationController::class, 'show'])->whereUuid('id')->name('notifications.show');
});

/*
|--------------------------------------------------------------------------
| Trở thành giảng viên
|--------------------------------------------------------------------------
*/
Route::get('/become-instructor', [BecomeInstructorController::class, 'show'])->name('become-instructor');
Route::post('/become-instructor', [BecomeInstructorController::class, 'store'])
    ->middleware(['auth', 'verified', 'throttle:5,1'])->name('become-instructor.store');

/*
|--------------------------------------------------------------------------
| Khu vực giảng viên (admin cũng vào được)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:instructor,admin'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::redirect('/', '/instructor/dashboard');
    Route::get('/dashboard', Instructor\DashboardController::class)->name('dashboard');
    Route::get('/revenue', [Instructor\RevenueController::class, 'index'])->name('revenue');
    Route::get('/revenue/export', [Instructor\RevenueController::class, 'export'])->name('revenue.export');
    Route::get('/students', [Instructor\StudentController::class, 'index'])->name('students');
    Route::get('/questions', [Instructor\QuestionController::class, 'index'])->name('questions');
    Route::post('/questions/{comment}/reply', [Instructor\QuestionController::class, 'reply'])->middleware('throttle:30,1')->name('questions.reply');
    Route::get('/reviews', [Instructor\ReviewController::class, 'index'])->name('reviews');

    // Khoá học + wizard 4 bước
    Route::get('/courses', [Instructor\CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', [Instructor\CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [Instructor\CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit/{step?}', [Instructor\CourseController::class, 'edit'])->whereNumber('step')->name('courses.edit');
    Route::put('/courses/{course}/step/{step}', [Instructor\CourseController::class, 'update'])->whereNumber('step')->name('courses.update');
    Route::delete('/courses/{course}', [Instructor\CourseController::class, 'destroy'])->name('courses.destroy');
    Route::post('/courses/{course}/submit', [Instructor\CourseController::class, 'submit'])->name('courses.submit');
    Route::post('/courses/{course}/withdraw', [Instructor\CourseController::class, 'withdraw'])->name('courses.withdraw');

    // Giáo trình (bước 3)
    Route::post('/courses/{course}/sections', [Instructor\CurriculumController::class, 'storeSection'])->name('sections.store');
    Route::put('/courses/{course}/sections/{section}', [Instructor\CurriculumController::class, 'updateSection'])->name('sections.update');
    Route::delete('/courses/{course}/sections/{section}', [Instructor\CurriculumController::class, 'destroySection'])->name('sections.destroy');
    Route::post('/courses/{course}/lessons', [Instructor\CurriculumController::class, 'storeLesson'])->name('lessons.store');
    Route::put('/courses/{course}/lessons/{lesson}', [Instructor\CurriculumController::class, 'updateLesson'])->name('lessons.update');
    Route::delete('/courses/{course}/lessons/{lesson}', [Instructor\CurriculumController::class, 'destroyLesson'])->name('lessons.destroy');
    Route::post('/courses/{course}/curriculum/reorder', [Instructor\CurriculumController::class, 'reorder'])->name('curriculum.reorder');

    // Soạn câu hỏi trắc nghiệm
    Route::get('/courses/{course}/lessons/{lesson}/quiz', [Instructor\QuizEditorController::class, 'edit'])->name('quiz.edit');
    Route::post('/courses/{course}/lessons/{lesson}/questions', [Instructor\QuizEditorController::class, 'store'])->name('questions.store');
    Route::put('/courses/{course}/lessons/{lesson}/questions/{question}', [Instructor\QuizEditorController::class, 'update'])->name('questions.update');
    Route::delete('/courses/{course}/lessons/{lesson}/questions/{question}', [Instructor\QuizEditorController::class, 'destroy'])->name('questions.destroy');
    Route::post('/courses/{course}/lessons/{lesson}/questions/reorder', [Instructor\QuizEditorController::class, 'reorder'])->name('questions.reorder');

    // Trợ lý AI cho giảng viên
    Route::post('/courses/{course}/lessons/{lesson}/ai/quiz', [Instructor\AiAssistantController::class, 'generateQuiz'])->middleware('throttle:6,1')->name('ai.quiz.generate');
    Route::post('/courses/{course}/lessons/{lesson}/ai/quiz/save', [Instructor\AiAssistantController::class, 'storeQuiz'])->name('ai.quiz.store');
    Route::post('/courses/{course}/ai/content', [Instructor\AiAssistantController::class, 'writeCourse'])->middleware('throttle:6,1')->name('ai.course-content');
});

/*
|--------------------------------------------------------------------------
| Khu vực quản trị
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');
    Route::get('/search', Admin\SearchController::class)->name('search');

    Route::get('/reports', [Admin\ReportController::class, 'index'])->name('reports');
    Route::get('/reports/export', [Admin\ReportController::class, 'export'])->name('reports.export');

    // Người dùng & giảng viên
    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [Admin\UserController::class, 'show'])->name('users.show');
    Route::patch('/users/{user}/role', [Admin\UserController::class, 'updateRole'])->name('users.role');
    Route::patch('/users/{user}/lock', [Admin\UserController::class, 'toggleLock'])->name('users.lock');
    Route::get('/instructor-requests', [Admin\InstructorRequestController::class, 'index'])->name('instructor-requests.index');
    Route::post('/instructor-requests/{application}/approve', [Admin\InstructorRequestController::class, 'approve'])->name('instructor-requests.approve');
    Route::post('/instructor-requests/{application}/reject', [Admin\InstructorRequestController::class, 'reject'])->name('instructor-requests.reject');

    // Nội dung
    Route::get('/categories', [Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/courses', [Admin\CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [Admin\CourseController::class, 'show'])->name('courses.show');
    Route::post('/courses/{course}/approve', [Admin\CourseController::class, 'approve'])->name('courses.approve');
    Route::post('/courses/{course}/reject', [Admin\CourseController::class, 'reject'])->name('courses.reject');
    Route::patch('/courses/{course}/featured', [Admin\CourseController::class, 'toggleFeatured'])->name('courses.featured');

    Route::get('/reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/toggle', [Admin\ReviewController::class, 'toggle'])->name('reviews.toggle');
    Route::delete('/reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');

    // AI & kiểm duyệt
    Route::get('/ai', [Admin\AiController::class, 'index'])->name('ai.index');
    Route::patch('/ai/reviews/{review}/dismiss', [Admin\AiController::class, 'dismissReview'])->name('ai.reviews.dismiss');
    Route::patch('/ai/comments/{comment}/dismiss', [Admin\AiController::class, 'dismissComment'])->name('ai.comments.dismiss');
    Route::delete('/ai/comments/{comment}', [Admin\AiController::class, 'destroyComment'])->name('ai.comments.destroy');

    Route::get('/banners', [Admin\BannerController::class, 'index'])->name('banners.index');
    Route::post('/banners', [Admin\BannerController::class, 'store'])->name('banners.store');
    Route::post('/banners/reorder', [Admin\BannerController::class, 'reorder'])->name('banners.reorder');
    Route::put('/banners/{banner}', [Admin\BannerController::class, 'update'])->name('banners.update');
    Route::patch('/banners/{banner}/toggle', [Admin\BannerController::class, 'toggle'])->name('banners.toggle');
    Route::delete('/banners/{banner}', [Admin\BannerController::class, 'destroy'])->name('banners.destroy');

    // Bán hàng
    Route::get('/orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/export', [Admin\OrderController::class, 'export'])->name('orders.export');
    Route::get('/orders/{order:code}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order:code}/refund', [Admin\OrderController::class, 'refund'])->name('orders.refund');

    Route::resource('coupons', Admin\CouponController::class)->except('show');
    Route::patch('/coupons/{coupon}/toggle', [Admin\CouponController::class, 'toggle'])->name('coupons.toggle');

    Route::get('/settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [Admin\SettingController::class, 'update'])->name('settings.update');
});

// Xác minh chứng chỉ công khai (quét QR)
Route::get('/certificates/verify/{code?}', [CertificateController::class, 'verify'])->name('certificates.verify');

/*
|--------------------------------------------------------------------------
| UI Kit: xem trước design system (chỉ bật ở môi trường local)
|--------------------------------------------------------------------------
*/
if (app()->environment('local')) {
    Route::prefix('ui-kit')->name('ui-kit.')->group(function () {
        Route::view('/', 'ui-kit.index')->name('index');
        Route::view('/learning', 'ui-kit.learning')->name('learning');
        Route::get('/dashboard/{area?}', fn (string $area = 'instructor') => view('ui-kit.dashboard', ['area' => $area]))
            ->whereIn('area', ['instructor', 'admin'])
            ->name('dashboard');
    });
}

require __DIR__.'/auth.php';
