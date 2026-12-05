<?php

namespace App\Http\Requests\Instructor;

use App\Models\Course;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** Bước 1 wizard: thông tin cơ bản */
class CourseBasicRequest extends FormRequest
{
    /** Tạo mới: quyền tạo khoá; sửa (bước 1): quyền sửa khoá */
    public function authorize(): bool
    {
        $course = $this->route('course');

        return $course ? $this->user()->can('update', $course) : $this->user()->can('create', Course::class);
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('slug')) {
            $this->merge(['slug' => Str::slug($this->input('slug'))]);
        }
    }

    public function rules(): array
    {
        $course = $this->route('course');

        return [
            'title' => ['required', 'string', 'min:10', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', 'alpha_dash', Rule::unique('courses', 'slug')->ignore($course?->id)],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'level' => ['required', Rule::in(array_keys(config('eduverse.levels')))],
            'language' => ['required', 'string', 'max:50'],
            'short_description' => ['required', 'string', 'min:20', 'max:500'],
            'intro_video' => ['nullable', 'string', 'max:255', 'regex:~^(https?://(www\.)?(youtube\.com|youtu\.be)/\S+|[A-Za-z0-9_-]{11})$~'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=640,min_height=360'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'tiêu đề khoá học',
            'slug' => 'đường dẫn',
            'category_id' => 'danh mục',
            'level' => 'trình độ',
            'language' => 'ngôn ngữ',
            'short_description' => 'mô tả ngắn',
            'intro_video' => 'video giới thiệu',
            'thumbnail' => 'ảnh bìa',
        ];
    }

    public function messages(): array
    {
        return [
            'intro_video.regex' => 'Video giới thiệu phải là link YouTube hoặc mã video 11 ký tự.',
            'thumbnail.dimensions' => 'Ảnh bìa cần tối thiểu 640×360 px (tỉ lệ 16:9).',
        ];
    }
}
