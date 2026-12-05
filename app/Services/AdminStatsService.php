<?php

namespace App\Services;

use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Repositories\Contracts\InstructorRequestRepositoryInterface;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\ReviewRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Số liệu toàn hệ thống cho dashboard và báo cáo của quản trị viên.
 * Doanh thu = tổng tiền thực thu của đơn đã thanh toán (đã trừ mã giảm giá).
 * Nhóm theo ngày/tháng bằng PHP để chạy được trên cả MySQL lẫn SQLite (môi trường test).
 */
class AdminStatsService
{
    public function __construct(
        private readonly OrderRepositoryInterface $orders,
        private readonly UserRepositoryInterface $users,
        private readonly EnrollmentRepositoryInterface $enrollments,
        private readonly CourseRepositoryInterface $courses,
        private readonly InstructorRequestRepositoryInterface $applications,
        private readonly ReviewRepositoryInterface $reviews,
        private readonly CommentRepositoryInterface $comments,
        private readonly CategoryRepositoryInterface $categories,
    ) {}

    /** 4 thẻ thống kê kèm % thay đổi so với tháng trước */
    public function summary(): array
    {
        $thisMonth = now()->startOfMonth();
        $lastMonth = $thisMonth->copy()->subMonth();

        $revenueNow = $this->orders->sumPaidTotal($thisMonth);
        $revenuePrev = $this->orders->sumPaidTotal($lastMonth, $thisMonth);
        $ordersNow = $this->orders->countPaid($thisMonth);
        $ordersPrev = $this->orders->countPaid($lastMonth, $thisMonth);
        $usersNow = $this->users->countCreatedBetween($thisMonth);
        $usersPrev = $this->users->countCreatedBetween($lastMonth, $thisMonth);
        $enrollNow = $this->enrollments->countCreatedBetween($thisMonth);
        $enrollPrev = $this->enrollments->countCreatedBetween($lastMonth, $thisMonth);

        return [
            'revenue' => ['value' => $revenueNow, 'change' => $this->change($revenueNow, $revenuePrev)],
            'orders' => ['value' => $ordersNow, 'change' => $this->change($ordersNow, $ordersPrev)],
            'users' => ['value' => $usersNow, 'change' => $this->change($usersNow, $usersPrev), 'total' => $this->users->countAll()],
            'enrollments' => ['value' => $enrollNow, 'change' => $this->change($enrollNow, $enrollPrev)],
        ];
    }

    /** Việc chờ admin xử lý (hiện ở dashboard và badge trên menu) */
    public function pending(): array
    {
        return [
            'courses' => $this->courses->countPending(),
            'instructors' => $this->applications->countPending(),
            'flagged' => $this->reviews->countFlaggedVisible() + $this->comments->countFlagged(),
        ];
    }

    /** Đơn đã thanh toán trong khoảng [from, to) */
    public function paidOrders(CarbonInterface $from, CarbonInterface $to): Collection
    {
        return $this->orders->paidBetween($from, $to);
    }

    /** Doanh thu và số đơn theo 12 tháng của năm: [1 => ['revenue' => .., 'orders' => ..], ...] */
    public function monthly(int $year): array
    {
        $from = Carbon::create($year, 1, 1)->startOfDay();
        $months = array_fill_keys(range(1, 12), ['revenue' => 0, 'orders' => 0]);

        foreach ($this->paidOrders($from, $from->copy()->addYear()) as $order) {
            $months[$order->paid_at->month]['revenue'] += $order->total;
            $months[$order->paid_at->month]['orders']++;
        }

        return $months;
    }

    /**
     * Doanh thu theo ngày (khoảng ngắn) hoặc theo tháng (khoảng dài) cho trang báo cáo.
     *
     * @return array<string, array{label: string, revenue: int, orders: int}>
     */
    public function series(CarbonInterface $from, CarbonInterface $to, string $groupBy = 'day'): array
    {
        $format = $groupBy === 'month' ? 'Y-m' : 'Y-m-d';
        $series = [];
        for ($d = Carbon::parse($from)->copy(); $d->lt($to); $groupBy === 'month' ? $d->addMonthNoOverflow()->startOfMonth() : $d->addDay()) {
            $series[$d->format($format)] = ['label' => $d->format($groupBy === 'month' ? 'm/Y' : 'd/m'), 'revenue' => 0, 'orders' => 0];
        }

        foreach ($this->paidOrders($from, $to) as $order) {
            $key = $order->paid_at->format($format);
            if (isset($series[$key])) {
                $series[$key]['revenue'] += $order->total;
                $series[$key]['orders']++;
            }
        }

        return $series;
    }

    /**
     * Từng khoá đã bán trong kỳ (giá khoá đã trừ phần giảm giá phân bổ theo tỉ lệ).
     */
    public function soldItems(CarbonInterface $from, CarbonInterface $to): Collection
    {
        return $this->orders->soldItemRows($from, $to)
            ->map(fn ($r) => (object) [
                'course_id' => $r->course_id,
                'course_title' => $r->course_title,
                'instructor_id' => $r->instructor_id,
                'instructor_name' => $r->instructor_name ?? 'Đã xoá',
                'root_category_id' => $r->category_parent ?? $r->category_id,
                'amount' => $r->subtotal > 0 ? (int) round($r->price * $r->total / $r->subtotal) : 0,
            ]);
    }

    /** Doanh thu theo danh mục gốc (biểu đồ tròn) */
    public function byCategory(CarbonInterface $from, CarbonInterface $to): Collection
    {
        $names = $this->categories->rootNames();

        return $this->soldItems($from, $to)
            ->groupBy(fn ($r) => $r->root_category_id ?? 0)
            ->map(fn ($rows, $id) => ['label' => $names[$id] ?? 'Chưa phân loại', 'value' => $rows->sum('amount'), 'sales' => $rows->count()])
            ->sortByDesc('value')
            ->values();
    }

    /** Khoá bán chạy trong kỳ */
    public function topCourses(CarbonInterface $from, CarbonInterface $to, int $limit = 5): Collection
    {
        return $this->soldItems($from, $to)
            ->groupBy('course_id')
            ->map(fn ($rows) => (object) [
                'course_id' => $rows->first()->course_id,
                'title' => $rows->first()->course_title,
                'instructor' => $rows->first()->instructor_name,
                'revenue' => $rows->sum('amount'),
                'sales' => $rows->count(),
            ])
            ->sortByDesc('sales')
            ->take($limit)
            ->values();
    }

    /** Doanh thu theo giảng viên (kèm phần giảng viên nhận theo tỉ lệ chia sẻ trong cài đặt) */
    public function byInstructor(CarbonInterface $from, CarbonInterface $to): Collection
    {
        $share = (int) setting('instructor_revenue_share', 70);

        return $this->soldItems($from, $to)
            ->groupBy('instructor_id')
            ->map(fn ($rows) => (object) [
                'name' => $rows->first()->instructor_name,
                'revenue' => $rows->sum('amount'),
                'sales' => $rows->count(),
                'payout' => (int) round($rows->sum('amount') * $share / 100),
            ])
            ->sortByDesc('revenue')
            ->values();
    }

    /** % thay đổi; null khi kỳ trước bằng 0 (không so sánh được) */
    public function change(int|float $now, int|float $prev): ?float
    {
        return $prev > 0 ? round(($now - $prev) / $prev * 100, 1) : null;
    }
}
