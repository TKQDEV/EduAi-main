<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\MyCourseRequest;
use App\Services\Student\MyCourseService;
use Illuminate\View\View;

/**
 * Khoá học của tôi: tab Đang học / Đã hoàn thành / Yêu thích.
 */
class MyCourseController extends Controller
{
    public function __construct(private readonly MyCourseService $myCourses) {}

    public function __invoke(MyCourseRequest $request): View
    {
        return view('student.my-courses', $this->myCourses->page($request->user(), $request->tab(), $request->search()));
    }
}
