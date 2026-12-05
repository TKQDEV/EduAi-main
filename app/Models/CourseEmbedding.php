<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Vector embedding (tiêu đề + mô tả) của một khoá học, dùng cho tìm kiếm ngữ nghĩa và gợi ý.
 */
class CourseEmbedding extends Model
{
    public const CREATED_AT = null;

    protected $primaryKey = 'course_id';

    public $incrementing = false;

    protected $fillable = ['course_id', 'vector', 'content_hash'];

    protected function casts(): array
    {
        return [
            'vector' => 'array',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
