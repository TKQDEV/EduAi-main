<?php

namespace App\Repositories\Contracts;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

/**
 * Truy vấn dữ liệu Category.
 */
interface CategoryRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Danh mục gốc kèm danh mục con, mỗi danh mục có số khoá học (courses_count).
     *
     * @return Collection<int, Category>
     */
    public function rootsWithChildrenAndCourseCount(): Collection;

    public function hasChildren(Category $category): bool;

    /** Có khoá học nào (kể cả đã xoá mềm) thuộc danh mục */
    public function hasCourses(Category $category): bool;

    /**
     * Danh mục gốc kèm danh mục con (cây danh mục ở trang công khai).
     *
     * @return Collection<int, Category>
     */
    public function rootsWithChildren(): Collection;

    /**
     * ID của danh mục và toàn bộ danh mục con.
     *
     * @return array<int, int>
     */
    public function descendantIds(Category $category): array;

    /**
     * ID của các danh mục có slug cho trước cùng toàn bộ danh mục con (không trùng lặp).
     *
     * @param  array<int, string>  $slugs
     * @return array<int, int>
     */
    public function descendantIdsForSlugs(array $slugs): array;

    /** Nạp danh mục cha và danh mục con (trang danh mục) */
    public function loadParentAndChildren(Category $category): Category;

    /* ---------------- Admin ---------------- */

    /**
     * Tên danh mục gốc theo id (bộ lọc khoá học, báo cáo doanh thu theo danh mục).
     *
     * @return SupportCollection<int, string>
     */
    public function rootNames(): SupportCollection;

    /* ---------------- Giảng viên ---------------- */

    /**
     * Mọi danh mục (id, name, parent_id) theo thứ tự hiển thị, cho ô chọn danh mục của khoá học.
     *
     * @return Collection<int, Category>
     */
    public function allForSelect(): Collection;
}
