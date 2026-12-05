<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\CommentRequest;
use App\Models\Comment;
use App\Models\Lesson;
use App\Services\Student\CommentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

/**
 * Hỏi đáp theo bài học. Câu trả lời chỉ lồng 1 cấp (trả lời một câu trả lời -> gắn vào câu hỏi gốc).
 */
class CommentController extends Controller
{
    public function __construct(private readonly CommentService $comments) {}

    public function store(CommentRequest $request, Lesson $lesson): RedirectResponse
    {
        $comment = $this->comments->post($request->user(), $lesson, $request->commentContent(), $request->parentId());

        // Câu trả lời -> cuộn tới câu hỏi gốc; câu hỏi mới -> cuộn tới chính nó
        return redirect()->to(route('learn.show', [$lesson->section->course, $lesson]).'?tab=qa#comment-'.($comment->parent_id ?? $comment->id))
            ->with('success', $comment->parent_id ? 'Đã gửi câu trả lời.' : 'Đã gửi câu hỏi. Giảng viên sẽ sớm phản hồi!');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        Gate::authorize('delete', $comment);

        $lesson = $this->comments->delete($comment);

        return redirect()->to(route('learn.show', [$lesson->section->course, $lesson]).'?tab=qa#qa')
            ->with('success', 'Đã xoá.');
    }
}
