<?php

namespace App\Services\Admin;

use App\Exceptions\BusinessException;
use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

/**
 * Nghiệp vụ quản lý danh mục 2 cấp (cha / con).
 */
class CategoryService
{
    public function __construct(private readonly CategoryRepositoryInterface $categories) {}

    /** @return Collection<int, Category> */
    public function tree(): Collection
    {
        return $this->categories->rootsWithChildrenAndCourseCount();
    }

    /** @param  array<string, mixed>  $data */
    public function create(array $data): Category
    {
        /** @var Category */
        return $this->categories->create($data);
    }

    /** @param  array<string, mixed>  $data */
    public function update(Category $category, array $data): Category
    {
        /** @var Category */
        return $this->categories->update($category, $data);
    }

    /**
     * @throws BusinessException danh mục còn danh mục con hoặc còn khoá học
     */
    public function delete(Category $category): void
    {
        if ($this->categories->hasChildren($category)) {
            throw new BusinessException('Hãy xoá hoặc chuyển các danh mục con trước.');
        }
        if ($this->categories->hasCourses($category)) {
            throw new BusinessException('Danh mục đang có khoá học, không thể xoá.');
        }

        $this->categories->delete($category);
    }
}
