<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Course;
use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderPaidNotification;
use App\Services\CheckoutService;
use App\Services\VNPayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Giai đoạn 4: yêu thích, giỏ hàng, mã giảm giá, thanh toán VNPay, đơn hàng, email.
 */
class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private User $student;

    protected function setUp(): void
    {
        parent::setUp();

        config(['vnpay.tmn_code' => null]); // dùng cổng giả lập, chữ ký vẫn được kiểm tra như thật
        $this->student = User::factory()->create();
    }

    private function paidCourse(int $price = 500000): Course
    {
        return Course::factory()->create(['price' => $price, 'sale_price' => null]);
    }

    /** Dữ liệu VNPay trả về đã ký đúng */
    private function vnpayResponse(Order $order, string $code = '00', ?int $amount = null): array
    {
        return app(VNPayService::class)->sign([
            'vnp_Amount' => ($amount ?? $order->total) * 100,
            'vnp_BankCode' => 'NCB',
            'vnp_ResponseCode' => $code,
            'vnp_TransactionStatus' => $code === '00' ? '00' : '02',
            'vnp_TransactionNo' => '14123456',
            'vnp_TmnCode' => 'EDUVERSE',
            'vnp_TxnRef' => $order->code,
            'vnp_OrderInfo' => 'Thanh toan don hang ' . $order->code,
        ]);
    }

    private function createPendingOrder(Course ...$courses): Order
    {
        foreach ($courses as $course) {
            $this->student->cartItems()->create(['course_id' => $course->id]);
        }

        $this->actingAs($this->student)->post(route('checkout.store'), ['payment_method' => 'vnpay', 'terms' => '1']);

        return Order::latest('id')->firstOrFail();
    }

    // ---------------- Yêu thích ----------------

    public function test_wishlist_toggle(): void
    {
        $course = $this->paidCourse();

        $this->actingAs($this->student)->postJson(route('wishlist.toggle', $course))
            ->assertOk()->assertJson(['wishlisted' => true, 'count' => 1]);
        $this->actingAs($this->student)->get(route('wishlist.index'))->assertOk()->assertSee($course->title);

        $this->actingAs($this->student)->postJson(route('wishlist.toggle', $course))
            ->assertOk()->assertJson(['wishlisted' => false, 'count' => 0]);
    }

    public function test_guest_wishlist_returns_401(): void
    {
        $this->postJson(route('wishlist.toggle', $this->paidCourse()))->assertUnauthorized();
    }

    // ---------------- Giỏ hàng ----------------

    public function test_add_to_cart_and_buy_now(): void
    {
        $course = $this->paidCourse();

        $this->actingAs($this->student)->post(route('cart.store'), ['course_id' => $course->id])->assertSessionHas('success');
        $this->assertDatabaseHas('carts', ['user_id' => $this->student->id, 'course_id' => $course->id]);

        $other = $this->paidCourse();
        $this->actingAs($this->student)->post(route('cart.store'), ['course_id' => $other->id, 'buy_now' => 1])
            ->assertRedirect(route('checkout.index'));

        $this->actingAs($this->student)->get(route('cart.index'))->assertOk()->assertSee($course->title)->assertSee($other->title);
    }

    public function test_cannot_add_owned_own_or_free_course_to_cart(): void
    {
        $owned = $this->paidCourse();
        $this->student->enrollments()->create(['course_id' => $owned->id]);
        $free = Course::factory()->free()->create();
        $instructor = User::factory()->instructor()->create();
        $mine = Course::factory()->for($instructor, 'instructor')->create();

        foreach ([[$this->student, $owned], [$this->student, $free], [$instructor, $mine]] as [$user, $course]) {
            $this->actingAs($user)->post(route('cart.store'), ['course_id' => $course->id])->assertSessionHas('warning');
        }

        $this->assertDatabaseCount('carts', 0);
    }

    public function test_remove_and_move_to_wishlist(): void
    {
        [$a, $b] = [$this->paidCourse(), $this->paidCourse()];
        $this->student->cartItems()->createMany([['course_id' => $a->id], ['course_id' => $b->id]]);

        $this->actingAs($this->student)->delete(route('cart.destroy', $a));
        $this->actingAs($this->student)->post(route('cart.move-to-wishlist', $b));

        $this->assertDatabaseCount('carts', 0);
        $this->assertDatabaseHas('wishlists', ['user_id' => $this->student->id, 'course_id' => $b->id]);
    }

    // ---------------- Mã giảm giá ----------------

    public function test_apply_valid_coupon(): void
    {
        Coupon::factory()->create(['code' => 'GIAM10', 'type' => 'percent', 'value' => 10, 'max_discount' => null, 'min_order' => 0, 'max_uses' => null, 'starts_at' => null, 'expires_at' => now()->addDay(), 'is_active' => true]);
        $this->student->cartItems()->create(['course_id' => $this->paidCourse(500000)->id]);

        $this->actingAs($this->student)->post(route('cart.coupon.apply'), ['coupon' => 'giam10'])->assertSessionHasNoErrors();
        $this->assertSame('GIAM10', session(CheckoutService::COUPON_SESSION_KEY));

        $summary = app(CheckoutService::class)->summary($this->student, 'GIAM10');
        $this->assertSame(50000, $summary['discount']);
        $this->assertSame(450000, $summary['total']);
    }

    public function test_invalid_coupons_are_rejected_with_reason(): void
    {
        $this->student->cartItems()->create(['course_id' => $this->paidCourse(200000)->id]);
        $base = ['type' => 'fixed', 'value' => 50000, 'min_order' => 0, 'max_uses' => null, 'starts_at' => null, 'expires_at' => null, 'is_active' => true];

        Coupon::factory()->create(['code' => 'HETHAN'] + ['expires_at' => now()->subDay()] + $base);
        Coupon::factory()->create(['code' => 'HETLUOT'] + ['max_uses' => 5] + $base)->forceFill(['used_count' => 5])->save();
        Coupon::factory()->create(['code' => 'TAMDUNG'] + ['is_active' => false] + $base);
        Coupon::factory()->create(['code' => 'DONLON'] + ['min_order' => 1000000] + $base);

        $expected = [
            'KHONGCO' => 'coupon.errors.not_found',
            'HETHAN' => 'coupon.errors.expired',
            'HETLUOT' => 'coupon.errors.exhausted',
            'TAMDUNG' => 'coupon.errors.inactive',
            'DONLON' => 'coupon.errors.minimum_order',
        ];

        foreach ($expected as $code => $translationKey) {
            $this->actingAs($this->student)
                ->from(route('cart.index'))
                ->post(route('cart.coupon.apply'), ['coupon' => $code])
                ->assertSessionHasErrors('coupon');

            $replace = $code === 'DONLON'
                ? ['amount' => vnd(1_000_000)]
                : [];

            $expectedMessage = __($translationKey, $replace);

            $this->assertSame(
                $expectedMessage,
                session('errors')->first('coupon'),
                "Unexpected coupon error message for {$code}"
            );
        }
    }

    // ---------------- Đăng ký khoá miễn phí ----------------

    public function test_enroll_free_course(): void
    {
        $free = Course::factory()->free()->create();

        $this->actingAs($this->student)->post(route('courses.enroll', $free))->assertSessionHas('success');

        $this->assertTrue($this->student->hasEnrolled($free));
        $this->assertSame(1, $free->fresh()->students_count);
    }

    public function test_cannot_enroll_paid_course_for_free(): void
    {
        $course = $this->paidCourse();

        $this->actingAs($this->student)->post(route('courses.enroll', $course))->assertSessionHas('warning');
        $this->assertFalse($this->student->hasEnrolled($course));
    }

    public function test_unverified_user_cannot_checkout(): void
    {
        $this->actingAs(User::factory()->unverified()->create())->get(route('checkout.index'))
            ->assertRedirect(route('verification.notice'));
    }

    // ---------------- Thanh toán VNPay ----------------

    public function test_checkout_creates_pending_order_and_redirects_to_gateway(): void
    {
        $course = $this->paidCourse(500000);
        $this->student->cartItems()->create(['course_id' => $course->id]);

        $response = $this->actingAs($this->student)->post(route('checkout.store'), ['payment_method' => 'vnpay', 'terms' => '1']);

        $order = Order::firstOrFail();
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        $this->assertSame(500000, $order->total);
        $this->assertSame($course->title, $order->items->first()->course_title);

        $location = $response->headers->get('Location');
        $this->assertStringStartsWith(route('payment.vnpay.mock'), $location);
        $this->assertStringContainsString('vnp_Amount=50000000', $location);
        $this->assertStringContainsString('vnp_SecureHash=', $location);

        // Chữ ký trong URL hợp lệ
        parse_str(parse_url($location, PHP_URL_QUERY), $params);
        $this->assertTrue(app(VNPayService::class)->verify($params));
    }

    public function test_checkout_requires_terms(): void
    {
        $this->student->cartItems()->create(['course_id' => $this->paidCourse()->id]);

        $this->actingAs($this->student)->post(route('checkout.store'), ['payment_method' => 'vnpay'])->assertSessionHasErrors('terms');
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_valid_ipn_marks_order_paid_and_enrolls(): void
    {
        Notification::fake();
        $coupon = Coupon::factory()->create(['code' => 'GIAM50K', 'type' => 'fixed', 'value' => 50000, 'min_order' => 0, 'max_uses' => 10, 'starts_at' => null, 'expires_at' => null, 'is_active' => true]);
        [$a, $b] = [$this->paidCourse(300000), $this->paidCourse(200000)];
        session([CheckoutService::COUPON_SESSION_KEY => 'GIAM50K']);

        $order = $this->createPendingOrder($a, $b);
        $this->assertSame(450000, $order->total);

        $this->getJson(route('payment.vnpay.ipn', $this->vnpayResponse($order)))
            ->assertExactJson(['RspCode' => '00', 'Message' => 'Confirm Success']);

        $order->refresh();
        $this->assertTrue($order->isPaid());
        $this->assertSame('14123456', $order->transaction_no);
        $this->assertTrue($this->student->hasEnrolled($a));
        $this->assertTrue($this->student->hasEnrolled($b));
        $this->assertSame(1, $coupon->fresh()->used_count);
        $this->assertDatabaseCount('carts', 0);
        Notification::assertSentTo($this->student, OrderPaidNotification::class);

        // IPN gửi lại -> không xử lý lần 2
        $this->getJson(route('payment.vnpay.ipn', $this->vnpayResponse($order)))->assertJson(['RspCode' => '02']);
        $this->assertSame(1, $coupon->fresh()->used_count);
    }

    public function test_ipn_rejects_bad_signature_and_amount(): void
    {
        $order = $this->createPendingOrder($this->paidCourse());

        $tampered = $this->vnpayResponse($order);
        $tampered['vnp_ResponseCode'] = '00';
        $tampered['vnp_Amount'] = '100';
        $this->getJson(route('payment.vnpay.ipn', $tampered))->assertJson(['RspCode' => '97']);

        $this->getJson(route('payment.vnpay.ipn', $this->vnpayResponse($order, amount: 1000)))->assertJson(['RspCode' => '04']);

        $this->assertSame(Order::STATUS_PENDING, $order->fresh()->status);
        $this->assertDatabaseCount('enrollments', 0);
    }

    public function test_return_url_handles_success_and_failure(): void
    {
        $order = $this->createPendingOrder($this->paidCourse());

        $this->actingAs($this->student)->get(route('payment.vnpay.return', $this->vnpayResponse($order, '24')))
            ->assertRedirect(route('checkout.result', $order));
        $this->assertSame(Order::STATUS_FAILED, $order->fresh()->status);

        $this->actingAs($this->student)->get(route('checkout.result', $order))
            ->assertOk()
            ->assertSee(__('checkout.result.failed_heading'));

        // Thanh toán lại -> mã đơn mới, trạng thái chờ
        $this->actingAs($this->student)->post(route('orders.pay', $order))->assertRedirect();
        $order->refresh();
        $this->assertSame(Order::STATUS_PENDING, $order->status);

        $this->actingAs($this->student)->get(route('payment.vnpay.return', $this->vnpayResponse($order)))
            ->assertRedirect(route('checkout.result', $order));
        $this->assertTrue($order->fresh()->isPaid());
        $this->actingAs($this->student)->get(route('checkout.result', $order))
            ->assertOk()
            ->assertSee(__('checkout.result.success_heading'));
    }

    public function test_mock_gateway_full_flow(): void
    {
        $order = $this->createPendingOrder($course = $this->paidCourse());
        $url = app(VNPayService::class)->createPaymentUrl($order, '127.0.0.1');
        parse_str(parse_url($url, PHP_URL_QUERY), $params);

        $this->actingAs($this->student)->get($url)->assertOk()->assertSee($order->code);

        $this->actingAs($this->student)
            ->post(route('payment.vnpay.mock.submit'), ['params' => $params, 'result' => 'success', 'bank' => 'NCB'])
            ->assertRedirect();

        $this->assertTrue($order->fresh()->isPaid());
        $this->assertTrue($this->student->hasEnrolled($course));
    }

    public function test_full_discount_coupon_completes_order_without_gateway(): void
    {
        Coupon::factory()->create(['code' => 'FREE100', 'type' => 'percent', 'value' => 100, 'max_discount' => null, 'min_order' => 0, 'max_uses' => null, 'starts_at' => null, 'expires_at' => null, 'is_active' => true]);
        session([CheckoutService::COUPON_SESSION_KEY => 'FREE100']);

        $order = $this->createPendingOrder($course = $this->paidCourse());

        $this->assertTrue($order->isPaid());
        $this->assertSame('free', $order->payment_method);
        $this->assertTrue($this->student->hasEnrolled($course));
    }

    // ---------------- Đơn hàng ----------------

    public function test_orders_history_ignores_unknown_status_filter(): void
    {
        $order = $this->createPendingOrder($this->paidCourse());

        $this->actingAs($this->student)
            ->get(route('orders.index', ['status' => 'invalid-status']))
            ->assertOk()
            ->assertSee($order->code);
    }
    public function test_orders_history_invoice_and_privacy(): void
    {
        $order = $this->createPendingOrder($this->paidCourse());
        app(CheckoutService::class)->markPaid($order, $this->vnpayResponse($order));

        $this->actingAs($this->student)->get(route('orders.index'))->assertOk()->assertSee($order->code);
        $response = $this->actingAs($this->student)
            ->get(route('orders.show', $order));

        $response->assertOk()
            ->assertSee(__('order.detail.invoice_title'));
        $this->actingAs($this->student)->get(route('orders.invoice', $order))
            ->assertOk()->assertHeader('content-type', 'application/pdf');

        $this->actingAs(User::factory()->create())->get(route('orders.show', $order))->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get(route('orders.show', $order))->assertOk();
    }

    public function test_order_paid_email_content(): void
    {
        $order = $this->createPendingOrder($course = $this->paidCourse());
        app(CheckoutService::class)->markPaid($order->fresh(), $this->vnpayResponse($order));

        $mail = (new OrderPaidNotification($order->fresh()->load('items')))->toMail($this->student);

        $mail->assertSeeInHtml($order->code);
        $mail->assertSeeInHtml($course->title);
        $this->assertStringContainsString('Xác nhận thanh toán', $mail->envelope()->subject);
    }
}
