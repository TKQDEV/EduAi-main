<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            [
                'code' => 'WELCOME10', 'description' => 'Giảm 10% cho học viên mới, tối đa 100.000đ',
                'type' => 'percent', 'value' => 10, 'max_discount' => 100000, 'max_uses' => null,
                'starts_at' => now()->subYear(), 'expires_at' => now()->addYear(),
            ],
            [
                'code' => 'GIAM50K', 'description' => 'Giảm 50.000đ cho đơn từ 300.000đ',
                'type' => 'fixed', 'value' => 50000, 'min_order' => 300000, 'max_uses' => 500,
                'starts_at' => now()->subMonths(6), 'expires_at' => now()->addMonths(6),
            ],
            [
                'code' => 'FLASH30', 'description' => 'Flash sale cuối năm: giảm 30%, tối đa 200.000đ, chỉ 50 lượt',
                'type' => 'percent', 'value' => 30, 'max_discount' => 200000, 'max_uses' => 50,
                'starts_at' => now()->subDays(3), 'expires_at' => now()->addDays(7)->endOfDay(),
            ],
            // Mã đã hết hạn: dùng để demo thông báo lỗi khi áp mã
            [
                'code' => 'HETHAN2025', 'description' => 'Mã khuyến mãi đã hết hạn (demo)',
                'type' => 'percent', 'value' => 50, 'max_uses' => 100,
                'starts_at' => now()->subYear(), 'expires_at' => now()->subMonth(), 'is_active' => true,
            ],
        ];

        foreach ($coupons as $data) {
            Coupon::create($data);
        }
    }
}
