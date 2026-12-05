<?php

namespace App\Repositories\Eloquent;

use App\Models\Banner;
use App\Repositories\Contracts\BannerRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class BannerRepository extends BaseRepository implements BannerRepositoryInterface
{
    protected function model(): string
    {
        return Banner::class;
    }

    public function active(): Collection
    {
        return Banner::active()->get();
    }

    public function allOrdered(): Collection
    {
        return Banner::orderBy('sort_order')->get();
    }

    public function maxSortOrder(): int
    {
        return (int) Banner::max('sort_order');
    }

    public function updateSortOrder(int $id, int $sortOrder): void
    {
        Banner::whereKey($id)->update(['sort_order' => $sortOrder]);
    }
}
