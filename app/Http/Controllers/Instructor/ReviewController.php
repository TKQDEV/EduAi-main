<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Instructor\ReviewIndexRequest;
use App\Services\Instructor\ReviewService;
use Illuminate\View\View;

/** Đánh giá học viên dành cho các khoá của giảng viên */
class ReviewController extends Controller
{
    public function __construct(private readonly ReviewService $reviews) {}

    public function index(ReviewIndexRequest $request): View
    {
        return view('instructor.reviews', $this->reviews->index($request->user()->id, $request->filters()));
    }
}
