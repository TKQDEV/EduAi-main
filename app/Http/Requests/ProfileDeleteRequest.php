<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Xoá tài khoản: phải nhập đúng mật khẩu hiện tại */
class ProfileDeleteRequest extends FormRequest
{
    protected $errorBag = 'userDeletion';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'password' => ['required', 'current_password'],
        ];
    }
}
