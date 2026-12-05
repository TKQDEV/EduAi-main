<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Instructor\StudentIndexRequest;
use App\Services\Instructor\StudentService;
use Illuminate\View\View;

/** Học viên trong các khoá của giảng viên, kèm tiến độ học */
class StudentController extends Controller
{
    public function __construct(private readonly StudentService $students) {}

    public function index(StudentIndexRequest $request): View
    {
        return view('instructor.students', $this->students->index($request->user()->id, $request->filters()));
    }
}
