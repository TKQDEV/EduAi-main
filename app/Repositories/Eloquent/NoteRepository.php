<?php

namespace App\Repositories\Eloquent;

use App\Models\Lesson;
use App\Models\Note;
use App\Models\User;
use App\Repositories\Contracts\NoteRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class NoteRepository extends BaseRepository implements NoteRepositoryInterface
{
    protected function model(): string
    {
        return Note::class;
    }

    public function forUserAndLesson(User $user, Lesson $lesson): Collection
    {
        return Note::where('user_id', $user->id)->where('lesson_id', $lesson->id)
            ->orderBy('timestamp')
            ->get(['id', 'timestamp', 'content', 'created_at']);
    }
}
