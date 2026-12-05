<?php

namespace App\Http\Requests\Admin;

use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;

/** Lưu cài đặt website: luật validate lấy từ khai báo Setting::FIELDS */
class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return collect(Setting::FIELDS)->map(fn ($f) => $f[1])->all();
    }

    public function attributes(): array
    {
        return collect(Setting::FIELDS)->map(fn ($f) => mb_strtolower($f[0]))->all();
    }
}
