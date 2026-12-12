<?php

namespace App\Services\Frontend;

use App\Models\User;
use App\Repositories\Contracts\BannerRepositoryInterface;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\CourseRepositoryInterface;
use App\Repositories\Contracts\ReviewRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\AiService;
use App\Services\CourseCatalogService;
use Illuminate\Support\Collection;

/**
 * Dữ liệu trang chủ: tab khoá học, thống kê, giảng viên tiêu biểu, cảm nhận học viên, banner (cache 10 phút)
 * và gợi ý cá nhân hoá cho người đã đăng nhập.
 */
class HomeService
{
    /** Cột khoá học cần cho thẻ khoá học ở trang chủ */
    private const COURSE_COLUMNS = [
        'id',
        'instructor_id',
        'category_id',
        'title',
        'slug',
        'thumbnail',
        'short_description',
        'what_you_learn',
        'level',
        'price',
        'sale_price',
        'sale_ends_at',
        'total_duration',
        'lessons_count',
        'students_count',
        'reviews_count',
        'rating_avg',
        'published_at'
    ];

    public function __construct(
        private readonly CourseCatalogService $catalog,
        private readonly AiService $ai,
        private readonly CourseRepositoryInterface $courses,
        private readonly CategoryRepositoryInterface $categories,
        private readonly UserRepositoryInterface $users,
        private readonly ReviewRepositoryInterface $reviews,
        private readonly BannerRepositoryInterface $banners,
    ) {}

    /**
     * Toàn bộ biến truyền cho view frontend.home.
     *
     * @return array<string, mixed>
     */
    public function pageData(?User $user): array
    {
        $categories = $this->catalog->categoryTree();

        // Dữ liệu trang chủ ít thay đổi -> cache 10 phút để trang tải nhanh
        $data = cache()->remember('home_page', now()->addMinutes(10), fn() => $this->buildCachedData($categories));

        return $data + ['categories' => $categories, 'recommended' => $this->recommendationsFor($user)];
    }

    /**
     * @return array<string, mixed>
     */
    private function buildCachedData(Collection $categories): array
    {
        // Tab "Nổi bật" + mỗi danh mục gốc 4 khoá (ưu tiên nổi bật, rồi bán chạy)
        $tabs = collect(['featured' => [
            'label_key' => 'home.tabs.featured',
            'courses' => $this->courses->featuredPublished(self::COURSE_COLUMNS, 8),
        ]]);

        foreach ($categories->take(6) as $category) {
            $courses = $this->courses->topPublishedInCategories($this->categories->descendantIds($category), self::COURSE_COLUMNS, 4);

            if ($courses->isNotEmpty()) {
                $tabs[$category->slug] = ['label' => $category->name, 'courses' => $courses];
            }
        }

        return [
            'tabs' => $tabs,
            'stats' => [
                'students' => $this->users->countByRole(User::ROLE_STUDENT),
                'courses' => $this->courses->countPublished(),
                'instructors' => $this->users->countByRole(User::ROLE_INSTRUCTOR),
            ],
            'instructors' => $this->users->topInstructors(4),
            'testimonials' => $this->reviews->latestTestimonials(6),
            'banners' => $this->banners->active(),
        ];
    }

    /**
     * Gợi ý cá nhân hoá (không nằm trong cache chung của trang chủ). Lỗi AI không được làm hỏng trang chủ.
     */
    private function recommendationsFor(?User $user): Collection
    {
        if (! $user) {
            return collect();
        }

        try {
            return $this->ai->recommendationsFor($user);
        } catch (\Throwable $e) {
            report($e);

            return collect();
        }
    }
}
