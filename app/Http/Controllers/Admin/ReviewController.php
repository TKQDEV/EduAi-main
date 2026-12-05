<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewIndexRequest;
use App\Models\Review;
use App\Services\Admin\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Kiểm duyệt đánh giá: ẩn / hiện / xoá đánh giá vi phạm */
class ReviewController extends Controller
{
    public function __construct(private readonly ReviewService $reviews) {}

    public function index(ReviewIndexRequest $request): View
    {
        return view('admin.reviews', $this->reviews->index($request->filters()));
    }

    public function toggle(Review $review): RedirectResponse
    {
        $review = $this->reviews->toggle($review);

        return back()->with('success', $review->is_hidden ? 'Đã ẩn đánh giá. Điểm trung bình của khoá học được tính lại.' : 'Đã hiện lại đánh giá.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $this->reviews->delete($review);

        return back()->with('success', 'Đã xoá đánh giá.');
    }
}
