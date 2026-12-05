<?php

namespace App\Http\Requests;

use App\Services\CourseCatalogService;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Tham số lọc trên URL (/courses?q=...&level[]=...).
 * Người dùng có thể sửa tay query string nên giá trị không hợp lệ được bỏ qua
 * thay vì báo lỗi, đảm bảo trang danh sách luôn hiển thị được.
 */
class CourseFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function filters(): array
    {
        $levels = array_keys(config('eduverse.levels'));
        $ratings = array_map('strval', CourseCatalogService::RATINGS);

        return [
            'q' => mb_substr(trim((string) $this->query('q')), 0, 100),
            'category' => array_values(array_filter((array) $this->query('category'), 'is_string')),
            'price' => in_array($this->query('price'), ['free', 'paid'], true) ? $this->query('price') : null,
            'level' => array_values(array_intersect((array) $this->query('level'), $levels)),
            'rating' => in_array((string) $this->query('rating'), $ratings, true) ? (float) $this->query('rating') : null,
            'sort' => array_key_exists((string) $this->query('sort'), CourseCatalogService::SORTS) ? $this->query('sort') : 'popular',
            'smart' => $this->boolean('smart'),
        ];
    }
}
