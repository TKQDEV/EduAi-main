<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Coupon;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Tạo đơn hàng rải trong 12 tháng (để biểu đồ doanh thu có dữ liệu),
 * kèm ghi danh, tiến độ học, lượt làm quiz và chứng chỉ khớp với nhau.
 */
class OrderSeeder extends Seeder
{
    private const BANKS = ['NCB', 'VCB', 'TCB', 'MB', 'ACB', 'VIB'];

    /** Bài học theo khoá (đã sắp xếp) để không truy vấn lặp */
    private array $lessonsByCourse = [];

    /** Gom tiến độ bài học để insert hàng loạt */
    private array $progressRows = [];

    public function run(): void
    {
        $courses = Course::published()->with(['sections.lessons.quiz'])->get()->keyBy('id');
        foreach ($courses as $course) {
            $this->lessonsByCourse[$course->id] = $course->sections->flatMap->lessons->values();
        }

        $paidCourses = $courses->where('price', '>', 0)->values();
        $freeCourses = $courses->where('price', 0)->values();
        $coupons = Coupon::whereIn('code', ['WELCOME10', 'GIAM50K', 'FLASH30'])->get();

        $students = User::where('role', User::ROLE_STUDENT)->where('status', 'active')->get();
        $demo = $students->firstWhere('email', 'student@eduverse.test');

        $this->seedDemoStudent($demo, $courses);

        // Khoá nổi bật xuất hiện nhiều lần trong "giỏ bốc thăm" -> bán chạy hơn, giống thực tế
        $weighted = $paidCourses->flatMap(fn (Course $c) => array_fill(0, $c->is_featured ? 4 : 1, $c));

        foreach ($students->where('id', '!=', $demo->id) as $student) {
            // 3-6 khoá có phí, chia thành nhiều đơn hàng
            $picked = $weighted->shuffle()->unique('id')->take(fake()->numberBetween(3, 6));
            $dates = [];
            foreach ($picked->chunk(fake()->numberBetween(1, 2)) as $group) {
                $date = $dates[] = $this->randomOrderDate();
                $coupon = fake()->boolean(25) ? $coupons->random() : null;
                $order = $this->createPaidOrder($student, $group, $date, $coupon);

                foreach ($group as $course) {
                    $this->enroll($student, $course, $order, $date, $this->randomProgress());
                }
            }

            // 40% học viên học thêm 1 khoá miễn phí
            if (fake()->boolean(40)) {
                $date = $dates[] = $this->randomOrderDate();
                $this->enroll($student, $freeCourses->random(), null, $date, $this->randomProgress());
            }

            // Ngày đăng ký phải trước đơn hàng đầu tiên
            $firstOrder = min($dates);
            if ($student->created_at->gt($firstOrder)) {
                $student->forceFill(['created_at' => $firstOrder->copy()->subDays(fake()->numberBetween(1, 10))])->save();
            }
        }

        $this->seedUnpaidOrders($students, $paidCourses);

        foreach (array_chunk($this->progressRows, 500) as $chunk) {
            DB::table('lesson_progress')->insert($chunk);
        }

        // Cập nhật số lượt đã dùng của mã giảm giá
        foreach ($coupons as $coupon) {
            $coupon->forceFill(['used_count' => Order::paid()->where('coupon_id', $coupon->id)->count()])->save();
        }
    }

    /** Học viên demo có dữ liệu cố định để demo khi bảo vệ */
    private function seedDemoStudent(User $demo, Collection $courses): void
    {
        $laravel = $courses->first(fn ($c) => str_starts_with($c->title, 'Laravel'));
        $python = $courses->first(fn ($c) => str_starts_with($c->title, 'Python'));
        $html = $courses->first(fn ($c) => str_starts_with($c->title, 'HTML'));

        $date = now()->subMonths(2);
        $order = $this->createPaidOrder($demo, collect([$laravel, $python]), $date, null);
        $this->enroll($demo, $laravel, $order, $date, 40);
        $this->enroll($demo, $python, $order, $date, 10);

        // Khoá miễn phí đã hoàn thành -> có chứng chỉ
        $this->enroll($demo, $html, null, now()->subMonths(4), 100);
    }

    private function createPaidOrder(User $user, Collection $courses, Carbon $date, ?Coupon $coupon): Order
    {
        $subtotal = $courses->sum(fn (Course $c) => $c->sale_price ?? $c->price);
        $discount = $coupon ? $coupon->discountFor($subtotal) : 0;

        $order = Order::create([
            'code' => Order::generateCode(),
            'user_id' => $user->id,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $subtotal - $discount,
            'coupon_id' => $discount ? $coupon->id : null,
            'coupon_code' => $discount ? $coupon->code : null,
            'payment_method' => 'vnpay',
            'status' => Order::STATUS_PAID,
            'transaction_no' => (string) fake()->numberBetween(13000000, 14999999),
            'bank_code' => fake()->randomElement(self::BANKS),
            'paid_at' => $date,
        ]);
        $order->forceFill(['created_at' => $date, 'updated_at' => $date])->save();

        foreach ($courses as $course) {
            $order->items()->create([
                'course_id' => $course->id,
                'instructor_id' => $course->instructor_id,
                'course_title' => $course->title,
                'price' => $course->sale_price ?? $course->price,
            ])->forceFill(['created_at' => $date, 'updated_at' => $date])->save();
        }

        return $order;
    }

