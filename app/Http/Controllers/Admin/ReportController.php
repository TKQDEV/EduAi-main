<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReportRequest;
use App\Services\Admin\ReportService;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/** Báo cáo doanh thu theo khoảng thời gian + xuất Excel */
class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reports) {}

    public function index(ReportRequest $request): View
    {
        return view('admin.reports', $this->reports->overview($request->period()));
    }

    public function export(ReportRequest $request): BinaryFileResponse
    {
        return $this->reports->export($request->period());
    }
}
