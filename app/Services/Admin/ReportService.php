<?php

namespace App\Services\Admin;

use App\Exports\RevenueReportExport;
use App\Services\AdminStatsService;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Báo cáo doanh thu theo khoảng thời gian + xuất Excel.
 */
class ReportService
{
    public const PRESETS = [
        '7d' => '7 ngày qua',
        '30d' => '30 ngày qua',
        'this_month' => 'Tháng này',
        'last_month' => 'Tháng trước',
        'this_year' => 'Năm nay',
        'custom' => 'Tuỳ chọn',
    ];

    public function __construct(private readonly AdminStatsService $stats) {}

    /**
     * @param  array{preset: string, from: ?string, to: ?string}  $input
     * @return array<string, mixed>
     */
    public function overview(array $input): array
    {
        [$from, $to, $preset, $groupBy] = $this->period($input);

        $series = $this->stats->series($from, $to, $groupBy);
        $total = array_sum(array_column($series, 'revenue'));
        $orders = array_sum(array_column($series, 'orders'));

        // So sánh với kỳ liền trước có cùng độ dài
        $length = $from->diffInSeconds($to);
        $prevTotal = (int) $this->stats->paidOrders($from->copy()->subSeconds($length), $from)->sum('total');

        return [
            'from' => $from,
            'to' => $to,
            'preset' => $preset,
            'presets' => self::PRESETS,
            'groupBy' => $groupBy,
            'series' => $series,
            'total' => $total,
            'orders' => $orders,
            'change' => $this->stats->change($total, $prevTotal),
            'byCategory' => $this->stats->byCategory($from, $to),
            'topCourses' => $this->stats->topCourses($from, $to, 10),
            'byInstructor' => $this->stats->byInstructor($from, $to),
            'share' => (int) setting('instructor_revenue_share', 70),
        ];
    }

    /** @param  array{preset: string, from: ?string, to: ?string}  $input */
    public function export(array $input): BinaryFileResponse
    {
        [$from, $to, , $groupBy] = $this->period($input);

        return Excel::download(new RevenueReportExport($from, $to, $groupBy),
            'bao-cao-doanh-thu-'.$from->format('Ymd').'-'.$to->copy()->subDay()->format('Ymd').'.xlsx');
    }

    /**
     * @param  array{preset: string, from: ?string, to: ?string}  $input
     * @return array{0: Carbon, 1: Carbon, 2: string, 3: string} [from, to (không bao gồm), preset, groupBy]
     */
    public function period(array $input): array
    {
        $preset = array_key_exists($input['preset'] ?? '', self::PRESETS) ? $input['preset'] : '30d';
        $today = now()->startOfDay();

        [$from, $to] = match ($preset) {
            '7d' => [$today->copy()->subDays(6), $today->copy()->addDay()],
            'this_month' => [$today->copy()->startOfMonth(), $today->copy()->addDay()],
            'last_month' => [$today->copy()->subMonthNoOverflow()->startOfMonth(), $today->copy()->startOfMonth()],
            'this_year' => [$today->copy()->startOfYear(), $today->copy()->addDay()],
            'custom' => [
                rescue(fn () => Carbon::parse($input['from'] ?? null)->startOfDay(), $today->copy()->subDays(29), false),
                rescue(fn () => Carbon::parse($input['to'] ?? null)->startOfDay()->addDay(), $today->copy()->addDay(), false),
            ],
            default => [$today->copy()->subDays(29), $today->copy()->addDay()],
        };

        if ($from->gte($to)) {
            [$from, $to] = [$to->copy()->subDay(), $from->copy()->addDay()];
        }
        // Giới hạn tối đa 3 năm để tránh truy vấn quá nặng
        if ($from->lt($to->copy()->subYears(3))) {
            $from = $to->copy()->subYears(3);
        }

        $groupBy = $from->diffInDays($to) > 62 ? 'month' : 'day';

        return [$from, $to, $preset, $groupBy];
    }
}
