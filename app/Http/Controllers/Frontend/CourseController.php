<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseFilterRequest;
use App\Models\Course;
use App\Services\CourseCatalogService;
use App\Services\Frontend\CourseDetailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function __construct(
        private readonly CourseCatalogService $catalog,
        private readonly CourseDetailService $details,
    ) {}

    /** Danh sách khoá học: tìm kiếm, lọc, sắp xếp, phân trang */
    public function index(CourseFilterRequest $request): View
    {
        return view('frontend.courses.index', $this->catalog->listingPage($request->filters()));
    }

    /** Chi tiết khoá học (route model binding theo slug) */
    public function show(Request $request, Course $course): View
    {
        // Khoá chưa xuất bản chỉ chủ khoá và admin xem trước được (CoursePolicy@view)
        Gate::authorize('view', $course);

        return view('frontend.courses.show', $this->details->pageData($course, $request->user()));
    }
}
