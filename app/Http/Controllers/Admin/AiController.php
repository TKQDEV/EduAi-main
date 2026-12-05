<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Review;
use App\Services\Admin\AiModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Trang "AI & kiểm duyệt": thống kê lượt dùng AI, biểu đồ cảm xúc đánh giá,
 * danh sách nội dung bị AI đánh dấu để quản trị viên duyệt.
 */
class AiController extends Controller
{
    public function __construct(private readonly AiModerationService $moderation) {}

    public function index(): View
    {
        return view('admin.ai', $this->moderation->overview());
    }

    /** Quản trị viên xác nhận nội dung không vi phạm: bỏ đánh dấu */
    public function dismissReview(Review $review): RedirectResponse
    {
        $this->moderation->dismissReview($review);

        return back()->with('success', 'Đã bỏ đánh dấu đánh giá.');
    }

    public function dismissComment(Comment $comment): RedirectResponse
    {
        $this->moderation->dismissComment($comment);

        return back()->with('success', 'Đã bỏ đánh dấu bình luận.');
    }

    public function destroyComment(Comment $comment): RedirectResponse
    {
        $this->moderation->deleteComment($comment);

        return back()->with('success', 'Đã xoá bình luận vi phạm.');
    }
}
