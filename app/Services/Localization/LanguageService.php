<?php

namespace App\Services\Localization;

use App\Models\Language;
use App\Repositories\Contracts\LanguageRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LanguageService
{
    public function __construct(
        private readonly LanguageRepositoryInterface $languages
    ) {}

    /**
     * Lấy danh sách tất cả ngôn ngữ.
     */
    public function getAllLanguages(): Collection
    {
        return $this->languages->all()
            ->sortBy('sort_order')
            ->values();
    }

    /**
     * Lấy danh sách ngôn ngữ đang được bật.
     */
    public function getActiveLanguages(): Collection
    {
        return $this->languages->getActiveLanguages();
    }

    /**
     * Lấy ngôn ngữ mặc định.
     */
    public function getDefaultLanguage(): ?Language
    {
        return $this->languages->getDefaultLanguage();
    }

    /**
     * Tìm ngôn ngữ theo mã locale.
     */
    public function findByLocale(string $locale): ?Language
    {
        return $this->languages->findByLocale($locale);
    }

    /**
     * Bật hoặc tắt một ngôn ngữ.
     */
    public function setActive(string $locale, bool $active): Language
    {
        $language = $this->languages->findByLocale($locale);

        if (!$language) {
            throw ValidationException::withMessages([
                'locale' => 'Ngôn ngữ không tồn tại.',
            ]);
        }

        if (!$active && $language->is_default) {
            throw ValidationException::withMessages([
                'locale' => 'Không thể tắt ngôn ngữ mặc định. Hãy chọn ngôn ngữ mặc định khác trước.',
            ]);
        }

        $this->languages->update($language, [
            'is_active' => $active,
        ]);

        return $language->fresh();
    }

    /**
     * Chọn ngôn ngữ mặc định.
     */
    public function setDefaultLanguage(string $locale): Language
    {
        return DB::transaction(function () use ($locale) {
            $language = $this->languages->findByLocaleForUpdate($locale);

            if (!$language) {
                throw ValidationException::withMessages([
                    'locale' => 'Ngôn ngữ không tồn tại.',
                ]);
            }

            if (!$language->is_active) {
                throw ValidationException::withMessages([
                    'locale' => 'Chỉ có thể chọn ngôn ngữ đang được bật làm mặc định.',
                ]);
            }

            $this->languages->clearDefault();

            $language = $this->languages->update($language, [
                'is_default' => true,
            ]);

            return $language->fresh();
        });
    }
}
