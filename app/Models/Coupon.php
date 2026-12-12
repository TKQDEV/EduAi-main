<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'description',
        'type',
        'value',
        'max_discount',
        'min_order',
        'max_uses',
        'starts_at',
        'expires_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'integer',
            'max_discount' => 'integer',
            'min_order' => 'integer',
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'is_active' => 'boolean',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Mã giảm giá luôn lưu chữ in hoa
        static::saving(fn(Coupon $c) => $c->code = mb_strtoupper(trim($c->code)));
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /** Mã đang dùng được: kích hoạt, trong thời hạn, còn lượt */
    public function scopeUsable(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(fn($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->where(fn($q) => $q->whereNull('max_uses')->orWhereColumn('used_count', '<', 'max_uses'));
    }

    public function isUsable(): bool
    {
        return $this->is_active
            && (! $this->starts_at || $this->starts_at->lte(now()))
            && (! $this->expires_at || $this->expires_at->gte(now()))
            && (is_null($this->max_uses) || $this->used_count < $this->max_uses);
    }

    /** Số tiền được giảm cho một đơn có tổng $subtotal (không vượt quá tổng đơn) */
    public function discountFor(int $subtotal): int
    {
        if ($subtotal < $this->min_order) {
            return 0;
        }

        $discount = $this->type === 'percent'
            ? intdiv($subtotal * $this->value, 100)
            : $this->value;

        if ($this->type === 'percent' && $this->max_discount) {
            $discount = min($discount, $this->max_discount);
        }

        return min($discount, $subtotal);
    }

    public function label(): string
    {
        return $this->type === 'percent'
            ? __('coupon.discount.percent', [
                'value' => $this->value,
            ])
            : __('coupon.discount.fixed', [
                'amount' => vnd($this->value),
            ]);
    }
}
