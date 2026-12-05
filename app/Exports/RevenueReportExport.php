<?php

namespace App\Exports;

use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\AdminStatsService;
use Carbon\CarbonInterface;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * Báo cáo doanh thu nhiều sheet: Tổng quan, Theo thời gian, Theo khoá học, Theo giảng viên, Đơn hàng.
 */
class RevenueReportExport implements Export, WithMultipleSheets
{
    public function __construct(
        private CarbonInterface $from,
        private CarbonInterface $to,
        private string $groupBy,
    ) {}

    public function sheets(): array
    {
        $stats = app(AdminStatsService::class);
        $series = $stats->series($this->from, $this->to, $this->groupBy);
        $total = array_sum(array_column($series, 'revenue'));
        $orders = array_sum(array_column($series, 'orders'));
        $courses = $stats->soldItems($this->from, $this->to)->groupBy('course_id')->map(fn ($rows) => [
            $rows->first()->course_title, $rows->first()->instructor_name, $rows->count(), $rows->sum('amount'),
        ])->sortByDesc(fn ($r) => $r[3])->values()->all();
        $period = $this->from->format('d/m/Y').' – '.$this->to->copy()->subSecond()->format('d/m/Y');

        return [
            new SimpleSheet('Tổng quan', ['Chỉ số', 'Giá trị'], [
                ['Kỳ báo cáo', $period],
                ['Tổng doanh thu (VNĐ)', $total],
                ['Số đơn đã thanh toán', $orders],
                ['Giá trị trung bình / đơn (VNĐ)', $orders ? intdiv($total, $orders) : 0],
                ['Tỉ lệ chia sẻ cho giảng viên', setting('instructor_revenue_share', 70).'%'],
                ['Ngày xuất báo cáo', now()->format('d/m/Y H:i')],
            ], ['B' => '#,##0']),
            new SimpleSheet($this->groupBy === 'month' ? 'Theo tháng' : 'Theo ngày', ['Thời gian', 'Số đơn', 'Doanh thu (VNĐ)'],
                array_map(fn ($r) => [$r['label'], $r['orders'], $r['revenue']], array_values($series)), ['C' => '#,##0'], total: [2, 3]),
            new SimpleSheet('Theo khoá học', ['Khoá học', 'Giảng viên', 'Lượt bán', 'Doanh thu (VNĐ)'], $courses, ['D' => '#,##0'], total: [3, 4]),
            new SimpleSheet('Theo giảng viên', ['Giảng viên', 'Lượt bán', 'Doanh thu (VNĐ)', 'Giảng viên nhận (VNĐ)'],
                $stats->byInstructor($this->from, $this->to)->map(fn ($r) => [$r->name, $r->sales, $r->revenue, $r->payout])->all(),
                ['C' => '#,##0', 'D' => '#,##0'], total: [2, 3, 4]),
            new OrdersExport(app(OrderRepositoryInterface::class)->paidQueryBetween($this->from, $this->to)),
        ];
    }
}
