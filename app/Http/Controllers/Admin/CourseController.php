<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseIndexRequest;
use App\Http\Requests\Admin\RejectCourseRequest;
use App\Models\Course;
use App\Services\Admin\CourseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Quản lý & duyệt khoá học */
class CourseController extends Controller
{
    public function __construct(private readonly CourseService $courses) {}

    public function index(CourseIndexRequest $request): View
    {
        return view('admin.courses.index', $this->courses->index($request->filters()));
    }

    /** Xem chi tiết để duyệt: thông tin, giáo trình, checklist + nút duyệt / từ chối */
    public function show(Course $course): View
    {
        return view('admin.courses.show', $this->courses->detail($course));
    }

    public function approve(Course $course): RedirectResponse
    {
        $this->courses->approve($course);

        return redirect()->route('admin.courses.index', ['status' => 'pending'])
            ->with('success', 'Đã duyệt và xuất bản khoá học “'.$course->title.'”.');
    }

    public function reject(RejectCourseRequest $request, Course $course): RedirectResponse
    {
        $this->courses->reject($course, $request->validated('reason'));

        return redirect()->route('admin.courses.show', $course)->with('success', 'Đã gửi phản hồi cho giảng viên.');
    }

    public function toggleFeatured(Course $course): RedirectResponse
    {
        $course = $this->courses->toggleFeatured($course);

        return back()->with('success', $course->is_featured ? 'Đã đưa khoá học lên mục nổi bật.' : 'Đã bỏ khỏi mục nổi bật.');
    }
}
