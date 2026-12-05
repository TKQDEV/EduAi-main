<?php

namespace App\Support;

/**
 * Các key cache của trang công khai. Gọi CatalogCache::flush() khi dữ liệu liên quan thay đổi.
 */
class CatalogCache
{
    public const KEYS = ['home_page', 'catalog_category_tree', 'nav_categories'];

    public static function flush(): void
    {
        foreach (self::KEYS as $key) {
            cache()->forget($key);
        }
    }
}
