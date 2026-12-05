<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /** Danh mục con (đa cấp) theo slug danh mục cha */
    public const CHILDREN = [
        'lap-trinh-web' => ['Frontend', 'Backend', 'Fullstack'],
        'mobile' => ['Flutter', 'React Native', 'Android'],
        'data-science' => ['Phân tích dữ liệu', 'Machine Learning'],
        'thiet-ke' => ['UI/UX', 'Đồ hoạ'],
        'marketing' => ['Quảng cáo trực tuyến', 'Content & SEO'],
        'ngoai-ngu' => ['Tiếng Anh', 'Tiếng Nhật'],
        'kinh-doanh' => ['Khởi nghiệp', 'Tài chính', 'Bán hàng'],
        'phat-trien-ban-than' => ['Kỹ năng mềm', 'Năng suất'],
    ];

    public function run(): void
    {
        foreach (config('eduverse.categories') as $i => $root) {
            $parent = Category::create([
                'name' => $root['name'],
                'slug' => $root['slug'],
                'icon' => $root['icon'],
                'description' => 'Các khoá học '.mb_strtolower($root['name']).' chất lượng từ giảng viên giàu kinh nghiệm.',
                'sort_order' => $i + 1,
            ]);

            foreach (self::CHILDREN[$root['slug']] ?? [] as $j => $childName) {
                Category::create([
                    'parent_id' => $parent->id,
                    'name' => $childName,
                    'slug' => Str::slug($childName),
                    'icon' => $root['icon'],
                    'sort_order' => $j + 1,
                ]);
            }
        }
    }
}
