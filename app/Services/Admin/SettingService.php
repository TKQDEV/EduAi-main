<?php

namespace App\Services\Admin;

use App\Models\Setting;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Illuminate\Support\Collection;

/**
 * Cài đặt website (bảng settings dạng key-value).
 */
class SettingService
{
    public function __construct(private readonly SettingRepositoryInterface $settings) {}

    /** Các trường gom theo nhóm để hiển thị form */
    public function groups(): Collection
    {
        return collect(Setting::FIELDS)->groupBy(fn ($f) => $f[2], preserveKeys: true);
    }

    /** @return array<string, mixed> */
    public function values(): array
    {
        return $this->settings->allValues();
    }

    /** @param  array<string, mixed>  $data */
    public function save(array $data): void
    {
        foreach ($data as $key => $value) {
            $this->settings->put($key, $value);
        }
    }
}
