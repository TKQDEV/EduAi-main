<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** Thêm / sửa banner trang chủ (thêm mới bắt buộc có ảnh) */
class BannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // route đã giới hạn role:admin
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function rules(): array
    {
        $creating = $this->route('banner') === null;

        return [
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'link' => ['nullable', 'string', 'max:255', 'regex:~^(/|https?://)~'],
            'button_text' => ['nullable', 'string', 'max:50'],
            'is_active' => ['boolean'],
            'image' => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072', 'dimensions:min_width=1200,min_height=400'],
        ];
    }

    /** Dữ liệu banner (không gồm ảnh, ảnh truyền riêng dạng UploadedFile) */
    public function attributesData(): array
    {
        return collect($this->validated())->except('image')->all();
    }

    public function messages(): array
    {
        return [
            'link.regex' => __('validation.custom.eduverse.banner.link.regex'),
            'image.dimensions' => __('validation.custom.eduverse.banner.image.dimensions'),
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => __('validation.attributes.title'),
            'subtitle' => __('validation.attributes.banner_subtitle'),
            'link' => __('validation.attributes.link'),
            'button_text' => __('validation.attributes.button_text'),
            'image' => __('validation.attributes.image'),
        ];
    }
}
