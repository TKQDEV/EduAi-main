<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Chương của khoá học
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['course_id', 'sort_order']);
        });

        // Bài học: video / tài liệu / quiz
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->enum('type', ['video', 'document', 'quiz'])->default('video');
            $table->enum('video_source', ['upload', 'youtube', 'vimeo'])->nullable();
            $table->string('video_url')->nullable();  // ID/URL YouTube hoặc đường dẫn file upload
            $table->unsignedInteger('duration')->default(0); // giây
            $table->longText('content')->nullable();   // nội dung bài đọc / mô tả
            $table->string('attachment')->nullable();  // tài liệu đính kèm
            $table->boolean('is_preview')->default(false); // cho xem thử khi chưa mua
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['section_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('sections');
    }
};
