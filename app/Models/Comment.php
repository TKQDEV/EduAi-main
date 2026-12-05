<?php

namespace App\Models;

use App\Jobs\ModerateContent;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Hỏi đáp theo bài học. parent_id = null là câu hỏi, khác null là câu trả lời (lồng 1 cấp).
 */
class Comment extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'lesson_id', 'parent_id', 'content'];

    protected function casts(): array
    {
        return [
            'is_flagged' => 'boolean',
            'moderated_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Câu hỏi / trả lời mới -> AI kiểm duyệt (qua queue)
        static::created(function (Comment $comment) {
            if (ai_hooks_enabled()) {
                ModerateContent::dispatch($comment)->afterCommit();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->oldest();
    }

    public function scopeQuestions(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }
}
