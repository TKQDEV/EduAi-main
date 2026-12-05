<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Instructor\RevenueFilterRequest;
use App\Services\Instructor\RevenueService;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Báo cáo doanh thu theo năm: theo tháng, theo khoá học và chi tiết từng lượt bán */
class RevenueController extends Controller
{
    public function __construct(private readonly RevenueService $revenue) {}

    public function index(RevenueFilterRequest $request): View
    {
        return view('instructor.revenue', $this->revenue->report($request->user()->id, $request->year()));
    }

    /** Xuất CSV (mở được bằng Excel nhờ BOM UTF-8) */
    public function export(RevenueFilterRequest $request): StreamedResponse
    {
        return $this->revenue->exportCsv($request->user()->id, $request->year());
    }
}
