<?php

namespace App\Repositories\Eloquent;

use App\Models\Translation;
use App\Repositories\Contracts\TranslationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TranslationRepository extends BaseRepository implements TranslationRepositoryInterface
{
    protected function model(): string
    {
        return Translation::class;
    }

    /**
     * Lấy bản dịch theo locale và group.
     */
    public function getByLocaleAndGroup(
        string $locale,
        string $group
    ): Collection {
        return Translation::query()
            ->whereHas('language', function ($query) use ($locale) {
                $query->where('locale', $locale);
            })
            ->where('group', $group)
            ->get();
    }

    /**
     * Tìm bản dịch theo locale, group và key.
     */
    public function findTranslation(
        string $locale,
        string $group,
        string $key
    ): ?Translation {
        return Translation::query()
            ->whereHas('language', function ($query) use ($locale) {
                $query->where('locale', $locale);
            })
            ->where('group', $group)
            ->where('key', $key)
            ->first();
    }

    /**
     * Lấy toàn bộ bản dịch theo locale.
     */
    public function getAllByLocale(string $locale): Collection
    {
        return Translation::query()
            ->whereHas('language', function ($query) use ($locale) {
                $query->where('locale', $locale);
            })
            ->get();
    }
}
