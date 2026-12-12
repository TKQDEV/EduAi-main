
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
        Schema::table('users', function (Blueprint $table) {
            // Ngôn ngữ giao diện ưu tiên của người dùng
            $table->string('preferred_locale', 20)
                ->nullable()
                ->after('email');

            // Hỗ trợ truy vấn người dùng theo ngôn ngữ ưu tiên
            $table->index('preferred_locale');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['preferred_locale']);
            $table->dropColumn('preferred_locale');
        });
    }
};
