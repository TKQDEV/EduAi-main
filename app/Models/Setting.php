<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Cài đặt website dạng key-value, có cache.
 * Đọc: Setting::get('site_name', 'EduVerse'); Ghi: Setting::set('hotline', '1900 1234');
 */
class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    /** Các trường ở trang cài đặt của admin: key => [nhãn, luật validate, nhóm, gợi ý] */
    public const FIELDS = [
        'site_name' => ['Tên website', ['required', 'string', 'max:60'], 'Thông tin chung', null],
        'site_tagline' => ['Khẩu hiệu', ['nullable', 'string', 'max:120'], 'Thông tin chung', 'Hiện trên tiêu đề trang chủ.'],
        'site_description' => ['Mô tả website (SEO)', ['nullable', 'string', 'max:300'], 'Thông tin chung', 'Dùng cho thẻ meta description và chân trang.'],
        'contact_email' => ['Email hỗ trợ', ['nullable', 'email', 'max:120'], 'Liên hệ', null],
        'contact_phone' => ['Hotline', ['nullable', 'string', 'max:30'], 'Liên hệ', null],
        'contact_address' => ['Địa chỉ', ['nullable', 'string', 'max:200'], 'Liên hệ', null],
        'facebook_url' => ['Facebook', ['nullable', 'url', 'max:200'], 'Mạng xã hội', null],
        'youtube_url' => ['YouTube', ['nullable', 'url', 'max:200'], 'Mạng xã hội', null],
        'tiktok_url' => ['TikTok', ['nullable', 'url', 'max:200'], 'Mạng xã hội', null],
        'instructor_revenue_share' => ['Tỉ lệ doanh thu cho giảng viên (%)', ['required', 'integer', 'between:0,100'], 'Kinh doanh', 'Dùng để tính số tiền chi trả cho giảng viên trong báo cáo.'],
    ];

    private const CACHE_KEY = 'settings.all';

    protected static function booted(): void
    {
        $flush = fn () => cache()->forget(self::CACHE_KEY);
        static::saved($flush);
        static::deleted($flush);
    }

    public static function allCached(): array
    {
        return cache()->rememberForever(self::CACHE_KEY, fn () => static::query()->pluck('value', 'key')->all());
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return static::allCached()[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
