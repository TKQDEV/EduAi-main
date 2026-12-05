<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Cột và bảng phục vụ tính năng AI: transcript + tóm tắt bài học, embedding khoá học,
 * kết quả kiểm duyệt đánh giá / hỏi đáp và nhật ký sử dụng AI.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lessons', function (Blueprint $table) {
            $table->longText('transcript')->nullable()->after('content');
            $table->json('ai_summary')->nullable()->after('transcript');
        });

        // Vector embedding của khoá học. Tách bảng riêng để truy vấn danh sách khoá học
        // không phải tải thêm ~15KB vector cho mỗi dòng.
        Schema::create('course_embeddings', function (Blueprint $table) {
            $table->foreignId('course_id')->primary()->constrained()->cascadeOnDelete();
            $table->json('vector');
            // Băm nội dung đã embed: chỉ gọi lại API khi tiêu đề / mô tả thay đổi
            $table->string('content_hash', 64);
            $table->timestamp('updated_at')->nullable();
        });

        foreach (['reviews', 'comments'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->string('sentiment', 10)->nullable()->index(); // positive / neutral / negative
                $table->boolean('is_flagged')->default(false)->index();
                $table->string('flag_reason')->nullable();
                $table->timestamp('moderated_at')->nullable();
            });
        }

        Schema::create('ai_usage_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('feature', 30)->index();
            $table->unsignedInteger('tokens')->default(0);
            $table->boolean('success')->default(true);
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_usage_logs');

        foreach (['reviews', 'comments'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn(['sentiment', 'is_flagged', 'flag_reason', 'moderated_at']);
            });
        }

        Schema::dropIfExists('course_embeddings');
        Schema::table('lessons', fn (Blueprint $table) => $table->dropColumn(['transcript', 'ai_summary']));
    }
};
