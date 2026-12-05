<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Nhật ký mỗi lần gọi AI: dùng cho thống kê ở trang quản trị.
 */
class AiUsageLog extends Model
{
    public const UPDATED_AT = null;

    /** Tên hiển thị của từng tính năng */
    public const FEATURES = [
        'tutor' => 'Trợ lý học tập',
        'quiz' => 'Sinh câu hỏi quiz',
        'course_writer' => 'Viết mô tả khoá học',
        'summary' => 'Tóm tắt bài học',
        'embedding' => 'Embedding / tìm kiếm',
        'moderation' => 'Kiểm duyệt nội dung',
        'advisor' => 'Chatbot tư vấn',
    ];

    protected $fillable = ['user_id', 'feature', 'tokens', 'success'];

    protected function casts(): array
    {
        return [
            'tokens' => 'integer',
            'success' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
