<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\NoteRequest;
use App\Models\Lesson;
use App\Models\Note;
use App\Services\Student\NoteService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

/**
 * Ghi chú cá nhân gắn mốc thời gian video (AJAX, không tải lại trang để video không bị dừng).
 */
class NoteController extends Controller
{
    public function __construct(private readonly NoteService $notes) {}

    public function store(NoteRequest $request, Lesson $lesson): JsonResponse
    {
        $note = $this->notes->create($request->user(), $lesson, $request->noteContent(), $request->timestamp());

        return response()->json(['note' => $this->notes->present($note), 'message' => 'Đã lưu ghi chú.'], 201);
    }

    public function update(NoteRequest $request, Note $note): JsonResponse
    {
        $note = $this->notes->update($note, $request->noteContent());

        return response()->json(['note' => $this->notes->present($note), 'message' => 'Đã cập nhật ghi chú.']);
    }

    public function destroy(Note $note): JsonResponse
    {
        Gate::authorize('delete', $note);

        $this->notes->delete($note);

        return response()->json(['message' => 'Đã xoá ghi chú.']);
    }
}
