<?php

namespace App\Repositories\Contracts;

use App\Models\Language;
use Illuminate\Database\Eloquent\Collection;

interface LanguageRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Lấy danh sách ngôn ngữ đang hoạt động.
     */
    public function getActiveLanguages(): Collection;

    /**
     * Tìm ngôn ngữ theo locale.
     */
    public function findByLocale(string $locale): ?Language;

    /**
     * Lấy ngôn ngữ mặc định.
     */
    public function getDefaultLanguage(): ?Language;

    /**
     * Kiểm tra locale đã tồn tại.
     */
    public function localeExists(string $locale): bool;

    /**
     * Tìm ngôn ngữ và khóa bản ghi khi cập nhật.
     */
    public function findByLocaleForUpdate(string $locale): ?Language;

    /**
     * Bỏ trạng thái mặc định của tất cả ngôn ngữ.
     */
    public function clearDefault(): void;
}
