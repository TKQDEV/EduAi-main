<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Support\CatalogCache;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Tắt model event khi seed cho nhanh; số liệu tổng hợp được tính lại ở cuối.
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            LanguageSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            CourseSeeder::class,
            CouponSeeder::class,
            OrderSeeder::class,        // đơn hàng + ghi danh + tiến độ + quiz + chứng chỉ
            ReviewSeeder::class,
            InteractionSeeder::class,  // hỏi đáp, ghi chú, yêu thích, giỏ hàng, đơn xin làm giảng viên
            SiteSeeder::class,         // banner + cài đặt website
        ]);

        // Tính lại số bài, thời lượng, số học viên, điểm đánh giá cho mọi khoá học
        Course::withTrashed()->each(function (Course $course) {
            $course->refreshContentStats();
            $course->refreshStudentsCount();
            $course->refreshRatingStats();
        });

        CatalogCache::flush();
        cache()->forget('settings.all');

        $this->command->newLine();
        $this->command->info('Tài khoản demo (mật khẩu: password)');
        $this->command->table(['Vai trò', 'Email'], [
            ['Quản trị viên', 'admin@eduverse.test'],
            ['Giảng viên', 'instructor@eduverse.test'],
            ['Học viên', 'student@eduverse.test'],
        ]);
    }
}
