<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Services\EnrollmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Đăng ký học ngay khoá học miễn phí (không qua giỏ hàng / thanh toán).
 */
class EnrollController extends Controller
{
    public function __construct(private readonly EnrollmentService $enrollments) {}

    public function __invoke(Request $request, Course $course): RedirectResponse
    {
        if ($reason = $this->enrollments->enrollFree($request->user(), $course)) {
            return redirect()->route('courses.show', $course)->with('warning', $reason);
        }

        return redirect()->route('courses.show', $course)
            ->with('success', 'Đăng ký thành công! Bạn có thể bắt đầu học ngay.');
    }
}
