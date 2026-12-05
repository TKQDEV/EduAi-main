<?php

namespace App\Repositories\Contracts;

/**
 * Truy vấn dữ liệu Setting.
 */
interface SettingRepositoryInterface extends BaseRepositoryInterface
{
    /* ---------------- Admin ---------------- */

    /**
     * Toàn bộ cài đặt key => value (có cache).
     *
     * @return array<string, mixed>
     */
    public function allValues(): array;

    /** Lưu một cài đặt (tạo mới nếu chưa có); cache tự xoá qua model event */
    public function put(string $key, mixed $value): void;
}
