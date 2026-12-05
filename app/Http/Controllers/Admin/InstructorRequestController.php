<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InstructorRequestIndexRequest;
use App\Http\Requests\Admin\RejectInstructorRequest;
use App\Models\InstructorRequest;
use App\Services\Admin\InstructorApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Duyệt đơn đăng ký giảng viên */
class InstructorRequestController extends Controller
{
    public function __construct(private readonly InstructorApplicationService $applications) {}

    public function index(InstructorRequestIndexRequest $request): View
    {
        return view('admin.instructor-requests', $this->applications->index($request->filters()));
    }

    public function approve(InstructorRequest $application): RedirectResponse
    {
        $this->applications->approve($application);

        return back()->with('success', $application->user?->name.' đã trở thành giảng viên.');
    }

    public function reject(RejectInstructorRequest $request, InstructorRequest $application): RedirectResponse
    {
        $this->applications->reject($application, $request->validated('note'));

        return back()->with('success', 'Đã từ chối đơn của '.$application->user?->name.'.');
    }
}
