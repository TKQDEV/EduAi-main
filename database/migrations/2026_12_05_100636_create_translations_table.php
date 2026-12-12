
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
        Schema::create('translations', function (Blueprint $table) {
            $table->id();

            // Ngôn ngữ sở hữu bản dịch
            $table->foreignId('language_id')
                ->constrained('languages')
                ->cascadeOnDelete();

            // Nhóm bản dịch: auth, messages, validation...
            $table->string('group', 100);

            // Khóa định danh nội dung cần dịch
            $table->string('key', 255);

            // Nội dung bản dịch
            $table->longText('value');

            $table->timestamps();

            // Mỗi ngôn ngữ chỉ có một bản dịch cho mỗi group + key
            $table->unique(
                ['language_id', 'group', 'key'],
                'translations_language_group_key_unique'
            );

            // Hỗ trợ tìm bản dịch theo nhóm và khóa
            $table->index(
                ['group', 'key'],
                'translations_group_key_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('translations');
    }
};
