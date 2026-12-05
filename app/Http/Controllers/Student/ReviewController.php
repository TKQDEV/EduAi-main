<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\ReviewRequest;
use App\Models\Course;
use App\Services\Student\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Đánh giá khoá học: chỉ khi đã mua, mỗi người 1 đánh giá, sửa được.
 */
class ReviewController extends Controller
{
    public function __construct(private readonly ReviewService $reviews) {}

    public function store(ReviewRequest $request, Course $course): RedirectResponse
    {
        $review = $this->reviews->save($request->user(), $course, $request->validated());

        return back()->with('success', $review->wasRecentlyCreated ? 'Cảm ơn bạn đã đánh giá khoá học!' : 'Đã cập nhật đánh giá của bạn.');
    }

    public function destroy(Request $request, Course $course): RedirectResponse
    {
        $this->reviews->delete($request->user(), $course);

        return back()->with('success', 'Đã xoá đánh giá.');
    }
}
