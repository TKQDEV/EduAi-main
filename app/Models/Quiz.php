<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = ['pass_score', 'time_limit'];

    protected function casts(): array
    {
        return [
            'pass_score' => 'integer',
            'time_limit' => 'integer',
        ];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('sort_order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /** Học viên đã từng làm đạt quiz này chưa */
    public function isPassedBy(User|int $user): bool
    {
        $userId = $user instanceof User ? $user->id : $user;

        return $this->attempts()->where('user_id', $userId)->where('passed', true)->exists();
    }
}
