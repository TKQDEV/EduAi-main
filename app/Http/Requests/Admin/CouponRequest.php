<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $int = fn ($v) => ($v === null || $v === '') ? null : (int) preg_replace('/\D/', '', (string) $v);

        $this->merge([
            'code' => mb_strtoupper(trim((string) $this->input('code'))),
            'value' => $int($this->input('value')),
            'max_discount' => $int($this->input('max_discount')),
            'min_order' => $int($this->input('min_order')) ?? 0,
            'max_uses' => $int($this->input('max_uses')),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $coupon = $this->route('coupon');

        return [
            'code' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('coupons', 'code')->ignore($coupon?->id)],
            'description' => ['nullable', 'string', 'max:255'],
            'type' => ['required', Rule::in(['percent', 'fixed'])],
            'value' => ['required', 'integer', 'min:1', $this->input('type') === 'percent' ? 'max:100' : 'max:50000000'],
            'max_discount' => ['nullable', 'integer', 'min:1000', Rule::prohibitedIf($this->input('type') === 'fixed')],
            'min_order' => ['integer', 'min:0', 'max:100000000'],
            'max_uses' => ['nullable', 'integer', 'min:1', 'max:1000000', 'gte:'.($coupon?->used_count ?? 0)],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => array_values(array_filter(['nullable', 'date',
                $this->filled('starts_at') ? 'after:starts_at' : null,
                $coupon ? null : 'after:now'])),
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'mã giảm giá', 'description' => 'mô tả', 'type' => 'loại giảm', 'value' => 'giá trị giảm',
            'max_discount' => 'giảm tối đa', 'min_order' => 'đơn tối thiểu', 'max_uses' => 'số lượt dùng',
            'starts_at' => 'ngày bắt đầu', 'expires_at' => 'ngày hết hạn',
        ];
    }

    public function messages(): array
    {
        return [
            'code.regex' => 'Mã chỉ gồm chữ in hoa không dấu, số, dấu gạch ngang hoặc gạch dưới.',
            'value.max' => $this->input('type') === 'percent' ? 'Giảm theo % tối đa 100%.' : 'Giá trị giảm quá lớn.',
            'max_discount.prohibited' => 'Chỉ đặt mức giảm tối đa cho mã giảm theo %.',
            'max_uses.gte' => 'Số lượt dùng không được nhỏ hơn số lượt đã dùng.',
            'expires_at.after' => $this->filled('starts_at') ? 'Ngày hết hạn phải sau ngày bắt đầu.' : 'Ngày hết hạn phải ở tương lai.',
        ];
    }
}
