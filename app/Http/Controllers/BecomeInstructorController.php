<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstructorApplicationRequest;
use App\Services\Frontend\InstructorApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Trang "Trở thành giảng viên": giới thiệu + form gửi đơn cho admin duyệt */
class BecomeInstructorController extends Controller
{
    public function __construct(private readonly InstructorApplicationService $applications) {}

    public function show(Request $request): View|RedirectResponse
    {
        if ($this->applications->hasInstructorAccess($request->user())) {
            return redirect()->route('instructor.dashboard');
        }

        return view('frontend.become-instructor', [
            'application' => $this->applications->latestApplication($request->user()),
        ]);
    }

    /** Giảng viên / admin bị chuyển hướng ngay ở InstructorApplicationRequest */
    public function store(InstructorApplicationRequest $request): RedirectResponse
    {
        if (! $this->applications->submit($request->user(), $request->applicationData())) {
            return back()->with('info', 'Bạn đã có đơn đang chờ duyệt.');
        }

        return redirect()->route('become-instructor')->with('success', 'Đã gửi đơn đăng ký. Chúng tôi sẽ phản hồi trong 1–3 ngày làm việc.');
    }
}
