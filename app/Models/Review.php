<?php

namespace App\Models;

use App\Jobs\ModerateContent;
use App\Support\CatalogCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'course_id', 'rating', 'comment'];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_hidden' => 'boolean',
            'is_flagged' => 'boolean',
            'moderated_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Cập nhật điểm trung bình của khoá học mỗi khi đánh giá thay đổi
        $refresh = fn (Review $r) => $r->course?->refreshRatingStats();
        static::saved($refresh);
        static::deleted($refresh);
        static::saved(fn () => CatalogCache::flush());

        // Đánh giá mới / sửa nội dung -> AI phân tích cảm xúc và kiểm duyệt (qua queue)
        static::saved(function (Review $review) {
            if (ai_hooks_enabled() && ($review->wasRecentlyCreated || $review->wasChanged(['comment', 'rating']))) {
                ModerateContent::dispatch($review)->afterCommit();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_hidden', false);
    }
}
