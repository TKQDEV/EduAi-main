<?php

namespace App\Models;

use App\Support\CatalogCache;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /** Icon cho phép chọn (có sẵn trong component x-icon) */
    public const ICONS = [
        'code', 'device-phone', 'chart-bar', 'swatch', 'megaphone', 'language', 'briefcase', 'sparkles',
        'academic-cap', 'book-open', 'globe', 'currency', 'photo', 'users', 'trophy', 'tag',
    ];

    protected $fillable = ['parent_id', 'name', 'slug', 'icon', 'description', 'sort_order'];

    protected static function booted(): void
    {
        // Xoá cache menu, cây danh mục, trang chủ khi dữ liệu thay đổi
        static::saved(fn () => CatalogCache::flush());
        static::deleted(fn () => CatalogCache::flush());
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }

    public function scopeRoots(Builder $query): Builder
    {
        return $query->whereNull('parent_id')->orderBy('sort_order');
    }

    /** ID của danh mục này và toàn bộ danh mục con (dùng khi lọc khoá học theo danh mục cha). */
    public function descendantIds(): array
    {
        $ids = [$this->id];
        foreach ($this->children()->get() as $child) {
            $ids = array_merge($ids, $child->descendantIds());
        }

        return $ids;
    }
}
