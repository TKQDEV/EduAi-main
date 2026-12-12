
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('languages', function (Blueprint $table) {
            $table->id();

            // Mã ngôn ngữ: vi, en, en-US, ja...
            $table->string('locale', 20)->unique();

            // Tên ngôn ngữ bằng tiếng Anh
            $table->string('name', 100);

            // Tên ngôn ngữ theo cách viết bản địa
            $table->string('native_name', 100);

            // Cờ quốc gia hoặc biểu tượng đại diện
            $table->string('flag', 20)->nullable();

            // Hướng hiển thị: trái sang phải hoặc phải sang trái
            $table->string('direction', 3)->default('ltr');

            // Ngôn ngữ có được phép sử dụng hay không
            $table->boolean('is_active')->default(true);

            // Ngôn ngữ mặc định của toàn hệ thống
            $table->boolean('is_default')->default(false);

            // Ngôn ngữ hệ thống, không cho phép gỡ cài đặt
            $table->boolean('is_system')->default(false);

            // Thứ tự hiển thị trong danh sách ngôn ngữ
            $table->unsignedSmallInteger('sort_order')->default(0);

            // Thời điểm ngôn ngữ được cài đặt
            $table->timestamp('installed_at')->nullable();

            $table->timestamps();

            // Tối ưu truy vấn danh sách ngôn ngữ đang hoạt động
            $table->index(['is_active', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('languages');
    }
};
