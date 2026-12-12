<?php

namespace App\Services\Localization;

use App\Models\Translation;
use App\Repositories\Contracts\LanguageRepositoryInterface;
use App\Repositories\Contracts\TranslationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TranslationService
{
    public function __construct(
        private readonly LanguageRepositoryInterface $languages,
        private readonly TranslationRepositoryInterface $translations
    ) {}

    /**
     * Lấy tất cả bản dịch của một ngôn ngữ.
     */
    public function getAll(string $locale): Collection
    {
        return $this->translations->getAllByLocale($locale);
    }

    /**
     * Lấy bản dịch theo nhóm.
     */
    public function getByGroup(string $locale, string $group): Collection
    {
        return $this->translations->getByLocaleAndGroup($locale, $group);
    }

    /**
     * Tìm một bản dịch cụ thể.
     */
    public function find(
        string $locale,
        string $group,
        string $key
    ): ?Translation {
        return $this->translations->findTranslation(
            $locale,
            $group,
            $key
        );
    }

    /**
     * Tạo mới hoặc cập nhật bản dịch.
     */
    public function save(
        string $locale,
        string $group,
        string $key,
        string $value
    ): Translation {
        return DB::transaction(function () use (
            $locale,
            $group,
            $key,
            $value
        ) {
            $language = $this->languages->findByLocale($locale);

            if (!$language) {
                throw ValidationException::withMessages([
                    'locale' => 'Ngôn ngữ chưa được cài đặt.',
                ]);
            }

            $translation = $this->translations->findTranslation(
                $locale,
                $group,
                $key
            );

            if ($translation) {
                return $this->translations->update(
                    $translation,
                    ['value' => $value]
                );
            }

            return $this->translations->create([
                'language_id' => $language->id,
                'group' => $group,
                'key' => $key,
                'value' => $value,
            ]);
        });
    }
}
