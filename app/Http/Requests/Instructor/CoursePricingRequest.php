<?php

namespace App\Http\Requests\Instructor;

use Illuminate\Foundation\Http\FormRequest;

/** Bước 4 wizard: giá bán và khuyến mãi */
class CoursePricingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Ô giá nhập dạng "1.299.000" -> 1299000 */
    protected function prepareForValidation(): void
    {
        $toInt = fn ($v) => ($v === null || $v === '') ? null : (int) preg_replace('/\D/', '', (string) $v);

        $this->merge([
            'price' => $this->boolean('is_free') ? 0 : $toInt($this->input('price')),
            'sale_price' => $this->boolean('is_free') ? null : $toInt($this->input('sale_price')),
            'sale_ends_at' => $this->filled('sale_price') && ! $this->boolean('is_free') ? $this->input('sale_ends_at') : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'price' => ['required', 'integer', 'min:0', 'max:50000000', function ($attr, $value, $fail) {
                if ($value > 0 && $value < 10000) {
                    $fail('Giá bán tối thiểu là 10.000đ (hoặc chọn miễn phí).');
                }
            }],
            'sale_price' => ['nullable', 'integer', 'min:0', 'lt:price'],
            'sale_ends_at' => ['nullable', 'date', 'after:now'],
        ];
    }

    public function attributes(): array
    {
        return ['price' => 'giá bán', 'sale_price' => 'giá khuyến mãi', 'sale_ends_at' => 'thời hạn khuyến mãi'];
    }

    public function messages(): array
    {
        return ['sale_price.lt' => 'Giá khuyến mãi phải nhỏ hơn giá bán.'];
    }
}
