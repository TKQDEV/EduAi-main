<?php

namespace App\Repositories\Eloquent;

use App\Models\Language;
use App\Repositories\Contracts\LanguageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class LanguageRepository extends BaseRepository implements LanguageRepositoryInterface
{
    protected function model(): string
    {
        return Language::class;
    }

    /**
     * Lấy danh sách ngôn ngữ đang hoạt động.
     */
    public function getActiveLanguages(): Collection
    {
        return Language::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('native_name')
            ->get();
    }

    /**
     * Tìm ngôn ngữ theo locale.
     */
    public function findByLocale(string $locale): ?Language
    {
        return Language::query()
            ->where('locale', $locale)
            ->first();
    }

    /**
     * Lấy ngôn ngữ mặc định.
     */
    public function getDefaultLanguage(): ?Language
    {
        return Language::query()
            ->where('is_default', true)
            ->first();
    }

    /**
     * Kiểm tra locale đã tồn tại.
     */
    public function localeExists(string $locale): bool
    {
        return Language::query()
            ->where('locale', $locale)
            ->exists();
    }

    /**
     * Tìm ngôn ngữ và khóa bản ghi khi cập nhật.
     */
    public function findByLocaleForUpdate(string $locale): ?Language
    {
        return Language::query()
            ->where('locale', $locale)
            ->lockForUpdate()
            ->first();
    }

    /**
     * Bỏ trạng thái mặc định của tất cả ngôn ngữ.
     */
    public function clearDefault(): void
    {
        Language::query()->update([
            'is_default' => false,
        ]);
    }
}
