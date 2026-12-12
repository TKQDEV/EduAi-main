<?php

namespace App\View\Composers;

use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

/**
 * Cấp dữ liệu cho header/footer: danh mục, giỏ hàng và số thông báo chưa đọc.
 */
class NavigationComposer
{
    public function compose(View $view): void
    {
        // Header và footer dùng chung dữ liệu trong cùng request.
        $attributes = request()->attributes;

        if (! $attributes->has('navigation')) {
            $user = Auth::user();

            $attributes->set('navigation', [
                'navCategories' => self::categories(),
                'cartCount' => $user ? $user->cartItems()->count() : 0,
                'unreadCount' => $user && Schema::hasTable('notifications')
                    ? $user->unreadNotifications()->count()
                    : 0,
            ]);
        }

        $view->with($attributes->get('navigation'));
    }

    private static function categories(): array
    {
        $categories = cache()->remember('nav_categories', now()->addHour(), fn () => Category::roots()
            ->with('children:id,parent_id,name,slug')
            ->get(['id', 'name', 'slug', 'icon'])
            ->map(fn (Category $category) => [
                'name' => $category->name,
                'slug' => $category->slug,
                'icon' => $category->icon,
                'children' => $category->children
                    ->map(fn ($child) => ['name' => $child->name, 'slug' => $child->slug])
                    ->all(),
            ])
            ->all());

        return $categories ?: array_map(
            fn ($category) => $category + ['children' => []],
            config('eduverse.categories', [])
        );
    }
}