<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('thumbnail')->nullable();
            $table->string('intro_video')->nullable();
            $table->string('short_description', 500)->nullable();
            $table->longText('description')->nullable();
            $table->json('what_you_learn')->nullable();
            $table->json('requirements')->nullable();
            $table->enum('level', ['beginner', 'intermediate', 'advanced', 'all'])->default('all')->index();
            $table->string('language', 50)->default('Tiếng Việt');

            // Giá lưu số nguyên VND
            $table->unsignedInteger('price')->default(0)->index();
            $table->unsignedInteger('sale_price')->nullable();
            $table->timestamp('sale_ends_at')->nullable(); // đếm ngược khuyến mãi

            // Quy trình duyệt: draft -> pending -> published | rejected
            $table->enum('status', ['draft', 'pending', 'published', 'rejected'])->default('draft')->index();
            $table->text('reject_reason')->nullable();
            $table->boolean('is_featured')->default(false)->index();

            // Số liệu tổng hợp (phi chuẩn hoá) để trang danh sách không phải đếm lại mỗi lần tải
            $table->unsignedInteger('total_duration')->default(0); // giây
            $table->unsignedInteger('lessons_count')->default(0);
            $table->unsignedInteger('students_count')->default(0)->index();
            $table->unsignedInteger('reviews_count')->default(0);
            $table->decimal('rating_avg', 2, 1)->default(0)->index();

            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
