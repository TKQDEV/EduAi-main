<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\InstructorRequest;
use App\Models\Order;
use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\CourseReviewedNotification;
use App\Notifications\InstructorRequestReviewedNotification;
use App\Services\AdminStatsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

/**
 * Giai đoạn 7: khu vực quản trị (duyệt khoá học / giảng viên, người dùng, danh mục, đơn hàng, mã giảm giá, đánh giá, banner, cài đặt, báo cáo).
 */
class AdminAreaTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
    }

    private function paidOrder(Course $course, int $total, array $attrs = []): Order
    {
        $order = Order::factory()->paid()->create(array_merge(['subtotal' => $total, 'total' => $total, 'paid_at' => now()], $attrs));
        $order->items()->create(['course_id' => $course->id, 'instructor_id' => $course->instructor_id, 'course_title' => $course->title, 'price' => $attrs['subtotal'] ?? $total]);

        return $order;
    }

    public function test_only_admin_can_access(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->actingAs(User::factory()->instructor()->create())->get('/admin/dashboard')->assertForbidden();
        $this->actingAs(User::factory()->student()->create())->get('/admin/users')->assertForbidden();
    }

    public function test_admin_pages_render(): void
    {
        $course = Course::factory()->create();
        $order = $this->paidOrder($course, 500000);
        $coupon = Coupon::factory()->create();
        Review::factory()->create(['course_id' => $course->id]);
        InstructorRequest::factory()->create();

        $this->actingAs($this->admin);
        foreach (['/admin/dashboard', '/admin/users', '/admin/users/'.$course->instructor_id, '/admin/instructor-requests', '/admin/categories',
            '/admin/courses', '/admin/courses/'.$course->id, '/admin/orders', '/admin/orders/'.$order->code, '/admin/coupons', '/admin/coupons/create',
            '/admin/coupons/'.$coupon->id.'/edit', '/admin/reviews', '/admin/banners', '/admin/settings', '/admin/reports',
            '/admin/reports?preset=custom&from=2020-01-01&to=2026-12-31', '/admin/search?q='.urlencode(mb_substr($course->title, 0, 6))] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_approve_and_reject_course(): void
    {
        Notification::fake();
        $course = Course::factory()->pending()->create();
        $this->actingAs($this->admin);

        // Từ chối cần lý do
        $this->post(route('admin.courses.reject', $course), ['reason' => 'ngắn'])->assertSessionHasErrors('reason');
        $this->post(route('admin.courses.reject', $course), ['reason' => 'Video bài 2 bị lỗi, vui lòng kiểm tra lại.'])->assertSessionHasNoErrors();
        $this->assertSame('rejected', $course->fresh()->status);
        $this->assertSame('Video bài 2 bị lỗi, vui lòng kiểm tra lại.', $course->fresh()->reject_reason);
        Notification::assertSentTo($course->instructor, CourseReviewedNotification::class, fn ($n) => ! $n->approved);

        // Không duyệt được khoá không ở trạng thái chờ duyệt
        $this->post(route('admin.courses.approve', $course))->assertSessionHasErrors('status');

        $course->refresh()->forceFill(['status' => 'pending'])->save();
        $this->post(route('admin.courses.approve', $course))->assertRedirect();
        $course->refresh();
        $this->assertSame('published', $course->status);
        $this->assertNull($course->reject_reason);
        $this->assertNotNull($course->published_at);
        Notification::assertSentTo($course->instructor, CourseReviewedNotification::class, fn ($n) => $n->approved);

        // Khoá đã xuất bản: đặt nổi bật, gỡ khỏi trang bán
        $this->patch(route('admin.courses.featured', $course));
        $this->assertTrue($course->fresh()->is_featured);
        $this->post(route('admin.courses.reject', $course), ['reason' => 'Nội dung vi phạm bản quyền.']);
        $this->assertSame('rejected', $course->fresh()->status);
        $this->assertFalse($course->fresh()->is_featured);
    }

    public function test_course_review_notification_email_renders(): void
    {
        $course = Course::factory()->create(['reject_reason' => 'Thiếu video']);
        $mail = (new CourseReviewedNotification($course, approved: false))->toMail($course->instructor);
        $this->assertStringContainsString('Thiếu video', implode(' ', $mail->introLines));
    }

    public function test_approve_and_reject_instructor_application(): void
    {
        Notification::fake();
        $this->actingAs($this->admin);

        $application = InstructorRequest::factory()->create(['status' => 'pending']);
        $student = $application->user;
        $student->forceFill(['role' => 'student'])->save();

        $this->post(route('admin.instructor-requests.approve', $application))->assertSessionHasNoErrors();
        $this->assertSame('approved', $application->fresh()->status);
        $this->assertSame('instructor', $student->fresh()->role);
        Notification::assertSentTo($student, InstructorRequestReviewedNotification::class);

        // Đã xử lý thì không xử lý lại
        $this->post(route('admin.instructor-requests.reject', $application), ['note' => 'Thử từ chối lại đơn đã duyệt'])->assertSessionHasErrors('status');

        $other = InstructorRequest::factory()->create(['status' => 'pending']);
        $this->post(route('admin.instructor-requests.reject', $other), ['note' => ''])->assertSessionHasErrors('note');
        $this->post(route('admin.instructor-requests.reject', $other), ['note' => 'Vui lòng bổ sung kinh nghiệm giảng dạy.']);
        $this->assertSame('rejected', $other->fresh()->status);
        $this->assertNotSame('instructor', $other->user->fresh()->role);
    }

    public function test_user_lock_and_role_management(): void
    {
        $user = User::factory()->student()->create();
        $otherAdmin = User::factory()->admin()->create();
        $this->actingAs($this->admin);

        $this->patch(route('admin.users.lock', $user))->assertRedirect();
        $this->assertTrue($user->fresh()->isLocked());

        // Tài khoản bị khoá không đăng nhập được, phiên đang mở bị đẩy ra
        $this->actingAs($user->fresh())->get('/my-courses')->assertRedirect(route('login'));

        $this->actingAs($this->admin)->patch(route('admin.users.lock', $user));
        $this->assertFalse($user->fresh()->isLocked());

        $this->patch(route('admin.users.role', $user), ['role' => 'instructor']);
        $this->assertSame('instructor', $user->fresh()->role);
        $this->patch(route('admin.users.role', $user), ['role' => 'superman'])->assertSessionHasErrors('role');

        // Không tự khoá mình, không động vào admin khác
        $this->patch(route('admin.users.lock', $this->admin))->assertStatus(422);
        $this->patch(route('admin.users.role', $otherAdmin), ['role' => 'student'])->assertForbidden();
        $this->assertSame('admin', $otherAdmin->fresh()->role);
    }

    public function test_category_crud_two_levels(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.categories.store'), ['name' => 'Lập trình Game', 'icon' => 'code'])->assertSessionHasNoErrors();
        $root = Category::where('slug', 'lap-trinh-game')->firstOrFail();

        $this->post(route('admin.categories.store'), ['name' => 'Unity', 'parent_id' => $root->id])->assertSessionHasNoErrors();
        $child = Category::where('name', 'Unity')->firstOrFail();
        $this->assertSame($root->id, $child->parent_id);

        // Tối đa 2 cấp; trùng slug bị chặn
        $this->post(route('admin.categories.store'), ['name' => 'Cấp 3', 'parent_id' => $child->id])->assertSessionHasErrors('parent_id');
        $this->post(route('admin.categories.store'), ['name' => 'Lập trình game'])->assertSessionHasErrors('slug');

        // Không xoá được danh mục còn con / còn khoá học
        $this->delete(route('admin.categories.destroy', $root))->assertSessionHas('error');
        Course::factory()->create(['category_id' => $child->id]);
        $this->delete(route('admin.categories.destroy', $child))->assertSessionHas('error');

        $empty = Category::factory()->create();
        $this->delete(route('admin.categories.destroy', $empty))->assertSessionHas('success');
        $this->assertModelMissing($empty);
    }

    public function test_coupon_crud_and_validation(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.coupons.store'), ['code' => 'sale 50', 'type' => 'percent', 'value' => 150])
            ->assertSessionHasErrors(['code', 'value']);
        $this->post(route('admin.coupons.store'), ['code' => 'fix', 'type' => 'fixed', 'value' => '50.000', 'max_discount' => 10000])
            ->assertSessionHasErrors('max_discount');

        $this->post(route('admin.coupons.store'), [
            'code' => 'tet2027', 'type' => 'percent', 'value' => 20, 'max_discount' => '200.000', 'min_order' => '300.000',
            'max_uses' => 100, 'expires_at' => now()->addMonth()->format('Y-m-d\TH:i'), 'is_active' => 1,
        ])->assertRedirect(route('admin.coupons.index'));
        $coupon = Coupon::where('code', 'TET2027')->firstOrFail();
        $this->assertSame([20, 200000, 300000], [$coupon->value, $coupon->max_discount, $coupon->min_order]);

        // Không giảm max_uses dưới số lượt đã dùng
        $coupon->forceFill(['used_count' => 10])->save();
        $this->put(route('admin.coupons.update', $coupon), ['code' => 'TET2027', 'type' => 'percent', 'value' => 20, 'max_uses' => 5])
            ->assertSessionHasErrors('max_uses');

        $this->patch(route('admin.coupons.toggle', $coupon));
        $this->assertFalse($coupon->fresh()->is_active);

        // Mã đã dùng trong đơn chỉ bị tắt, không bị xoá
        Order::factory()->create(['coupon_id' => $coupon->id]);
        $this->delete(route('admin.coupons.destroy', $coupon));
        $this->assertModelExists($coupon);

        $unused = Coupon::factory()->create();
        $this->delete(route('admin.coupons.destroy', $unused));
        $this->assertModelMissing($unused);
    }

    public function test_refund_revokes_enrollment(): void
    {
        $course = Course::factory()->create();
        $order = $this->paidOrder($course, 499000);
        $enrollment = Enrollment::factory()->create(['user_id' => $order->user_id, 'course_id' => $course->id, 'order_id' => $order->id]);
        $this->assertSame(1, $course->fresh()->students_count);
        $this->actingAs($this->admin);

        $this->post(route('admin.orders.refund', $order))->assertSessionHasErrors('confirm');
        $this->post(route('admin.orders.refund', $order), ['confirm' => 1])->assertSessionHas('success');

        $this->assertSame('refunded', $order->fresh()->status);
        $this->assertModelMissing($enrollment);
        $this->assertSame(0, $course->fresh()->students_count);

        // Đơn đã hoàn không hoàn lại lần nữa
        $this->post(route('admin.orders.refund', $order), ['confirm' => 1])->assertStatus(422);
    }

    public function test_hiding_review_updates_course_rating(): void
    {
        $course = Course::factory()->create();
        Review::factory()->create(['course_id' => $course->id, 'rating' => 5]);
        $bad = Review::factory()->create(['course_id' => $course->id, 'rating' => 1]);
        $this->assertEquals(3.0, $course->fresh()->rating_avg);

        $this->actingAs($this->admin)->patch(route('admin.reviews.toggle', $bad));
        $this->assertTrue($bad->fresh()->is_hidden);
        $this->assertEquals(5.0, $course->fresh()->rating_avg);
        $this->assertSame(1, $course->fresh()->reviews_count);
    }

    public function test_banner_crud(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin);

        $this->post(route('admin.banners.store'), ['title' => 'Thiếu ảnh'])->assertSessionHasErrors('image');
        $this->post(route('admin.banners.store'), [
            'title' => 'Khuyến mãi Tết', 'link' => 'javascript:alert(1)', 'image' => UploadedFile::fake()->image('b.jpg', 1600, 600),
        ])->assertSessionHasErrors('link');
        $this->post(route('admin.banners.store'), [
            'title' => 'Khuyến mãi Tết', 'link' => '/courses', 'is_active' => 1, 'image' => UploadedFile::fake()->image('b.jpg', 1600, 600),
        ])->assertSessionHasNoErrors();

        $banner = Banner::where('title', 'Khuyến mãi Tết')->firstOrFail();
        Storage::disk('public')->assertExists($banner->image);

        $second = Banner::create(['title' => 'B2', 'image' => 'http://x/y.jpg', 'sort_order' => 9, 'is_active' => true]);
        $this->postJson(route('admin.banners.reorder'), ['ids' => [$second->id, $banner->id]])->assertOk();
        $this->assertSame(1, $second->fresh()->sort_order);

        $image = $banner->image;
        $this->delete(route('admin.banners.destroy', $banner));
        Storage::disk('public')->assertMissing($image);
    }

    public function test_settings_are_saved_and_shown(): void
    {
        $this->actingAs($this->admin);

        $this->put(route('admin.settings.update'), ['site_name' => '', 'instructor_revenue_share' => 150])
            ->assertSessionHasErrors(['site_name', 'instructor_revenue_share']);

        $this->put(route('admin.settings.update'), [
            'site_name' => 'EduVerse Pro', 'contact_phone' => '1900 9999', 'instructor_revenue_share' => 80,
        ])->assertSessionHasNoErrors();

        $this->assertSame('EduVerse Pro', Setting::get('site_name'));
        $this->get('/')->assertOk()->assertSee('EduVerse Pro')->assertSee('1900 9999');
    }

    public function test_stats_and_excel_export(): void
    {
        Excel::fake();
        $course = Course::factory()->create();
        $this->paidOrder($course, 600000);
        $this->paidOrder($course, 400000, ['discount' => 100000, 'subtotal' => 500000]);
        Order::factory()->create(['total' => 999000]); // chưa thanh toán: không tính

        $stats = app(AdminStatsService::class);
        $this->assertSame(1000000, $stats->summary()['revenue']['value']);
        $this->assertSame(2, $stats->summary()['orders']['value']);
        $this->assertSame(1000000, $stats->monthly(now()->year)[now()->month]['revenue']);
        $this->assertSame(1000000, $stats->topCourses(now()->startOfYear(), now()->addDay())->first()->revenue);
        $this->assertSame(700000, $stats->byInstructor(now()->startOfYear(), now()->addDay())->first()->payout); // 70% mặc định

        $this->actingAs($this->admin);
        $this->get('/admin/reports/export?preset=this_month')->assertOk();
        Excel::assertDownloaded('bao-cao-doanh-thu-'.now()->startOfMonth()->format('Ymd').'-'.now()->format('Ymd').'.xlsx');
        $this->get('/admin/orders/export?status=paid')->assertOk();
    }
}
