<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SiteSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            ['Ưu đãi cuối năm – giảm đến 70%', 'Hàng trăm khoá học chất lượng chỉ từ 249.000đ. Nhập mã FLASH30 giảm thêm 30%.', 'https://picsum.photos/seed/eduverse-banner-1/1600/600', '/courses', 'Khám phá ngay'],
            ['Học lập trình cùng chuyên gia', 'Lộ trình từ con số 0 đến đi làm với Laravel, React, Flutter.', 'https://picsum.photos/seed/eduverse-banner-2/1600/600', '/categories/lap-trinh-web', 'Xem lộ trình'],
            ['Trở thành giảng viên EduVerse', 'Chia sẻ kiến thức và tạo thu nhập thụ động cùng hơn 20.000 học viên.', 'https://picsum.photos/seed/eduverse-banner-3/1600/600', '/become-instructor', 'Đăng ký ngay'],
        ];

        foreach ($banners as $i => [$title, $subtitle, $image, $link, $button]) {
            Banner::create([
                'title' => $title, 'subtitle' => $subtitle, 'image' => $image,
                'link' => $link, 'button_text' => $button, 'sort_order' => $i + 1, 'is_active' => true,
            ]);
        }

        $settings = [
            'site_name' => 'EduVerse',
            'site_tagline' => 'Nền tảng học trực tuyến',
            'site_description' => 'Học lập trình, thiết kế, marketing, ngoại ngữ cùng giảng viên hàng đầu. Học mọi lúc, mọi nơi.',
            'contact_email' => 'support@eduverse.test',
            'contact_phone' => '1900 1234',
            'contact_address' => 'Thành Phố Vinh, Nghệ An, Việt Nam',
            'facebook_url' => 'https://facebook.com/quanthaikhac',
            'youtube_url' => 'https://youtube.com',
            'instructor_revenue_share' => '70', // % doanh thu giảng viên nhận
        ];

        foreach ($settings as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value]);
        }
    }
}
