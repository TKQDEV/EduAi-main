<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Instructor\QuestionIndexRequest;
use App\Http\Requests\Instructor\QuestionReplyRequest;
use App\Models\Comment;
use App\Services\Instructor\DiscussionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Hỏi đáp: giảng viên xem và trả lời câu hỏi của học viên ngay trong khu vực quản lý */
class QuestionController extends Controller
{
    public function __construct(private readonly DiscussionService $discussions) {}

    public function index(QuestionIndexRequest $request): View
    {
        return view('instructor.questions', $this->discussions->index($request->user()->id, $request->filters()));
    }

    public function reply(QuestionReplyRequest $request, Comment $comment): RedirectResponse
    {
        $this->discussions->reply($comment, $request->user(), $request->validated('content'));

        return back()->with('success', 'Đã gửi câu trả lời cho '.$comment->user?->name.'.');
    }
}
