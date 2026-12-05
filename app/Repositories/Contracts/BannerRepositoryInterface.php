<?php

namespace App\Repositories\Contracts;

use App\Models\Banner;
use Illuminate\Database\Eloquent\Collection;

/**
 * Truy vấn dữ liệu Banner.
 */
interface BannerRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Banner đang hiển thị (trang chủ).
     *
     * @return Collection<int, Banner>
     */
    public function active(): Collection;

    /**
     * Tất cả banner theo thứ tự hiển thị (trang quản trị).
     *
     * @return Collection<int, Banner>
     */
    public function allOrdered(): Collection;

    /** Thứ tự lớn nhất hiện có (0 nếu chưa có banner) */
    public function maxSortOrder(): int;

    public function updateSortOrder(int $id, int $sortOrder): void;
}
