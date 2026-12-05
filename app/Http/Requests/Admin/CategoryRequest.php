<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/** Thêm / sửa danh mục (tối đa 2 cấp) */
class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route đã giới hạn role:admin
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'slug' => Str::slug($this->input('slug') ?: $this->input('name')),
            'sort_order' => $this->input('sort_order') ?? 0,
        ]);
    }

    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', Rule::unique('categories', 'slug')->ignore($category?->id)],
            // Chỉ 2 cấp: cha phải là danh mục gốc, và không phải chính nó
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('parent_id'),
                Rule::notIn(array_filter([$category?->id]))],
            'icon' => ['nullable', Rule::in(Category::ICONS)],
            'description' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['integer', 'min:0', 'max:999'],
        ];
    }

    /** Danh mục đang có danh mục con thì không được trở thành danh mục con */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $category = $this->route('category');
                if ($category && $this->filled('parent_id') && $category->children()->exists()) {
                    $validator->errors()->add('parent_id', 'Danh mục đang có danh mục con nên phải là danh mục gốc.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'slug.unique' => 'Đường dẫn này đã được dùng cho danh mục khác.',
            'parent_id.exists' => 'Chỉ chọn được danh mục gốc làm danh mục cha (tối đa 2 cấp).',
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'tên danh mục', 'slug' => 'đường dẫn', 'parent_id' => 'danh mục cha'];
    }
}
