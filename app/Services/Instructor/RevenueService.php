<?php

namespace App\Services\Instructor;

use App\Services\InstructorStatsService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Báo cáo doanh thu theo năm: theo tháng, theo khoá học và chi tiết từng lượt bán */
class RevenueService
{
    private const PER_PAGE = 15;

    public function __construct(private readonly InstructorStatsService $stats) {}

    /**
     * Dữ liệu trang báo cáo doanh thu của một năm.
     *
     * @return array<string, mixed>
     */
    public function report(int $instructorId, int $year): array
    {
        [$from, $to] = $this->yearRange($year);

        $sales = $this->stats->sales($instructorId, $from, $to);
        $page = LengthAwarePaginator::resolveCurrentPage();
        $paginated = (new LengthAwarePaginator($sales->forPage($page, self::PER_PAGE)->values(), $sales->count(), self::PER_PAGE, $page, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
        ]))->withQueryString();

        $monthly = $this->stats->monthly($instructorId, $year);
        $previous = collect($this->stats->monthly($instructorId, $year - 1))->sum('revenue');
        $total = $sales->sum('amount');

        return [
            'year' => $year,
            'years' => range(now()->year, now()->year - 4),
            'monthly' => $monthly,
            'byCourse' => $this->stats->byCourse($instructorId, $from, $to),
            'sales' => $paginated,
            'total' => $total,
            'count' => $sales->count(),
            'change' => $previous > 0 ? round(($total - $previous) / $previous * 100, 1) : null,
            'bestMonth' => collect($monthly)->sortByDesc('revenue')->keys()->first(),
        ];
    }

    /** Xuất CSV (mở được bằng Excel nhờ BOM UTF-8) */
    public function exportCsv(int $instructorId, int $year): StreamedResponse
    {
        $sales = $this->stats->sales($instructorId, ...$this->yearRange($year));

        return response()->streamDownload(function () use ($sales) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Ngày thanh toán', 'Mã đơn', 'Học viên', 'Khoá học', 'Doanh thu (VND)']);
            foreach ($sales as $row) {
                fputcsv($out, [$row->paid_at->format('d/m/Y H:i'), $row->order_code, $row->buyer, $row->course_title, $row->amount]);
            }
            fclose($out);
        }, "doanh-thu-{$year}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array{0: Carbon, 1: Carbon} [đầu năm, đầu năm sau) */
    private function yearRange(int $year): array
    {
        return [now()->setDate($year, 1, 1)->startOfDay(), now()->setDate($year + 1, 1, 1)->startOfDay()];
    }
}
