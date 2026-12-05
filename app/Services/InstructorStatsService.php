<?php

namespace App\Services;

use App\Models\Comment;
use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\EnrollmentRepositoryInterface;
use App\Repositories\Contracts\OrderItemRepositoryInterface;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Số liệu cho khu vực giảng viên.
 *
 * Doanh thu một khoá = giá bán của khoá trong đơn đã thanh toán, đã trừ phần mã giảm giá
 * được phân bổ theo tỉ lệ (price × total / subtotal) để tổng doanh thu khớp số tiền thực thu.
 * Nhóm theo tháng bằng PHP để chạy được trên cả MySQL lẫn SQLite (môi trường test).
 */
class InstructorStatsService
{
    public function __construct(
        private readonly OrderItemRepositoryInterface $orderItems,
        private readonly CourseRepositoryInterface $courses,
        private readonly EnrollmentRepositoryInterface $enrollments,
        private readonly CommentRepositoryInterface $comments,
    ) {}

    /**
     * Các dòng bán hàng đã thanh toán của giảng viên.
     *
     * @return Collection<int, object{course_id: int, course_title: string, amount: int, paid_at: Carbon, buyer: ?string, order_code: string}>
     */
    public function sales(int $instructorId, ?CarbonInterface $from = null, ?CarbonInterface $to = null): Collection
    {
        return $this->orderItems->paidSalesForInstructor($instructorId, $from, $to)
            ->map(fn ($row) => (object) [
                'course_id' => $row->course_id,
                'course_title' => $row->course_title,
                'amount' => $row->subtotal > 0 ? (int) round($row->price * $row->total / $row->subtotal) : 0,
                'paid_at' => Carbon::parse($row->paid_at),
                'buyer' => $row->buyer,
                'order_code' => $row->order_code,
            ]);
    }

    /** Doanh thu và số lượt bán theo 12 tháng của năm: [1 => ['revenue' => .., 'sales' => ..], ...] */
    public function monthly(int $instructorId, int $year): array
    {
        $from = now()->setDate($year, 1, 1)->startOfDay();
        $rows = $this->sales($instructorId, $from, $from->copy()->addYear());

        $months = array_fill_keys(range(1, 12), ['revenue' => 0, 'sales' => 0]);
        foreach ($rows as $row) {
            $months[$row->paid_at->month]['revenue'] += $row->amount;
            $months[$row->paid_at->month]['sales']++;
        }

        return $months;
    }

    /** Doanh thu theo khoá học trong khoảng thời gian (sắp giảm dần) */
    public function byCourse(int $instructorId, ?CarbonInterface $from = null, ?CarbonInterface $to = null): Collection
    {
        return $this->sales($instructorId, $from, $to)
            ->groupBy('course_id')
            ->map(fn (Collection $rows) => (object) [
                'course_id' => $rows->first()->course_id,
                'title' => $rows->first()->course_title,
                'revenue' => $rows->sum('amount'),
                'sales' => $rows->count(),
            ])
            ->sortByDesc('revenue')
            ->values();
    }

    /** 4 thẻ thống kê dashboard kèm % thay đổi so với tháng trước */
    public function summary(int $instructorId): array
    {
        $thisMonth = now()->startOfMonth();
        $lastMonth = $thisMonth->copy()->subMonth();

        $revenueNow = $this->sales($instructorId, $thisMonth)->sum('amount');
        $revenuePrev = $this->sales($instructorId, $lastMonth, $thisMonth)->sum('amount');

        $courseIds = $this->courses->idsByInstructor($instructorId)->all();
        $studentsNow = $this->enrollments->countForCoursesCreatedBetween($courseIds, $thisMonth);
        $studentsPrev = $this->enrollments->countForCoursesCreatedBetween($courseIds, $lastMonth, $thisMonth);

        $rated = $this->courses->ratedPublishedByInstructor($instructorId);
        $reviews = $rated->sum('reviews_count');

        return [
            'revenue' => ['value' => $revenueNow, 'change' => $this->change($revenueNow, $revenuePrev)],
            'students' => [
                'value' => $this->enrollments->distinctStudentsForCourses($courseIds),
                'new' => $studentsNow,
                'change' => $this->change($studentsNow, $studentsPrev),
            ],
            'courses' => ['value' => $this->courses->publishedCountByInstructor($instructorId), 'total' => count($courseIds)],
            'rating' => [
                'value' => $reviews ? round($rated->sum(fn ($c) => $c->rating_avg * $c->reviews_count) / $reviews, 1) : 0,
                'reviews' => $reviews,
            ],
        ];
    }

    /**
     * Câu hỏi hỏi đáp trong khoá của giảng viên mà giảng viên chưa trả lời (query builder để đếm / lọc tiếp).
     *
     * @return Builder<Comment>
     */
    public function unansweredQuestions(int $instructorId): Builder
    {
        return $this->comments->unansweredQuestionsQuery($instructorId);
    }

    /** Số câu hỏi giảng viên chưa trả lời */
    public function unansweredQuestionCount(int $instructorId): int
    {
        return $this->unansweredQuestions($instructorId)->count();
    }

    /** % thay đổi; null khi kỳ trước bằng 0 (không so sánh được) */
    private function change(int|float $now, int|float $prev): ?float
    {
        return $prev > 0 ? round(($now - $prev) / $prev * 100, 1) : null;
    }
}
