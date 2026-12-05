<?php

namespace App\Repositories\Eloquent;

use App\Models\Setting;
use App\Repositories\Contracts\SettingRepositoryInterface;

class SettingRepository extends BaseRepository implements SettingRepositoryInterface
{
    protected function model(): string
    {
        return Setting::class;
    }

    /* ---------------- Admin ---------------- */

    public function allValues(): array
    {
        return Setting::allCached();
    }

    public function put(string $key, mixed $value): void
    {
        Setting::set($key, $value);
    }
}
