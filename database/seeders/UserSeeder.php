<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /** 5 giảng viên; thứ tự này được dùng trong data/courses.php (chỉ số 0-4) */
    public const INSTRUCTORS = [
        ['Nguyễn Minh Tuấn', 'instructor@eduverse.test', 'Senior Full-stack Developer', 12, 'Hơn 10 năm phát triển web và mobile cho các công ty công nghệ. Từng là trưởng nhóm kỹ thuật tại một startup thương mại điện tử với hàng triệu người dùng.'],
        ['Trần Thu Hà', 'ha.tran@eduverse.test', 'Product Designer & Brand Strategist', 47, 'Nhà thiết kế sản phẩm với 8 năm kinh nghiệm, đã xây dựng nhận diện thương hiệu cho hơn 50 doanh nghiệp trong và ngoài nước.'],
        ['Lê Hoàng Nam', 'nam.le@eduverse.test', 'Data Scientist', 33, 'Thạc sĩ Khoa học dữ liệu, hiện làm Data Scientist tại một ngân hàng lớn. Đam mê giúp người mới tiếp cận dữ liệu một cách dễ hiểu.'],
        ['Phạm Ngọc Lan', 'lan.pham@eduverse.test', 'Giảng viên Ngoại ngữ - IELTS 8.5', 45, 'IELTS 8.5, 9 năm giảng dạy tiếng Anh và tiếng Nhật. Đã giúp hơn 5.000 học viên đạt mục tiêu điểm số.'],
        ['Đỗ Quang Huy', 'huy.do@eduverse.test', 'Chuyên gia Marketing & Kinh doanh', 15, 'Founder của một agency marketing, 10 năm kinh nghiệm quảng cáo số và tư vấn khởi nghiệp cho doanh nghiệp nhỏ.'],
    ];

    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Quản trị viên',
            'email' => 'admin@eduverse.test',
            'avatar' => 'https://i.pravatar.cc/300?img=68',
            'created_at' => now()->subYear(),
        ]);

        foreach (self::INSTRUCTORS as [$name, $email, $headline, $img, $bio]) {
            User::factory()->instructor()->create([
                'name' => $name,
                'email' => $email,
                'headline' => $headline,
                'bio' => $bio,
                'avatar' => "https://i.pravatar.cc/300?img={$img}",
                'created_at' => now()->subMonths(13),
            ]);
        }

        // Học viên demo
        User::factory()->create([
            'name' => 'Hoàng Văn Học',
            'email' => 'student@eduverse.test',
            'avatar' => 'https://i.pravatar.cc/300?img=11',
            'created_at' => now()->subMonths(11),
        ]);

        // 29 học viên khác, ngày đăng ký rải trong 12 tháng (để biểu đồ "người dùng mới" có dữ liệu)
        User::factory(29)->sequence(fn ($seq) => [
            'created_at' => now()->subDays($seq->index < 8 ? fake()->numberBetween(330, 365) : fake()->numberBetween(1, 330)),
            'avatar' => $seq->index % 3 === 0 ? null : 'https://i.pravatar.cc/300?img='.(($seq->index % 50) + 1),
        ])->create();

        // 1 tài khoản bị khoá để demo chức năng khoá/mở khoá
        User::factory()->locked()->create(['name' => 'Tài khoản Vi Phạm', 'email' => 'locked@eduverse.test']);
    }
}
