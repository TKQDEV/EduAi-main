<?php

namespace App\Repositories\Eloquent;

use App\Models\Coupon;
use App\Repositories\Contracts\CouponRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CouponRepository extends BaseRepository implements CouponRepositoryInterface
{
    protected function model(): string
    {
        return Coupon::class;
    }

    public function findByCode(string $code): ?Coupon
    {
        return Coupon::where('code', $code)->first();
    }

    public function incrementUsage(int $couponId): void
    {
        Coupon::whereKey($couponId)->increment('used_count');
    }

    public function paginateForAdmin(string $keyword, string $state, int $perPage = 15): LengthAwarePaginator
    {
        return Coupon::query()
            ->withCount(['orders as paid_orders_count' => fn ($q) => $q->paid()])
            ->withSum(['orders as discount_given' => fn ($q) => $q->paid()], 'discount')
            ->when($keyword, fn ($q) => $q->where('code', 'like', "%{$keyword}%"))
            ->when($state === 'usable', fn ($q) => $q->usable())
            ->when($state === 'expired', fn ($q) => $q->where('expires_at', '<', now()))
            ->when($state === 'inactive', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function hasOrders(Coupon $coupon): bool
    {
        return $coupon->orders()->exists();
    }
}
