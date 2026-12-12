<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

/** Tra cứu chứng chỉ công khai: mã trên URL hoặc form gửi ?code=... */
class VerifyCertificateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // trang công khai
    }

    protected function prepareForValidation(): void
    {
        // Mã trên URL được ưu tiên, form tra cứu gửi qua query string
        $code = $this->route('code') ?? $this->query('code');

        $this->merge(['code' => is_string($code) && trim($code) !== '' ? trim($code) : null]);
    }

    public function rules(): array
    {
        return [
            'code' => ['nullable', 'string', 'max:36',],
        ];
    }

    /** Mã cần tra cứu (null = chưa nhập) */
    public function code(): ?string
    {
        return $this->validated('code');
    }
}
