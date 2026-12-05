<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Instructor\CourseBasicRequest;
use App\Http\Requests\Instructor\CourseDestroyRequest;
use App\Http\Requests\Instructor\CourseIndexRequest;
use App\Http\Requests\Instructor\CourseOwnerRequest;
use App\Http\Requests\Instructor\CourseStepRequest;
use App\Models\Course;
use App\Services\CourseManagementService;
use App\Services\Instructor\CourseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Khoá học của giảng viên: danh sách + wizard 4 bước
 * (1. Thông tin cơ bản → 2. Nội dung chi tiết → 3. Giáo trình → 4. Giá & xuất bản).
 */
class CourseController extends Controller
{
    public function __construct(
        private readonly CourseService $courses,
        private readonly CourseManagementService $manager,
    ) {}

    public function index(CourseIndexRequest $request): View
    {
        return view('instructor.courses.index', $this->courses->index($request->user()->id, $request->filters()));
    }

    public function create(): View
    {
        Gate::authorize('create', Course::class);

        return view('instructor.courses.wizard', $this->courses->wizard($this->courses->blank(), 1));
    }

    public function store(CourseBasicRequest $request): RedirectResponse
    {
        $course = $this->courses->create($request->user()->id, $request->safe()->except('thumbnail'), $request->file('thumbnail'));

        return redirect()->route('instructor.courses.edit', [$course, 2])
            ->with('success', 'Đã tạo bản nháp khoá học. Tiếp tục bổ sung nội dung chi tiết nhé!');
    }

    public function edit(CourseOwnerRequest $request, Course $course, int $step = 1): View
    {
        return view('instructor.courses.wizard', $this->courses->wizard($course, $step));
    }

    public function update(CourseStepRequest $request, Course $course, int $step): RedirectResponse
    {
        $this->courses->updateStep($course, $step, $request->stepData(), $request->thumbnail());

        return $request->staysOnStep()
            ? back()->with('success', 'Đã lưu thay đổi.')
            : redirect()->route('instructor.courses.edit', [$course, $step + 1])->with('success', 'Đã lưu thay đổi.');
    }

    public function destroy(CourseDestroyRequest $request, Course $course): RedirectResponse
    {
        $this->courses->delete($course);

        return redirect()->route('instructor.courses.index')->with('success', 'Đã xoá khoá học "'.$course->title.'".');
    }

    public function submit(Course $course): RedirectResponse
    {
        Gate::authorize('submitForReview', $course);

        $this->manager->submit($course);

        return redirect()->route('instructor.courses.edit', [$course, 4])
            ->with('success', 'Đã gửi khoá học cho quản trị viên duyệt. Bạn sẽ nhận thông báo khi có kết quả.');
    }

    public function withdraw(CourseOwnerRequest $request, Course $course): RedirectResponse
    {
        $this->manager->withdraw($course);

        return back()->with('success', 'Đã rút yêu cầu duyệt. Khoá học trở về trạng thái nháp.');
    }
}
