<?php

namespace App\Models;

use App\Support\Html;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Lesson extends Model
{
    use HasFactory;

    public const TYPES = [
        'video' => 'Video',
        'document' => 'Tài liệu',
        'quiz' => 'Trắc nghiệm',
    ];

    protected $fillable = [
        'title', 'type', 'video_source', 'video_url', 'duration', 'content', 'transcript', 'attachment', 'is_preview', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_preview' => 'boolean',
            'duration' => 'integer',
            'ai_summary' => 'array',
        ];
    }

    protected static function booted(): void
    {
        // Giữ số bài và tổng thời lượng của khoá học luôn đúng
        $refresh = fn (Lesson $lesson) => $lesson->section?->course?->refreshContentStats();
        static::saved($refresh);
        static::deleted($refresh);

        // Nội dung bài thay đổi -> tóm tắt AI cũ không còn đúng, xoá để tạo lại khi cần
        static::saving(function (Lesson $lesson) {
            if ($lesson->exists && $lesson->isDirty(['content', 'transcript']) && ! $lesson->isDirty('ai_summary')) {
                $lesson->ai_summary = null;
            }
        });
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function quiz(): HasOne
    {
        return $this->hasOne(Quiz::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    /** Khoá học chứa bài này (qua chương) */
    protected function course(): Attribute
    {
        return Attribute::get(fn () => $this->section?->course);
    }

    protected function icon(): Attribute
    {
        return Attribute::get(fn () => match ($this->type) {
            'quiz' => 'check-circle',
            'document' => 'document-text',
            default => 'play-circle',
        });
    }

    /** URL nhúng video: YouTube -> embed, Vimeo -> player, upload -> file trong storage */
    protected function embedUrl(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->video_url) {
                return null;
            }

            return match ($this->video_source) {
                'youtube' => 'https://www.youtube.com/embed/'.self::youtubeId($this->video_url),
                'vimeo' => 'https://player.vimeo.com/video/'.basename(parse_url($this->video_url, PHP_URL_PATH) ?: $this->video_url),
                default => str_starts_with($this->video_url, 'http') ? $this->video_url : Storage::url($this->video_url),
            };
        });
    }

    /** Nội dung bài đọc đã làm sạch HTML (chống XSS) */
    protected function contentHtml(): Attribute
    {
        return Attribute::get(fn () => Html::clean($this->content));
    }

    protected function attachmentUrl(): Attribute
    {
        return Attribute::get(fn () => $this->attachment ? Storage::url($this->attachment) : null);
    }

    /** Lấy ID video từ link YouTube (watch?v=, youtu.be/, embed/) hoặc ID thuần */
    public static function youtubeId(string $value): string
    {
        if (preg_match('~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', $value, $m)) {
            return $m[1];
        }

        return $value;
    }
}
