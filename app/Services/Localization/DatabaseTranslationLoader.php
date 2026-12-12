<?php

namespace App\Services\Localization;

use App\Repositories\Contracts\LanguageRepositoryInterface;
use App\Repositories\Contracts\TranslationRepositoryInterface;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Translation\FileLoader;
use Illuminate\Support\Arr;

class DatabaseTranslationLoader extends FileLoader
{
    public function __construct(
        Filesystem $files,
        array|string $path,
        private readonly TranslationRepositoryInterface $translations,
        private readonly LanguageRepositoryInterface $languages
    ) {
        parent::__construct($files, $path);
    }

    /**
     * Load translations from language files and database.
     */
    public function load($locale, $group, $namespace = null)
    {
        // Luôn tải bản dịch gốc từ Laravel trước.
        $lines = parent::load($locale, $group, $namespace);

        // Không xử lý bản dịch JSON.
        if ($group === '*' && $namespace === '*') {
            return $lines;
        }

        // Chỉ bổ sung database cho nhóm dịch thông thường.
        if (! is_null($namespace) && $namespace !== '*') {
            return $lines;
        }

        // Chỉ sử dụng bản dịch của ngôn ngữ đang hoạt động.
        $language = $this->languages->findByLocale($locale);

        if (! $language || ! $language->is_active) {
            return $lines;
        }

        // Lấy bản dịch thuộc đúng locale và group.
        $databaseTranslations = $this->translations
            ->getByLocaleAndGroup($locale, $group);

        // Chuyển các bản dịch database thành mảng Laravel.
        $databaseLines = [];

        foreach ($databaseTranslations as $translation) {
            Arr::set(
                $databaseLines,
                $translation->key,
                $translation->value
            );
        }

        // Bản dịch database được ưu tiên khi trùng key.
        return array_replace_recursive($lines, $databaseLines);
    }
}
