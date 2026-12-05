<?php

namespace App\Services\Student;

use App\Models\Lesson;
use App\Models\Note;
use App\Models\User;
use App\Repositories\Contracts\NoteRepositoryInterface;

/**
 * Ghi chú cá nhân gắn mốc thời gian video.
 */
class NoteService
{
    public function __construct(private readonly NoteRepositoryInterface $notes) {}

    /** Mốc thời gian chỉ có nghĩa với bài video, bài khác luôn là 0 */
    public function create(User $user, Lesson $lesson, string $content, int $timestamp): Note
    {
        /** @var Note */
        return $this->notes->create([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
            'timestamp' => $lesson->type === 'video' ? $timestamp : 0,
            'content' => $content,
        ]);
    }

    public function update(Note $note, string $content): Note
    {
        /** @var Note */
        return $this->notes->update($note, ['content' => $content]);
    }

    public function delete(Note $note): void
    {
        $this->notes->delete($note);
    }

    /**
     * Dữ liệu ghi chú trả về cho trang học (AJAX).
     *
     * @return array{id: int, timestamp: int, content: string, created_at: string, update_url: string}
     */
    public function present(Note $note): array
    {
        return [
            'id' => $note->id,
            'timestamp' => $note->timestamp,
            'content' => $note->content,
            'created_at' => $note->created_at->diffForHumans(),
            'update_url' => route('notes.update', $note),
        ];
    }
}
