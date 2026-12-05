<?php

namespace App\Repositories\Contracts;

use App\Models\Lesson;
use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * Truy vấn dữ liệu Note.
 */
interface NoteRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Ghi chú của người dùng trong bài học, theo mốc thời gian video.
     *
     * @return Collection<int, Note>
     */
    public function forUserAndLesson(User $user, Lesson $lesson): Collection;

    //
}
