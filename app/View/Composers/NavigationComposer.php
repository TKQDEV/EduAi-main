<?php

namespace App\View\Composers;

use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Cấp dữ liệu cho header/footer: danh mục (mega-menu) và số lượng giỏ hàng.
 */
class NavigationComposer
{
    public function compose(View $view): void
    {
        // Lưu trong thuộc tính request: header và footer dùng chung kết quả, không truy vấn lặp
        $attributes = request()->attributes;

        if (! $attributes->has('navigation')) {
            $attributes->set('navigation', [
                'navCategories' => self::categories(),
                'cartCount' => Auth::check() ? Auth::user()->cartItems()->count() : 0,
                'unreadCount' => Auth::check() ? Auth::user()->unreadNotifications()->count() : 0,
            ]);
        }

        $view->with($attributes->get('navigation'));
    }

    private static function categories(): array
    {
        $categories = cache()->remember('nav_categories', now()->addHour(), fn () => Category::roots()
            ->with('children:id,parent_id,name,slug')
            ->get(['id', 'name', 'slug', 'icon'])
            ->map(fn (Category $c) => [
                'name' => $c->name,
                'slug' => $c->slug,
                'icon' => $c->icon,
                'children' => $c->children->map(fn ($s) => ['name' => $s->name, 'slug' => $s->slug])->all(),
            ])
            ->all());

        // CSDL chưa có danh mục (mới cài đặt) -> dùng danh mục mặc định trong config
        return $categories ?: array_map(fn ($c) => $c + ['children' => []], config('eduverse.categories'));
    }
}
