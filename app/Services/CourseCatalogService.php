<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\CourseRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/**
 * Tìm kiếm, lọc, sắp xếp danh sách khoá học công khai.
 * Dùng chung cho trang /courses và /categories/{slug}.
 */
class CourseCatalogService
{
    public const PER_PAGE = 12;

    /** Lần tìm kiếm thông minh gần nhất bị lỗi (đã tự quay về tìm theo từ khoá) */
    public bool $smartSearchFailed = false;

    public const SORTS = [
        'newest' => 'Mới nhất',
        'popular' => 'Bán chạy',
        'rating' => 'Đánh giá cao',
        'price_asc' => 'Giá tăng dần',
        'price_desc' => 'Giá giảm dần',
    ];

    public const RATINGS = [4.5, 4.0, 3.5, 3.0];

    public function __construct(
        private readonly CourseRepositoryInterface $courses,
        private readonly CategoryRepositoryInterface $categories,
    ) {}

    /**
     * Biến truyền cho view frontend.courses.index (trang /courses hoặc trang danh mục).
     *
     * @param  array{q?: string, smart?: bool, category?: array, price?: string, level?: array, rating?: float, sort?: string}  $filters
     * @return array<string, mixed>
     */
    public function listingPage(array $filters, ?Category $category = null): array
    {
        if ($category) {
            $this->categories->loadParentAndChildren($category);
            $filters['category'] = []; // danh mục đã cố định theo URL
        }

        $courses = $this->search($filters, $category);

        return [
            'courses' => $courses,
            'filters' => $filters,
            'categoryTree' => $this->categoryTree(),
            'category' => $category,
            'smartFailed' => $this->smartSearchFailed,
        ];
    }

    /**
     * @param  array{q?: string, smart?: bool, category?: array, price?: string, level?: array, rating?: float, sort?: string}  $filters
     */
    public function search(array $filters, ?Category $scope = null): LengthAwarePaginator
    {
        $keyword = $filters['q'] ?? null;
        $sort = $filters['sort'] ?? 'popular';

        // Tìm kiếm thông minh: khoá gần nghĩa (embedding) HOẶC khớp từ khoá, xếp theo độ liên quan
        $semanticIds = ! empty($filters['smart']) && $keyword ? $this->semanticIds($keyword) : [];

        return $this->courses->paginatePublishedCatalog([
            'keyword' => $keyword,
            'semantic_ids' => $semanticIds,
            'rank_by_semantic' => $semanticIds && $sort === 'popular',
            // Trang danh mục: luôn giới hạn trong danh mục đó và các danh mục con
            'scope_category_ids' => $scope ? $this->categories->descendantIds($scope) : null,
            'category_ids' => ! empty($filters['category']) ? $this->categories->descendantIdsForSlugs($filters['category']) : null,
            'price' => $filters['price'] ?? null,
            'levels' => $filters['level'] ?? [],
            'min_rating' => ! empty($filters['rating']) ? (float) $filters['rating'] : null,
            'sort' => $sort,
        ], self::PER_PAGE);
    }

    /**
     * Id các khoá gần nghĩa với từ khoá (giảm dần theo độ tương đồng). Lỗi AI -> trả về rỗng để
     * quay về tìm theo từ khoá, trang danh sách vẫn hoạt động bình thường.
     *
     * @return array<int, int>
     */
    private function semanticIds(string $keyword): array
    {
        if (! ai_enabled()) {
            return [];
        }

        try {
            return array_keys(app(AiService::class)->semanticScores($keyword, auth()->user()));
        } catch (\Throwable) {
            $this->smartSearchFailed = true;

            return [];
        }
    }

    /**
     * Danh mục gốc kèm danh mục con và số khoá học đã xuất bản (cho sidebar bộ lọc, trang chủ).
     */
    public function categoryTree(): Collection
    {
        return cache()->remember('catalog_category_tree', now()->addMinutes(30), function () {
            $counts = $this->courses->publishedCountsByCategory();

            return $this->categories->rootsWithChildren()->map(function (Category $root) use ($counts) {
                $root->children->each(fn ($c) => $c->setAttribute('courses_total', (int) ($counts[$c->id] ?? 0)));
                $root->setAttribute('courses_total', (int) ($counts[$root->id] ?? 0) + $root->children->sum('courses_total'));

                return $root;
            });
        });
    }
}
