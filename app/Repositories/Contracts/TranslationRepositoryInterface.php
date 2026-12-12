<?php

namespace App\Repositories\Contracts;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Collection;

interface TranslationRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Lấy toàn bộ bản dịch của một ngôn ngữ và nhóm.
     */
    public function getByLocaleAndGroup(
        string $locale,
        string $group
    ): Collection;

    /**
     * Tìm một bản dịch theo locale, group và key.
     */
    public function findTranslation(
        string $locale,
        string $group,
        string $key
    ): ?Translation;

    /**
     * Lấy toàn bộ bản dịch của một ngôn ngữ.
     */
    public function getAllByLocale(string $locale): Collection;
}
