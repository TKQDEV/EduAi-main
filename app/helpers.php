<?php

use App\Models\Setting;

/*
|--------------------------------------------------------------------------
| Hàm tiện ích dùng chung toàn hệ thống
|--------------------------------------------------------------------------
| Được nạp tự động qua composer.json (autoload.files).
*/

if (! function_exists('vnd')) {
    /**
     * Định dạng số tiền VND: 1299000 -> "1.299.000đ".
     */
    function vnd(int|float|null $amount): string
    {
        $locale = app()->getLocale();

        return $locale === 'vi'
            ? number_format((float) $amount, 0, ',', '.') . 'đ'
            : number_format((float) $amount, 0, '.', ',') . ' VND';
    }
}

if (! function_exists('format_duration')) {
    /**
     * Đổi số giây thành chuỗi thời lượng theo ngôn ngữ hiện tại.
     *
     * Ví dụ:
     * VI: 5400 -> 1 giờ 30 phút
     * EN: 5400 -> 1 hour 30 minutes
     *
     * $long = false: giữ định dạng đồng hồ HH:MM:SS.
     */
    function format_duration(?int $seconds, bool $long = true): string
    {
        $seconds = max(0, (int) $seconds);

        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);

        if (! $long) {
            $secs = $seconds % 60;

            return $hours > 0
                ? sprintf('%d:%02d:%02d', $hours, $minutes, $secs)
                : sprintf('%d:%02d', $minutes, $secs);
        }

        if ($hours > 0) {
            $hourKey = $hours === 1
                ? 'course.duration.hour'
                : 'course.duration.hours';

            $parts = [
                __($hourKey, ['count' => $hours]),
            ];

            if ($minutes > 0) {
                $minuteKey = $minutes === 1
                    ? 'course.duration.minute'
                    : 'course.duration.minutes';

                $parts[] = __($minuteKey, ['count' => $minutes]);
            }

            return implode(' ', $parts);
        }

        $minutes = max($minutes, 1);

        $minuteKey = $minutes === 1
            ? 'course.duration.minute'
            : 'course.duration.minutes';

        return __($minuteKey, ['count' => $minutes]);
    }
}

if (! function_exists('initials')) {
    /**
     * Lấy chữ cái viết tắt từ tên: "Nguyễn Văn An" -> "NA".
     */
    function initials(?string $name): string
    {
        $parts = preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);

        if (! $parts) {
            return '?';
        }

        $first = mb_substr($parts[0], 0, 1);
        $last = count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '';

        return mb_strtoupper($first . $last);
    }
}

if (! function_exists('wishlist_ids')) {
    /**
     * ID các khoá học trong danh sách yêu thích của người dùng hiện tại (ghi nhớ trong 1 request).
     */
    function wishlist_ids(): array
    {
        if (! auth()->check()) {
            return [];
        }

        // Ghi nhớ trong request hiện tại để nhiều thẻ khoá học không truy vấn lặp
        $attributes = request()->attributes;

        if (! $attributes->has('wishlist_ids')) {
            $attributes->set('wishlist_ids', auth()->user()->wishlistItems()->pluck('course_id')->all());
        }

        return $attributes->get('wishlist_ids');
    }
}

if (! function_exists('setting')) {
    /**
     * Đọc cài đặt website (bảng settings, có cache): setting('site_name', 'EduVerse').
     * Bảng chưa tồn tại (lúc chạy migrate lần đầu) thì trả về giá trị mặc định.
     */
    function setting(string $key, mixed $default = null): mixed
    {
        try {
            return Setting::get($key, $default) ?? $default;
        } catch (Throwable) {
            return $default;
        }
    }
}

if (! function_exists('ai_enabled')) {
    /** Tính năng AI đã được cấu hình (có API key) hay chưa: dùng để ẩn/hiện các thành phần AI */
    function ai_enabled(): bool
    {
        return (bool) config('eduverse.ai.enabled');
    }
}

if (! function_exists('ai_hooks_enabled')) {
    /**
     * Có tự động đưa việc AI (embedding, kiểm duyệt) vào hàng đợi khi dữ liệu thay đổi hay không.
     * Bỏ qua khi chạy seeder / lệnh console để không đốt hạn mức API với dữ liệu mẫu
     * (dùng "php artisan ai:embed-courses" và "php artisan ai:moderate-pending" thay thế).
     */
    function ai_hooks_enabled(): bool
    {
        return ai_enabled() && (! app()->runningInConsole() || app()->runningUnitTests());
    }
}