    /** Đơn chờ thanh toán / thất bại: không tạo ghi danh */
    private function seedUnpaidOrders(Collection $students, Collection $paidCourses): void
    {
        foreach ([Order::STATUS_PENDING => 5, Order::STATUS_FAILED => 4] as $status => $count) {
            for ($i = 0; $i < $count; $i++) {
                $course = $paidCourses->random();
                $date = now()->subDays(fake()->numberBetween(0, 20))->subMinutes(fake()->numberBetween(0, 1440));
                $price = $course->sale_price ?? $course->price;

                $order = Order::create([
                    'code' => Order::generateCode(),
                    'user_id' => $students->random()->id,
                    'subtotal' => $price,
                    'total' => $price,
                    'payment_method' => 'vnpay',
                    'status' => $status,
                    'payment_data' => $status === Order::STATUS_FAILED ? ['vnp_ResponseCode' => '24', 'message' => 'Khách hàng huỷ giao dịch'] : null,
                ]);
                $order->forceFill(['created_at' => $date, 'updated_at' => $date])->save();
                $order->items()->create([
                    'course_id' => $course->id,
                    'instructor_id' => $course->instructor_id,
                    'course_title' => $course->title,
                    'price' => $price,
                ]);
            }
        }
    }

    /**
     * Ghi danh + tiến độ. $percent là tiến độ mong muốn; tiến độ thật được tính lại
     * đúng công thức: số bài hoàn thành / tổng số bài × 100.
     */
    private function enroll(User $user, Course $course, ?Order $order, Carbon $date, int $percent): void
    {
        if (Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->exists()) {
            return;
        }

        $lessons = $this->lessonsByCourse[$course->id];
        $total = $lessons->count();
        $finished = $percent >= 100;

        // Chưa hoàn thành thì không tính bài quiz cuối
        $toComplete = $finished ? $total : min((int) floor($total * $percent / 100), $total - 1);
        $completedLessons = $lessons->take($toComplete);

        $completedAt = $finished ? $date->copy()->addDays(fake()->numberBetween(7, 40))->min(now()) : null;

        foreach ($completedLessons as $k => $lesson) {
            $at = $date->copy()->addHours(($k + 1) * fake()->numberBetween(4, 30))->min($completedAt ?? now());
            $this->progressRows[] = [
                'user_id' => $user->id,
                'lesson_id' => $lesson->id,
                'is_completed' => true,
                'last_position' => $lesson->duration,
                'completed_at' => $at,
                'created_at' => $at,
                'updated_at' => $at,
            ];

            if ($lesson->type === 'quiz' && $lesson->quiz) {
                QuizAttempt::create([
                    'user_id' => $user->id,
                    'quiz_id' => $lesson->quiz->id,
                    'score' => fake()->randomElement([80, 100]),
                    'passed' => true,
                    'answers' => [],
                    'started_at' => $at->copy()->subMinutes(6),
                    'submitted_at' => $at,
                ]);
            }
        }

        $enrollment = new Enrollment([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'order_id' => $order?->id,
            'progress_percent' => $total ? (int) round($toComplete / $total * 100) : 0,
            'last_lesson_id' => ($completedLessons->last() ?? $lessons->first())?->id,
            'completed_at' => $completedAt,
        ]);
        $enrollment->forceFill(['created_at' => $date, 'updated_at' => $completedAt ?? $date])->save();

        if ($finished) {
            Certificate::create([
                'user_id' => $user->id,
                'course_id' => $course->id,
                'code' => (string) Str::uuid(),
                'issued_at' => $completedAt,
            ]);
        }
    }

    /** Phân bố tiến độ: 25% hoàn thành, còn lại đang học ở nhiều mức */
    private function randomProgress(): int
    {
        return match (true) {
            fake()->boolean(25) => 100,
            fake()->boolean(45) => fake()->numberBetween(30, 90),
            fake()->boolean(70) => fake()->numberBetween(5, 30),
            default => 0,
        };
    }

    /**
     * Ngày đặt hàng trong 12 tháng gần nhất. Tháng càng gần trọng số càng cao
     * để doanh thu có xu hướng tăng, nhưng tháng nào cũng có đơn.
     */
    private function randomOrderDate(): Carbon
    {
        // Trọng số theo số tháng trước: 11 tháng trước = 3, ..., 1 tháng trước = 13; tháng hiện tại (mới bắt đầu) = 4
        $weights = [0 => 4];
        for ($m = 1; $m <= 11; $m++) {
            $weights[$m] = 14 - $m;
        }

        $pick = mt_rand(1, array_sum($weights));
        foreach ($weights as $monthsAgo => $weight) {
            if (($pick -= $weight) <= 0) {
                break;
            }
        }

        $month = now()->subMonthsNoOverflow($monthsAgo)->startOfMonth();

        return $month->addDays(mt_rand(0, $month->daysInMonth - 1))
            ->setTime(mt_rand(7, 23), mt_rand(0, 59))
            ->min(now());
    }
}
