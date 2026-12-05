<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
    protected function model(): string
    {
        return Category::class;
    }

    public function rootsWithChildrenAndCourseCount(): Collection
    {
        return Category::roots()
            ->withCount('courses')
            ->with(['children' => fn ($q) => $q->withCount('courses')])
            ->get();
    }

    public function hasChildren(Category $category): bool
    {
        return $category->children()->exists();
    }

    public function hasCourses(Category $category): bool
    {
        return $category->courses()->withTrashed()->exists();
    }

    public function rootsWithChildren(): Collection
    {
        return Category::roots()->with('children')->get();
    }

    public function descendantIds(Category $category): array
    {
        return $category->descendantIds();
    }

    public function descendantIdsForSlugs(array $slugs): array
    {
        return Category::whereIn('slug', $slugs)->get()
            ->flatMap(fn (Category $c) => $c->descendantIds())
            ->unique()
            ->values()
            ->all();
    }

    public function loadParentAndChildren(Category $category): Category
    {
        return $category->load(['parent', 'children']);
    }

    /* ---------------- Admin ---------------- */

    public function rootNames(): SupportCollection
    {
        return Category::roots()->pluck('name', 'id');
    }

    /* ---------------- Giảng viên ---------------- */

    public function allForSelect(): Collection
    {
        return Category::orderBy('sort_order')->orderBy('name')->get(['id', 'name', 'parent_id']);
    }
}
